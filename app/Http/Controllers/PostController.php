<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    //文章列表
    public function index()
    {
        //
    }

   //创建文章的视图界面
    public function create()
    {
        //
    }

    //创建文章的业务逻辑
    public function store(Request $request)
    {
        $this->validate($request,[
            'content'=>['required','max:2000']
        ]);
        Auth::user()->posts()->create(
            [
                'content'=>$request['content']
            ]
        );
        session()->flash('success','文章发表成功');
        return redirect()->back();
    }

    //显示某一文章信息
    public function show(Post $post)
    {
        //
    }

    //修改文章的视图界面
    public function edit(Post $post)
    {
        //
    }

    //修改文章的业务逻辑
    public function update(UpdatePostRequest $request, Post $post)
    {
        //
    }

   //删除一篇文章
    public function destroy(Post $post)
    {
        $this->authorize('destroy',$post);
        $post->delete();
        session()->flash('success','文章删除成功');
        return redirect()->back();
    }
}
