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
        Schema::create('pbgb_excel_data', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID');
            foreach (array_merge(range('A', 'Z'), array_map(fn($c) => 'A' . $c, range('A', 'Z')), array_map(fn($c) => 'B' . $c, range('A', 'M'))) as $col) {
                $table->text($col)->nullable();
            }
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbgb_excel_data');
    }
};
