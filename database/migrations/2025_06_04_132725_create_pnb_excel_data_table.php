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
        Schema::create('pnb_excelData', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID')->unique();

            // Columns A to DV => col_a to col_dv
            foreach (range('A', 'Z') as $letter) {
                $table->string($letter)->nullable();
            }

            $prefixes = range('A', 'D');
            foreach ($prefixes as $first) {
                foreach (range('A', 'Z') as $second) {
                    $column = $first . $second;
                    if ($column === 'DW') break; // Stop at DV
                    $table->text($column)->nullable();
                }
            }

            $table->timestamps(); // created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('pnb_excelData');
    }
};
