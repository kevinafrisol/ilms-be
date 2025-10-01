<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        # php artisan db:seed --class=CountyDataSeeder
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('base_counties')->truncate();
        DB::table('base_county_constituencies')->truncate();
        DB::table('base_county_constituency_wards')->truncate();

        $dataString = file_get_contents('storage/data/counties-data.json');
        $counties   = json_decode($dataString, true);
        $now = Carbon::now();
        $countyID   = 0;
        $districtID = 0;
        $countyData = [];
        $districtData = [];
        $wardData = [];
        foreach ($counties as $county){
            $countyID++;
            $countyData[] = [
                'name'      => $county['name'],
                'created_at'=> $now->format('Y-m-d H:i:s'),
                'updated_at'=> $now->format('Y-m-d H:i:s'),
            ];

            //save districts
            foreach ($county['constituencies'] as $constituency){
                $districtID++;
                $districtData[] = [
                    'county_id' => $countyID,
                    'name'      => $constituency['name'],
                    'created_at'=> $now->format('Y-m-d H:i:s'),
                    'updated_at'=> $now->format('Y-m-d H:i:s'),
                ];

                foreach ($constituency['wards'] as $ward){
                    $wardData[] = [
                        'county_id'     => $countyID,
                        'constituency_id'   => $districtID,
                        'name'          => $ward,
                        'created_at'    => $now->format('Y-m-d H:i:s'),
                        'updated_at'    => $now->format('Y-m-d H:i:s'),
                    ];
                }
            }
        }
        DB::table('base_counties')->insert($countyData);
        DB::table('base_county_constituencies')->insert($districtData);
        DB::table('base_county_constituency_wards')->insert($wardData);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
