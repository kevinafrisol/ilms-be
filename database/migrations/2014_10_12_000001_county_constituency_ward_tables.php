<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CountyConstituencyWardTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('base_counties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('base_county_constituencies', function (Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('county_id')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('county_id','fk_county_constituency_county')
                ->references('id')
                ->on('base_counties');
        });

        Schema::create('base_county_constituency_wards', function (Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('county_id')->nullable();
            $table->unsignedBigInteger('constituency_id')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('county_id','fk_county_constituency_ward_county')
                ->references('id')
                ->on('base_counties');

            $table->foreign('constituency_id','fk_county_constituency_ward_constituency')
                ->references('id')
                ->on('base_county_constituencies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('base_county_constituency_wards', function (Blueprint $table){
            $table->dropForeign('fk_county_constituency_ward_county');
            $table->dropForeign('fk_county_constituency_ward_constituency');
        });
        Schema::table('base_county_constituencies', function (Blueprint $table){
            $table->dropForeign('fk_county_constituency_county');
        });
        Schema::dropIfExists('base_county_constituency_wards');
        Schema::dropIfExists('base_county_constituencies');
        Schema::dropIfExists('base_counties');
    }
}
