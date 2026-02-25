<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bank;

class BankSeeder extends Seeder
{
    public function run()
    {
        $banks = [
            ['name' => 'State Bank of India', 'code' => 'SBIN'],
            ['name' => 'HDFC Bank', 'code' => 'HDFC'],
            ['name' => 'ICICI Bank', 'code' => 'ICIC'],
            ['name' => 'Punjab National Bank', 'code' => 'PUNB'],
            ['name' => 'Bank of Baroda', 'code' => 'BARB'],
            ['name' => 'Canara Bank', 'code' => 'CNRB'],
            ['name' => 'Axis Bank', 'code' => 'UTIB'],
            ['name' => 'Union Bank of India', 'code' => 'UBIN'],
            ['name' => 'Bank of India', 'code' => 'BKID'],
            ['name' => 'Central Bank of India', 'code' => 'CBIN'],
            ['name' => 'Indian Bank', 'code' => 'IDIB'],
            ['name' => 'Indian Overseas Bank', 'code' => 'IOBA'],
            ['name' => 'UCO Bank', 'code' => 'UCBA'],
            ['name' => 'Punjab & Sind Bank', 'code' => 'PSIB'],
            ['name' => 'Bank of Maharashtra', 'code' => 'MAHG']
        ];

        foreach ($banks as $bank) {
            Bank::create($bank);
        }
    }
} 