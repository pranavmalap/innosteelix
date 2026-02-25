<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('district')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('district')->nullable(false)->change(); // Optional revert
        });
    }
};
