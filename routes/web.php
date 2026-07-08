<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\FansController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

//path
Route::get('/',[BaseController::class,'home'])->name('home');
Route::get('help',[BaseController::class,'help'])->name('help');
Route::get('about',[BaseController::class,'about'])->name('about');

//关注和粉丝列表页
Route::get('users/{user}/fans',[UsersController::class,'getFans'])->name('users.fans');
Route::get('users/{user}/fanings',[UsersController::class,'getFanings'])->name('users.fanings');

//用户资源路由
Route::resource('users',UsersController::class);

//用户登录和退出登录
Route::get('login',[AuthController::class,'loginWeb'])->name('login');
Route::post('login',[AuthController::class,'loginOpt'])->name('login');
Route::delete('logout',[AuthController::class,'logout'])->name('logout');

//激活账号注册
Route::get('account/active/{token}',[UsersController::class,'accountActive'])->name('account.active');

//重置密码，输入邮箱页面
Route::get('repassword/email/web',[PasswordController::class,'repasswordEmailWeb'])->name('repassword.email.web');
//用户重置密码邮箱点的url
Route::get('repassword/url/{token}',[PasswordController::class,'repasswordUrl'])->name('repassword.url');
//发送邮件到目标邮箱
Route::post('repassword/send/email',[PasswordController::class,'repasswordSendEmail'])->name('repassword.send.email');
//密码重置
Route::post('password/reset',[PasswordController::class,'passwordReset'])->name('password.reset');

//文章的资源路由
Route::resource('post',PostController::class);

//关注和取消关注
Route::post('user/fan/{user}',[FansController::class,'fanUser'])->name('fan.user');
Route::delete('user/unfan/{user}',[FansController::class,'unfanUser'])->name('unfan.user');
