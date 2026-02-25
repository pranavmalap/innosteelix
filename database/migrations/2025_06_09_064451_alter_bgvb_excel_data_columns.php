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
        Schema::table('bgvb_excel_data', function (Blueprint $table) {
            foreach (range('A', 'Z') as $col) {
                $table->string($col, 255)->nullable()->change();
            }

            foreach (range('A', 'Q') as $sub) {
                $table->string('A' . $sub, 255)->nullable()->change();
            }
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bgvb_excel_data', function (Blueprint $table) {
            //
        });
    }
};
