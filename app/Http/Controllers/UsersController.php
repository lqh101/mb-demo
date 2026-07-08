<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;


class UsersController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['edit','update','destroy']);
        $this->middleware('guest')->only(['create']);
    }
    public function index(){
        $users = User::paginate(10);
        return view('users.index',compact('users'));
    }
    public function create(){
        return view('users.create');
    }
    public function show(User $user){
        $posts = $user->posts()->orderBy('created_at','DESC')->paginate(8);
        return view('users.show',compact('user','posts'));
    }
    //实现注册用户业务
    public function store(Request $request){
        $this->validate($request,[
            'name'=>['required','min:3',Rule::unique('users'),'max:100'],
            'email'=>['required','email',Rule::unique('users')],
            'password'=>['required','min:6','confirmed']
        ]);
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);
        session()->flash('warning','恭喜您，注册成功！请前往注册邮箱完成激活!');
        $this->sendActiveToEmail($user);

        return redirect()->route('login');
    }
    //修改用户的界面
    public function edit(User $user){
        $this->authorize('update',$user);
        return view('users.edit',compact('user'));
    }
    public function update(Request $request,User $user){
        $this->authorize('update',$user);
        $this->validate($request,[
            'name'=>['required','min:3','max:100',Rule::unique('users')->ignore($user->id)],
            'password'=>['nullable','confirmed','min:6']
        ]);
        $data = [];
        $data['name'] = $request->name;
        if($request->password){
            $data['password'] = bcrypt($request->password);
        }
        $user->update($data);
        session()->flash('success','恭喜你,修改个人资料成功！');
        return redirect()->route('users.show',$user);
    }

    //删除
    public function destroy(User $user){
        $this->authorize('destroy',$user);
        $user->delete();
        session()->flash('success','删除成功');
        return redirect()->back();
    }

    //发送账号激活码到邮箱
    protected function sendActiveToEmail($user){
        $view = 'emails.active';
        $data = compact('user');
        $to = $user->email;
        $subject = '欢迎注册Message Board账号，请确认邮件并激活';
        Mail::send($view,$data,function ($message) use ($to,$subject) {
           $message->to($to)->subject($subject);
        });
    }
    //激活账号
    public function accountActive($token){
        $user = User::where('active_token',$token)->firstOrFail();
        $user->active_token = null;
        $user->is_actived = true;
        $user->save();

        Auth::login($user);
        session()->flash('success','恭喜您，激活账号成功！');
        return redirect()->route('users.show',[$user]);
    }

    public function getFans(User $user){
        $fans = $user->fans()->paginate(8);
        $title = $user->name.'的粉丝';
        return view('users.fans',compact('fans','title'));
    }
    public function getFanings(User $user){
        $fanings = $user->fanings()->paginate(8);
        $title = $user->name.'关注的人';
        return view('users.fanings',compact('fanings','title'));
    }

}
