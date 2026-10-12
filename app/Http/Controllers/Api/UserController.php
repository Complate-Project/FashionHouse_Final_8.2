<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request; 
use App\Http\Controllers\Controller; 
use App\User; 
use Illuminate\Support\Facades\Auth; 
use Validator;

class UserController extends Controller
{
    public $successStatus = 200;

    /* login api 
     * 
     * @return \Illuminate\Http\Response 
    */ 
    public function login(){ 
        if(Auth::attempt(['mobile' => request('mobile'), 'password' => request('password')])){ 
            $user = Auth::user(); 
            $success['token'] =  $user->createToken('MyApp')-> accessToken; 
            return response()->json(['success' => $success], $this-> successStatus); 
        } 
        else{ 
            return response()->json(['error'=>'Unauthorised'], 401); 
        } 
    }

    /* register api
     *
     * @return \Illuminate\Http\Response
    */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required',
            'mobile'    => 'required|digits:11|unique:users',
            'password'  => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 401);
        }

        $data           = new User();
        $data->name     = $request->name;
        $data->mobile   = $request->mobile;
        $data->email    = $request->email;
        $data->role     = $request->role ? $request->role : 'Admin';
        $data->status   = 'Active';
        $data->password = bcrypt($request->password);
        $data->save();

        $success['token'] = $data->createToken('MyApp')->accessToken;
        $success['name']  = $data->name;

        return response()->json(['success' => $success], $this->successStatus);
    }
}

