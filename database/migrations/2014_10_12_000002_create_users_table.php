<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('base_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('county_id')->nullable();
            $table->unsignedBigInteger('constituency_id')->nullable();
            $table->unsignedBigInteger('ward_id')->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('phone_number')->unique();
            $table->string('physical_address_1')->nullable();
            $table->string('physical_address_2')->nullable();
            $table->string('dob')->nullable();
            $table->string('id_number')->unique()->comment('ID Number or Passport Number');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('county_id','fk_user_county')
                ->references('id')
                ->on('base_counties')
                ->onDelete('restrict');
            $table->foreign('constituency_id','fk_user_constituency')
                ->references('id')
                ->on('base_county_constituencies')
                ->onDelete('restrict');
            $table->foreign('ward_id','fk_user_ward')
                ->references('id')
                ->on('base_county_constituency_wards')
                ->onDelete('restrict');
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
            $table->dropForeign('fk_user_county');
            $table->dropForeign('fk_user_constituency');
            $table->dropForeign('fk_user_ward');
        });
        Schema::dropIfExists('base_users');
    }
}
