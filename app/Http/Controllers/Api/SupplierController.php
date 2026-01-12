<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupplierModel;
use App\Helpers\ApiFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = SupplierModel::orderBy('id', 'ASC')->get();
        return ApiFormatter::createJson(200, 'Get Data Success', $supplier);
    }

    public function create(Request $request)
    {
        try {
            $params = $request->all();

            $validator = Validator::make($params, [
                'name' => 'required',
                'phone' => 'required',
                'address' => 'required',
            ], [
                'name.required' => 'Supplier Name is required',
                'phone.required' => 'Phone is required',
                'address.required' => 'Address is required',
            ]);

            if ($validator->fails()) {
                return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
            }

            $supplier = [
                'name' => $params['name'],
                'phone' => $params['phone'],
                'address' => $params['address'],
            ];

            $data = SupplierModel::create($supplier);
            return ApiFormatter::createJson(200, 'Create Supplier Success', $data);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function detail($id)
    {
        $supplier = SupplierModel::find($id);

        if (is_null($supplier)) {
            return ApiFormatter::createJson(404, 'Supplier Not Found');
        }

        return ApiFormatter::createJson(200, 'Get Detail Supplier Success', $supplier);
    }

    public function update(Request $request, $id)
    {
        $supplier = SupplierModel::find($id);
        if (is_null($supplier)) {
            return ApiFormatter::createJson(404, 'Data Not Found');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        if ($validator->fails()) {
            return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
        }

        $supplier->update($request->only('name', 'phone', 'address'));
        return ApiFormatter::createJson(200, 'Update Supplier Success', $supplier->fresh());
    }

    public function delete($id)
    {
        $supplier = SupplierModel::find($id);
        if (is_null($supplier)) {
            return ApiFormatter::createJson(404, 'Data Not Found');
        }

        $supplier->delete();
        return ApiFormatter::createJson(200, 'Delete Supplier Success');
    }
}