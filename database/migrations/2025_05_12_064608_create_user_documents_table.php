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
        // First drop the existing table if it exists
        Schema::dropIfExists('user_documents');

        Schema::create('user_documents', function (Blueprint $table) {
            $table->id();
            $table->string('ko_code');
            $table->foreign('ko_code')->references('ko_code')->on('users')->onDelete('cascade');
            $table->string('aadhar_no', 19)->unique();
            $table->string('aadhar_card')->nullable();
            $table->string('pancard')->nullable();
            $table->string('signature')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_documents');
    }
};
