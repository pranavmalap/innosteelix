<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bob_excel_data', function (Blueprint $table) {
            $table->id();
            $table->string('uniqID')->unique();

            // Columns A to CJ
            $columns = [];

            foreach (range('A', 'Z') as $letter) {
                $columns[] = $letter;
            }

            $prefixes = ['A', 'B', 'C'];
            foreach ($prefixes as $first) {
                foreach (range('A', 'Z') as $second) {
                    $column = $first . $second;
                    $columns[] = $column;
                    if ($column === 'CJ') break 2; // stop at CJ
                }
            }

            foreach ($columns as $column) {
                $table->text($column)->nullable();  // Changed from string() to text()
            }

            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('bob_excel_data');
    }
};
