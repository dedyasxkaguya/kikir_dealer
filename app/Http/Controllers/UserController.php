<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        if(!$users){
            return response()->json([
                "status"=>"failed",
                "data"=>"Blablabla"
            ],404);
        }
        return response()->json([
            "status"=>"success",
            "data"=>$users
        ],200);
    }
    public function storeData(Request $request){
        $users = new User();
        $users->name=$request->name;
        $users->email=$request->email;
        $users->password=Hash::make($request->password);
        $users->user_agent=$request->userAgent();
        $users->save();

        // return response()->json([
        //     "status"=>"success",
        //     "data"=>$users,
        //     "Message"=>"Berhasil menambahkan data"
        // ]);
        return redirect()->route('dashboard',["user"=>$users]);
    }
    public function login(Request $request) {
        $request->validate([
            "email"=>"required",
            "password"=>"required"
        ]);
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){
            $data = Auth::user();
            return redirect()->intended(route('dashboard',["user"=>$data->id]));
        }else{
            return response()->json([
                "status"=>"failed",
                "message"=>"Data tidak ada di database"
            ]);
        }
    }
}
