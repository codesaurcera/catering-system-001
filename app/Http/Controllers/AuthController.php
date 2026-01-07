<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(){
        return view('pages.login')->with('_page', 'login');
    }

    public function register(){
        return view('pages.signup')->with('_page', 'register');
    }

    public function loginPost(Request $request) 
    {
        $email = trim($request->input('email'));
        $checkEmail = User::where('email', $email)->first();

        if($checkEmail){

            if($checkEmail->status == 'INACTIVE') {
                return response([
                    'errors' => [
                    'error' => ['Your account is inactive. Please contact  administrator.']
                    ],
                    'status' => 'for-verification',
                    'email' => $email
                ], 422);
            }
            
            $credentials = $request->validate([
                'email' => 'required|email|string',
                'password' => 'required|string',
                'remember' => 'boolean',
            ]);
            $remember = $credentials['remember'] ?? false;
            unset($credentials['remember']);
            if(!Auth::attempt($credentials, $remember)){
                return response([
                    'errors' => [
                    'error' => ['Credentials are not correct.']
                    ],
                ], 422);
            }

            return response([
                'status' => 'success',
                'message' => 'Login Success!'
            ]);
        } else {
            return response([
                'errors' => [
                'error' => ['Email not exist.']
                ],
            ], 422);
        }
        
    }

    public function registerPost(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'phone_number' => 'required|string',
            'address' => 'required|string',
            'email' => 'required|email|string|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(6)->mixedCase()->numbers()
            ]
        ]);

        $data['password'] = bcrypt($data['password']);
        
        $user = User::create($data);
        
        if ($user) {
            Auth::login($user);
    
            return response([
                'status' => 'success',
                'message' => 'Account registered successfully!',
            ]);
        }
        
        return response('Something went wrong, please try again.', 500);

    }

    public function logout()
    {
        Auth::logout();
        return response(200);
    }
}
