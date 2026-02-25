<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sbi_odisha_excel_data', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID')->unique();

            foreach (range('A', 'I') as $col) {
                $table->string($col)->nullable();
            }

            $table->timestamps(); // adds created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sbi_odisha_excel_data');
    }
};
