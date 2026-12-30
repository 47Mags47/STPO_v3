<?php

namespace Database\Seeders\Local\Buh\Deceased;

use App\Models\Buh\Deceased\Recipient;
use App\Models\Buh\Deceased\Report;
use Illuminate\Database\Seeder;

class RecipientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Report::all()->each(function (Report $report) {
            Recipient::factory(10)->create([
                'report_id' => $report->id,
            ]);
        });
    }
}
