<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseResponseController as BaseResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
use Validator;
use App\Models\MasterItems;

class MasterItemController extends BaseResponseController
{
    public function getItem() {
        
        try {
            $masterItem = MasterItems::latest()->paginate(25);
            
            return $this->sendResponsePagination($masterItem, "Master Item List");
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }

    public function getDetailItem($item_code) {
        
        try {
            $masterItem = MasterItems::where('item_code', $item_code)->first();
            
            return $this->sendResponse($masterItem, "Master Item : " . $masterItem->item_name);
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
    
    public function SearchItem(Request $request) {
        
        try {
            $masterItem = MasterItems::where([['brand', $request->brand], ['category', $request->category], ['item_name', 'like', '%'.$request->keywords.'%']])->paginate(25);
            
            return $this->sendResponsePagination($masterItem, "Master Item List");
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
    
    public function createItem(Request $request) {
        
        try {
            $validator = Validator::make($request->all(),[
                'item_code' => 'required|string|max:64',
                'item_name' => 'required|string|max:256',
                'brand' => 'required|string|max:128',
                'category' => 'required|string|max:128',
                'sub_category' => 'required|string|max:128',
                'size' => 'required|string|max:64',
                'color' => 'required|string|max:128',
                'season' => 'required|string|max:128',
                'active' => 'required|int'
            ]);
            
            if($validator->fails()){
                return $this->sendError('Failed', $validator->errors());     
            }

            $masterItem                 = new MasterItems;
            $masterItem->item_code      = $request->item_code;
            $masterItem->item_name      = $request->item_name;
            $masterItem->brand          = $request->brand;
            $masterItem->category       = $request->category;
            $masterItem->sub_category   = $request->sub_category;
            $masterItem->size           = $request->size;
            $masterItem->color          = $request->color;
            $masterItem->season         = $request->season;
            $masterItem->active         = $request->active;

            $masterItem->save();
            return $this->sendResponse($masterItem, "New - Master Item");
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
    
    public function updateItem($item_code, Request $request) {
        
        try {
            $validator = Validator::make($request->all(),[
                'item_name' => 'required|string|max:256',
                'brand' => 'required|string|max:128',
                'category' => 'required|string|max:128',
                'sub_category' => 'required|string|max:128',
                'size' => 'required|string|max:64',
                'color' => 'required|string|max:128',
                'season' => 'required|string|max:128',
                'active' => 'required|int'
            ]);
            
            if($validator->fails()){
                return $this->sendError('Failed', $validator->errors());     
            }

            $masterItem     = MasterItems::where('item_code', $item_code)->first();

            $data = [
                'item_name'      => $request->item_name,
                'brand'          => $request->brand,
                'category'       => $request->category,
                'sub_category'   => $request->sub_category,
                'size'           => $request->size,
                'color'          => $request->color,
                'season'         => $request->season,
                'active'         => $request->active
            ];

            $masterItem->update($data);
            return $this->sendResponse($masterItem, "Update - Master Item");
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
}
