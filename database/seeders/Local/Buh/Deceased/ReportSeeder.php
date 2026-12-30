<?php

namespace Database\Seeders\Local\Buh\Deceased;

use App\Models\Buh\Deceased\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Report::factory(3)->create();
    }
}
