<?php

namespace Database\Seeders\Prod\Telephone;

use App\Models\Telephone\PhoneType;
use Illuminate\Database\Seeder;

class PhoneTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PhoneType::create([
            'code' => 'mobile',
            'name'=> 'Мобильный',
        ]);

        PhoneType::create([
            'code' => 'city',
            'name'=> 'Городской',
        ]);
    }
}
