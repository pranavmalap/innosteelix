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
        Schema::table('banks', function (Blueprint $table) {
            if (!Schema::hasColumn('banks', 'bank_logo')) {
                $table->string('bank_logo')->nullable()->after('code');
            }
    
            if (!Schema::hasColumns('banks', ['created_at', 'updated_at'])) {
                $table->timestamps(); // adds `created_at` and `updated_at`
            }
        });
    }
    
    public function down(): void
    {
        Schema::table('banks', function (Blueprint $table) {
            $table->dropColumn(['bank_logo']);
            $table->dropTimestamps();
        });
    }
    

};
