<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ugb_excel_data', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID')->index();

            // Columns A to AM
            foreach (range('A', 'Z') as $col) {
                $table->text($col)->nullable();
            }
            foreach (range('A', 'M') as $col) {
                $table->text('A' . $col)->nullable();
            }

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ugb_excel_data');
    }
};
