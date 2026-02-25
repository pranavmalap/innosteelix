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
        Schema::create('bgvb_excel_data', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID', 50)->nullable();
        
            // A to Z
            foreach (range('A', 'Z') as $col) {
                $table->string($col, 255)->nullable();
            }
        
            // AA to AQ
            foreach (range('A', 'Q') as $sub) {
                $table->string('A' . $sub, 255)->nullable();
            }
        
            $table->timestamps();
        });
        
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bgvb_excel_data');
    }
};
