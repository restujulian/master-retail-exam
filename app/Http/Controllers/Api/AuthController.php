<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseResponseController as BaseResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
use Validator;
use App\Models\User;

class AuthController extends BaseResponseController
{
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(),[
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8'
            ]);

            if($validator->fails()){
                return $this->sendError('Failed', $validator->errors());     
            }

            $user = User::create([
                'name'          => $request->name,
                'role'          => 'user',
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'active'        => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s')
            ]);

            if ($user) {
                $token = $user->createToken('API Token Master - Retail Sys by: Restu Julian')->accessToken;

                $result['name']         = $user->name;
                $result['role']         = $user->role;
                $result['email']        = $user->email;
                $result['token']        = $token;
                $result['token_type']   = "Bearer";

                return $this->sendResponse($result, "Registration User");
            } else {
                return $this->sendError('Failed', ['info'=>'The data entered cannot be processed!']);
            }
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
    
    public function login(Request $request){
        try {
            $login_credentials=[
                'email'=>$request->email,
                'password'=>$request->password,
            ];

            if(auth()->attempt($login_credentials)){
                $token= auth()->user()->createToken('API Token Master - Retail Sys by: Restu Julian')->accessToken;
                
                $user = User::find(auth()->user()->id);
                $user->update(['access_token' => $token]);

                $result['token']        = $token;
                $result['token_type']   = "Bearer";
                
                return $this->sendResponse($result, "Logged");
            }
            else{
                return $this->sendError('Failed', ['info'=>'Email and password combination not found!']);
            }
        } catch (\Throwable $th) {
            return $this->sendError('Error', ['info'=>'Internal server error!'], 500);
        }
    }
}
