<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller{
    public function __construct(){
        $this->middleware('guest')->only(['loginWeb']);
        $this->middleware('throttle:60,1')->only(['loginWeb']);
    }

    public function loginWeb(){
        return view('auth.login_web');
    }
    public function loginOpt(Request $request){
      $data =  $this->validate($request,[
            'email'=>['required','email','max:200'],
            'password'=>['required','min:6']
        ]);

       if(Auth::attempt($data,$request->has('remember'))){
           //判断是否已激活
           if(Auth::user()->is_actived){
               session()->flash('success','登陆成功,欢迎回来！');
               $default_url = route('users.show',Auth::user());
               return redirect()->intended($default_url);
           }else{
               Auth::logout();
               session()->flash('warning','您的账号还未完成激活，请到您注册的邮箱进行激活后重新登录！');
               return redirect('/');
           }

       }else{
           session()->flash('danger','登录失败，账号和密码不相匹配');
           return redirect()->back()->withInput();
       }
    }
    public function logout(){
        Auth::logout();
        session()->flash('success','退出登录成功！');
        return redirect()->route('login');
    }
}
