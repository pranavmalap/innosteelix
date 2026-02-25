<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('state')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('state')->nullable(false)->change(); // only if you want to revert
        });
    }

};
