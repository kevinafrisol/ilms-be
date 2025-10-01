<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GenderTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('base_genders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::table('base_users', function (Blueprint $table) {
            $table->unsignedBigInteger('gender_id')->after('ward_id')->nullable();
            $table->foreign('gender_id','fk_gender_user')
                ->references('id')
                ->on('base_genders')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('base_users', function (Blueprint $table) {
            $table->dropForeign('fk_gender_user');
            $table->dropColumn('gender_id');
        });
        Schema::dropIfExists('base_genders');
    }
}
