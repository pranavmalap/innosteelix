<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bank;
use App\Models\BankBranch;

class BankBranchSeeder extends Seeder
{
    public function run()
    {
        // Get all banks
        $banks = Bank::all();

        foreach ($banks as $bank) {
            // Create 2-3 branches for each bank
            for ($i = 1; $i <= rand(2, 3); $i++) {
                BankBranch::create([
                    'bank_id' => $bank->id,
                    'name' => $bank->name . ' Branch ' . $i,
                    'ifsc_code' => $bank->code . '0' . str_pad($i, 6, '0', STR_PAD_LEFT),
                    'address' => 'Sample Address ' . $i,
                    'city' => 'Sample City',
                    'state' => 'Sample State',
                    'pincode' => rand(100000, 999999)
                ]);
            }
        }
    }
} 