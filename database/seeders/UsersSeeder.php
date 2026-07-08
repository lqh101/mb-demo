<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::factory(50)->create();
        //定制用户信息
        $user = User::find(1);
        $user->name = 'Jack';
        $user->email = 'Jack@qq.com';
        $user->is_admin = true;
        $user->save();

        $user = User::find(2);
        $user->name = 'Tom';
        $user->email = 'Tom@qq.com';
        $user->save();

        $user = User::find(3);
        $user->name = 'Rose';
        $user->email = 'Rose@qq.com';
        $user->save();


    }
}
