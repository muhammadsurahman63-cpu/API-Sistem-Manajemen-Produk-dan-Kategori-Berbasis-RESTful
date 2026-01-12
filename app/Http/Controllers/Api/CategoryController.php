<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryModel;
use App\Helpers\ApiFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index()
    {
        $category = CategoryModel::orderBy('id', 'ASC')->get();
        return ApiFormatter::createJson(200, 'Get Data Success', $category);
    }

    public function create(Request $request)
    {
        try {
            $params = $request->all();

            $validator = Validator::make($params,
            [
                'name' => 'required',
                'description' => 'nullable',
            ],
            [
                'name.required' => 'Category Name is required',
            ]);

            if ($validator->fails()) {
                return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
            }

            $category = [
                'name' => $params['name'],
                'description' => $params['description'] ?? null,
            ];

            $data = CategoryModel::create($category);
            $createdCategory = CategoryModel::find($data->id);

            return ApiFormatter::createJson(200, 'Create Category Success', $createdCategory);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function detail($id)
    {
        try {
            $category = CategoryModel::find($id);

            if (is_null($category)) {
                return ApiFormatter::createJson(404, 'Category Not Found');
            }

            return ApiFormatter::createJson(200, 'Get Detail Category Success', $category);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(400, $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $params = $request->all();

            $preCategory = CategoryModel::find($id);
            if (is_null($preCategory)) {
                return ApiFormatter::createJson(404, 'Data Not Found');
            }

            $validator = Validator::make($params,
            [
                'name' => 'required',
                'description' => 'nullable',
            ],
            [
                'name.required' => 'Category Name is required',
            ]);

            if ($validator->fails()) {
                return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
            }

            $category = [
                'name' => $params['name'],
                'description' => $params['description'] ?? null,
            ];

            $preCategory->update($category);
            $updatedCategory = $preCategory->fresh();

            return ApiFormatter::createJson(200, 'Update Category Success', $updatedCategory);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function patch(Request $request, $id)
    {
        try {
            $params = $request->all();
            $preCategory = CategoryModel::find($id);

            if (is_null($preCategory)) {
                return ApiFormatter::createJson(404, 'Data Not Found');
            }

            $category = [];

            if (isset($params['name'])) {
                $validator = Validator::make($params,
                [
                    'name' => 'required',
                ],
                [
                    'name.required' => 'Category Name is required',
                ]);

                if ($validator->fails()) {
                    return ApiFormatter::createJson(400, 'Bad Request', $validator->errors()->all());
                }

                $category['name'] = $params['name'];
            }

            if (isset($params['description'])) {
                $category['description'] = $params['description'];
            }

            $preCategory->update($category);
            $updatedCategory = $preCategory->fresh();

            return ApiFormatter::createJson(200, 'Update Category Success', $updatedCategory);

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $category = CategoryModel::find($id);

            if (is_null($category)) {
                return ApiFormatter::createJson(404, 'Data Not Found');
            }

            $category->delete();

            return ApiFormatter::createJson(200, 'Delete Category Success');

        } catch (\Exception $e) {
            return ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
        }
    }
}
