<?php

namespace Database\Seeders;

use App\Models\Base\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    # php artisan db:seed --class=DefaultUsersSeeder
    public function run()
    {
        #to find a working framework for API guard

        $users[] = [
            'first_name'          => 'System',
            'last_name'      => 'root',
            'username'         => 'root',
            'email'         => 'root@app.dev',
            'phone_number'         => '0712345678',
            'id_number'         => '12345678',
        ];
        $users[] = [
            'first_name'          => 'Admin',
            'last_name'      => 'Admin',
            'username'         => 'admin',
            'email'         => 'admin@app.dev',
            'phone_number'         => '0712345671',
            'id_number'         => '12345671',
        ];
        $users[] = [
            'first_name'          => 'Mentor',
            'last_name'      => 'mentor',
            'username'         => 'mentor',
            'email'         => 'mentor@app.dev',
            'phone_number'         => '0712345672',
            'id_number'         => '12345672',
        ];
        $users[] = [
            'first_name'          => 'mentee',
            'last_name'      => 'mentee',
            'username'         => 'mentee',
            'email'         => 'mentee@app.dev',
            'phone_number'         => '0712345673',
            'id_number'         => '12345673',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('base_users')->truncate();
        foreach ($users as $entry){
            $user = User::create($entry);
            $user->password = Hash::make('123456');
            $user->save();
        }

        $roots      = [1];
        $admins     = [2];
        $mentors  = [3];
        $mentees  = [4];
        $users = User::whereIn('id', $roots)->get();
        foreach ($users as $user){
            $user->assignRole('root');
        }
        $users = User::whereIn('id', $admins)->get();
        foreach ($users as $user){
            $user->assignRole('admin');
        }
        $users = User::whereIn('id', $mentors)->get();
        foreach ($users as $user){
            $user->assignRole('mentor');
        }
        $users = User::whereIn('id', $mentees)->get();
        foreach ($users as $user){
            $user->assignRole('mentee');
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
