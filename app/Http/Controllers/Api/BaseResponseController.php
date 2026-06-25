<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BaseResponseController extends Controller
{
    public function sendResponse($result, $message)
    {
    	$response = [
            'success' => true,
            'message' => $message,
            'data'    => $result,
        ];

        return response()->json($response, 200);
    }

    public function sendResponsePagination($result, $message, $label = null, $other_data = null)
    {
        $meta       = [
            'count_data'    => $result->total(),
            'count_page'    => ceil($result->total() / $result->perPage()),
            'limit'         => $result->perPage(),
            'page'          => $result->currentPage(),
        ];  

        if ($label != null && $other_data != null) {
            $response   = [
                'success'   => true,
                'message'   => $message,
                'meta'      => $meta,
                $label      => $other_data,
                'data'      => $result->items(),
            ];
        } else {
            $response   = [
                'success'   => true,
                'message'   => $message,
                'meta'      => $meta,
                'data'      => $result->items(),
            ];
        }

        return response()->json($response, 200);
    }

    public function sendError($error, $errorMessages = [], $code = 400)
    {
    	$response = [
            'success' => false,
            'message' => $error,
        ];


        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        } else {
            $response['data'] = array();
        }


        return response()->json($response, $code);
    }
}
