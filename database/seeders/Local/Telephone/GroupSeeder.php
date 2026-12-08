<?php

namespace Database\Seeders\Local\Telephone;

use App\Models\Telephone\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Group::factory(10)->create();
    }
}
