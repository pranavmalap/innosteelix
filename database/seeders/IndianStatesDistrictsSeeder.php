<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\District;

class IndianStatesDistrictsSeeder extends Seeder
{
    public function run()
    {
        $states = [
            ['name' => 'Andhra Pradesh', 'code' => 'AP'],
            ['name' => 'Arunachal Pradesh', 'code' => 'AR'],
            ['name' => 'Assam', 'code' => 'AS'],
            ['name' => 'Bihar', 'code' => 'BR'],
            ['name' => 'Chhattisgarh', 'code' => 'CT'],
            ['name' => 'Goa', 'code' => 'GA'],
            ['name' => 'Gujarat', 'code' => 'GJ'],
            ['name' => 'Haryana', 'code' => 'HR'],
            ['name' => 'Himachal Pradesh', 'code' => 'HP'],
            ['name' => 'Jharkhand', 'code' => 'JH'],
            ['name' => 'Karnataka', 'code' => 'KA'],
            ['name' => 'Kerala', 'code' => 'KL'],
            ['name' => 'Madhya Pradesh', 'code' => 'MP'],
            ['name' => 'Maharashtra', 'code' => 'MH'],
            ['name' => 'Manipur', 'code' => 'MN'],
            ['name' => 'Meghalaya', 'code' => 'ML'],
            ['name' => 'Mizoram', 'code' => 'MZ'],
            ['name' => 'Nagaland', 'code' => 'NL'],
            ['name' => 'Odisha', 'code' => 'OR'],
            ['name' => 'Punjab', 'code' => 'PB'],
            ['name' => 'Rajasthan', 'code' => 'RJ'],
            ['name' => 'Sikkim', 'code' => 'SK'],
            ['name' => 'Tamil Nadu', 'code' => 'TN'],
            ['name' => 'Telangana', 'code' => 'TG'],
            ['name' => 'Tripura', 'code' => 'TR'],
            ['name' => 'Uttar Pradesh', 'code' => 'UP'],
            ['name' => 'Uttarakhand', 'code' => 'UT'],
            ['name' => 'West Bengal', 'code' => 'WB'],
            ['name' => 'Andaman and Nicobar Islands', 'code' => 'AN'],
            ['name' => 'Chandigarh', 'code' => 'CH'],
            ['name' => 'Dadra and Nagar Haveli', 'code' => 'DN'],
            ['name' => 'Daman and Diu', 'code' => 'DD'],
            ['name' => 'Delhi', 'code' => 'DL'],
            ['name' => 'Jammu and Kashmir', 'code' => 'JK'],
            ['name' => 'Ladakh', 'code' => 'LA'],
            ['name' => 'Lakshadweep', 'code' => 'LD'],
            ['name' => 'Puducherry', 'code' => 'PY']
        ];

        foreach ($states as $state) {
            State::create($state);
        }

        // Add some sample districts for each state
        // You can expand this list with actual districts
        $districts = [
            'AP' => ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore'],
            'KA' => ['Bangalore', 'Mysore', 'Hubli', 'Mangalore'],
            'TN' => ['Chennai', 'Coimbatore', 'Madurai', 'Salem'],
            'MH' => ['Mumbai', 'Pune', 'Nagpur', 'Nashik'],
            'DL' => ['New Delhi', 'North Delhi', 'South Delhi', 'East Delhi'],
            // Add more states and their districts as needed
        ];

        foreach ($districts as $stateCode => $districtList) {
            $state = State::where('code', $stateCode)->first();
            if ($state) {
                foreach ($districtList as $districtName) {
                    District::create([
                        'state_id' => $state->id,
                        'name' => $districtName
                    ]);
                }
            }
        }
    }
} 