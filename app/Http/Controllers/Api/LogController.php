<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogModel;
use App\Helpers\ApiFormatter;

class LogController extends Controller
{
    /**
     * GET ALL LOG
     */
    public function index()
    {
        $log = LogModel::orderBy('id', 'DESC')->paginate(10);

        return ApiFormatter::createJson(
            200,
            'Get Log Activity Success',
            $log
        );
    }

    /**
     * GET DETAIL LOG
     */
    public function detail($id)
    {
        $log = LogModel::find($id);

        if (!$log) {
            return ApiFormatter::createJson(
                404,
                'Log Activity Not Found'
            );
        }

        return ApiFormatter::createJson(
            200,
            'Get Detail Log Activity Success',
            $log
        );
    }
}
