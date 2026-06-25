<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseResponseController as BaseResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
use Validator;
use App\Models\MasterItems;
use App\Models\Stock;

class StockController extends BaseResponseController
{
    public function goodsReceipt(Request $request) {
        
        try {
            $validator = Validator::make($request->all(),[
                'warehouse_code' => 'required|string|max:64',
                'item_code' => 'required|string|max:64',
                'quantity' => 'required|int',
                'measurement' => 'required|string|max:64'
            ]);
            
            if($validator->fails()){
                return $this->sendError('Failed', $validator->errors());     
            }

            $stock                  = new Stock;
            $stock->warehouse_code  = $request->warehouse_code;
            $stock->item_code       = $request->item_code;
            $stock->quantity        = $request->quantity;
            $stock->measurement     = $request->measurement;
            $stock->user_update     = Auth::user()->name;
            $stock->type            = "in";

            $stock->save();
            return $this->sendResponse($stock, "Goods Receipt");
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }

    public function goodsIssue(Request $request) {
        
        try {
            $validator = Validator::make($request->all(),[
                'warehouse_code' => 'required|string|max:64',
                'item_code' => 'required|string|max:64',
                'quantity' => 'required|int',
                'measurement' => 'required|string|max:64'
            ]);
            
            if($validator->fails()){
                return $this->sendError('Failed', $validator->errors());     
            }

            $checkStockIn   = Stock::selectRaw('SUM(quantity) AS quantity_total')->where([['warehouse_code', $request->warehouse_code], ['item_code', $request->item_code], ['type', 'in']])->first();
            $checkStockOut  = Stock::selectRaw('SUM(quantity) AS quantity_total')->where([['warehouse_code', $request->warehouse_code], ['item_code', $request->item_code], ['type', 'out']])->first();
            $totalStockIn   = $checkStockIn ? $checkStockIn->quantity_total : 0;
            $totalStockOut  = $checkStockOut ? $checkStockOut->quantity_total : 0;
            $totalStock     = $totalStockIn - $totalStockOut;

            if ($totalStock > 0 && $totalStock >= $request->quantity) {
                $stock                  = new Stock;
                $stock->warehouse_code  = $request->warehouse_code;
                $stock->item_code       = $request->item_code;
                $stock->quantity        = $request->quantity;
                $stock->measurement     = $request->measurement;
                $stock->user_update     = Auth::user()->name;
                $stock->type            = "out";

                $stock->save();
                return $this->sendResponse($stock, "Goods Issue");
            } else {
                return $this->sendError('Rejected', ['info'=>'Out of stock!']);
            }
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }

    public function transferWarehouse(Request $request) {
        
        try {
            $validator = Validator::make($request->all(),[
                'warehouse_code_old' => 'required|string|max:64',
                'warehouse_code_new' => 'required|string|max:64',
                'item_code' => 'required|string|max:64',
                'quantity' => 'required|int',
                'measurement' => 'required|string|max:64'
            ]);
            
            if($validator->fails()){
                return $this->sendError('Failed', $validator->errors());     
            }

            $checkStockIn   = Stock::selectRaw('SUM(quantity) AS quantity_total')->where([['warehouse_code', $request->warehouse_code_old], ['item_code', $request->item_code], ['type', 'in']])->first();
            $checkStockOut  = Stock::selectRaw('SUM(quantity) AS quantity_total')->where([['warehouse_code', $request->warehouse_code_old], ['item_code', $request->item_code], ['type', 'out']])->first();
            $totalStockIn   = $checkStockIn ? $checkStockIn->quantity_total : 0;
            $totalStockOut  = $checkStockOut ? $checkStockOut->quantity_total : 0;
            $totalStock     = $totalStockIn - $totalStockOut;

            if ($totalStock > 0 && $totalStock >= $request->quantity) {
                // Out stock from old warehouse 
                $StockOut                   = new Stock;
                $StockOut->warehouse_code   = $request->warehouse_code_old;
                $StockOut->item_code        = $request->item_code;
                $StockOut->quantity         = $request->quantity;
                $StockOut->measurement      = $request->measurement;
                $StockOut->user_update      = Auth::user()->name;
                $StockOut->type             = "out";
                $StockOut->remarks          = "Transfer Warehouse to (".$request->warehouse_code_new.")";
                
                $StockOut->save();

                // Insert to new warehouse 
                $StockIn                   = new Stock;
                $StockIn->warehouse_code   = $request->warehouse_code_new;
                $StockIn->item_code        = $request->item_code;
                $StockIn->quantity         = $request->quantity;
                $StockIn->measurement      = $request->measurement;
                $StockIn->user_update      = Auth::user()->name;
                $StockIn->type             = "in";
                $StockIn->remarks          = "Transfer Warehouse from (".$request->warehouse_code_old.")";
                
                $StockIn->save();

                $data = [
                    'info'          => 'Transfer Warehose',
                    'old_warehouse' => $request->warehouse_code_old,
                    'new_warehouse' => $request->warehouse_code_new,
                    'quantity'      => $request->quantity,
                    'measurement'   => $request->measurement,
                    'status'        => 'Transfer is Successfully.'
                ];

                return $this->sendResponse($data, "Goods Issue");
            } else {
                return $this->sendError('Rejected', ['info'=>'Out of stock!']);
            }
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
}
