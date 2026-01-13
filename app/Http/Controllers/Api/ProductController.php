<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductModel;
use App\Helpers\ApiFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * GET ALL PRODUCT
     */
    public function index()
    {
        $product = ProductModel::with(['category', 'brand', 'supplier'])
            ->orderBy('id', 'ASC')
            ->get();

        return ApiFormatter::createJson(200, 'Get Data Product Success', $product);
    }

    /**
     * CREATE PRODUCT
     */
    public function create(Request $request)
    {
        try {
            $params = $request->all();

            $validator = Validator::make($params, [
                'category_id' => 'required|exists:category,id',
                'brand_id' => 'nullable|exists:brand,id',
                'supplier_id' => 'nullable|exists:supplier,id',
                'name' => 'required',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
            }

            $product = ProductModel::create([
                'category_id' => $params['category_id'],
                'brand_id' => $params['brand_id'] ?? null,
                'supplier_id' => $params['supplier_id'] ?? null,
                'name' => $params['name'],
                'price' => $params['price'],
                'stock' => $params['stock'],
                'description' => $params['description'] ?? null,
            ]);

            return ApiFormatter::createJson(200, 'Create Product Success', $product);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    /**
     * DETAIL PRODUCT
     */
    public function detail($id)
    {
        $product = ProductModel::with(['category', 'brand', 'supplier'])->find($id);

        if (is_null($product)) {
            return ApiFormatter::createJson(404, 'Product Not Found');
        }

        return ApiFormatter::createJson(200, 'Get Detail Product Success', $product);
    }

    /**
     * UPDATE PRODUCT (PUT)
     */
    public function update(Request $request, $id)
    {
        try {
            $product = ProductModel::find($id);
            if (is_null($product)) {
                return ApiFormatter::createJson(404, 'Product Not Found');
            }

            $params = $request->all();

            $validator = Validator::make($params, [
                'category_id' => 'required|exists:category,id',
                'brand_id' => 'nullable|exists:brand,id',
                'supplier_id' => 'nullable|exists:supplier,id',
                'name' => 'required',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
            }

            $product->update([
                'category_id' => $params['category_id'],
                'brand_id' => $params['brand_id'] ?? null,
                'supplier_id' => $params['supplier_id'] ?? null,
                'name' => $params['name'],
                'price' => $params['price'],
                'stock' => $params['stock'],
                'description' => $params['description'] ?? null,
            ]);

            return ApiFormatter::createJson(200, 'Update Product Success', $product->fresh());

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    /**
     * UPDATE PRODUCT (PATCH)
     */
    public function patch(Request $request, $id)
    {
        try {
            $product = ProductModel::find($id);
            if (is_null($product)) {
                return ApiFormatter::createJson(404, 'Product Not Found');
            }

            $params = $request->all();
            $data = [];

            if (isset($params['category_id'])) $data['category_id'] = $params['category_id'];
            if (array_key_exists('brand_id', $params)) $data['brand_id'] = $params['brand_id'];
            if (array_key_exists('supplier_id', $params)) $data['supplier_id'] = $params['supplier_id'];
            if (isset($params['name'])) $data['name'] = $params['name'];
            if (isset($params['price'])) $data['price'] = $params['price'];
            if (isset($params['stock'])) $data['stock'] = $params['stock'];
            if (isset($params['description'])) $data['description'] = $params['description'];

            $product->update($data);

            return ApiFormatter::createJson(200, 'Update Product Success', $product->fresh());

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    /**
     * DELETE PRODUCT
     */
    public function delete($id)
    {
        $product = ProductModel::find($id);

        if (is_null($product)) {
            return ApiFormatter::createJson(404, 'Product Not Found');
        }

        $product->delete();

        return ApiFormatter::createJson(200, 'Delete Product Success');
    }
}
