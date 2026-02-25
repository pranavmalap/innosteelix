<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_banks', function (Blueprint $table) {
            $table->id();
            $table->integer('ko_code')->unique();
            $table->foreign('ko_code')->references('id')->on('users')->onDelete('cascade');
            $table->string('bank_name');
            $table->string('branch_name');
            $table->string('ifsc_code');
            $table->string('passbook');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_banks');
    }
};
