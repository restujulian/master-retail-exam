<?php

namespace App\Http\Controllers\Api\External;

use App\Http\Controllers\Api\BaseResponseController as BaseResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Auth;
use Validator;
use App\Models\MasterItems;

class ERPSyncController extends BaseResponseController
{
    
    public function syncProcess() {
        
        try {
            $base_url   = "";

            if ($base_url != "") {
                $response   = Http::get($base_url.'/erp/items');

                if ($response) {
                    $data = $response->json();

                    $countUpdate = 0;
                    $countCreate = 0;

                    foreach ($data['data'] as $item) {
                        $checkItem = MasterItems::where('item_code', $item->item_code)->first();

                        if ($checkItem) {
                            $data = [
                                'item_name'      => $item->item_name,
                                'brand'          => $item->brand,
                                'category'       => $item->category,
                                'sub_category'   => $item->sub_category,
                                'size'           => $item->size,
                                'color'          => $item->color,
                                'season'         => $item->season,
                                'active'         => $item->active
                            ];

                            $masterItem->update($data);
                            $countUpdate += 1;
                        } else {
                            $masterItem                 = new MasterItems;
                            $masterItem->item_code      = $item->item_code;
                            $masterItem->item_name      = $item->item_name;
                            $masterItem->brand          = $item->brand;
                            $masterItem->category       = $item->category;
                            $masterItem->sub_category   = $item->sub_category;
                            $masterItem->size           = $item->size;
                            $masterItem->color          = $item->color;
                            $masterItem->season         = $item->season;
                            $masterItem->active         = $item->active;

                            $masterItem->save();
                            $countCreate += 1;
                        }
                    }

                    $data = [
                        'total_update' => $countUpdate,
                        'total_create' => $countCreate
                    ];

                    return $this->sendResponse($data, "Syncron Successful.");
                } else {
                    return $this->sendError('Upnormal', ['info'=>'The API is not responding!']);
                }
            } else {
                return $this->sendError('Incomplete', ['info'=>'Base URL - Not Set!']);
            }
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
}
