<?php

namespace Database\Seeders;

use App\Models\Base\Gender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $genders = ['Male', 'Female', 'Other'];
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('base_genders')->truncate();
        foreach ($genders as $gender)
        {
            Gender::create([
                'name'      => $gender,
            ]);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
