<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BrandModel;
use App\Helpers\ApiFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{
    public function index()
    {
        $brand = BrandModel::orderBy('id', 'ASC')->get();
        return ApiFormatter::createJson(200, 'Get Data Success', $brand);
    }

    public function create(Request $request)
    {
        try {
            $params = $request->all();

            $validator = Validator::make($params, [
                'name' => 'required',
                'description' => 'nullable',
            ], [
                'name.required' => 'Brand Name is required',
            ]);

            if ($validator->fails()) {
                return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
            }

            $brand = [
                'name' => $params['name'],
                'description' => $params['description'] ?? null,
            ];

            $data = BrandModel::create($brand);
            return ApiFormatter::createJson(200, 'Create Brand Success', $data);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function detail($id)
    {
        $brand = BrandModel::find($id);

        if (is_null($brand)) {
            return ApiFormatter::createJson(404, 'Brand Not Found');
        }

        return ApiFormatter::createJson(200, 'Get Detail Brand Success', $brand);
    }

    public function update(Request $request, $id)
    {
        $brand = BrandModel::find($id);
        if (is_null($brand)) {
            return ApiFormatter::createJson(404, 'Data Not Found');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
        }

        $brand->update($request->only('name', 'description'));
        return ApiFormatter::createJson(200, 'Update Brand Success', $brand->fresh());
    }

    public function delete($id)
    {
        $brand = BrandModel::find($id);
        if (is_null($brand)) {
            return ApiFormatter::createJson(404, 'Data Not Found');
        }

        $brand->delete();
        return ApiFormatter::createJson(200, 'Delete Brand Success');
    }
}
