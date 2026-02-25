<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('uco_excel_data', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID')->unique();

            // Columns A to AP
            $columns = [];

            foreach (range('A', 'Z') as $letter) {
                $columns[] = $letter;
            }

            foreach (range('A', 'A') as $first) {
                foreach (range('A', 'P') as $second) {
                    $columns[] = $first . $second;
                }
            }

            foreach ($columns as $column) {
                $table->string($column)->nullable();
            }

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('uco_excel_data');
    }
};
