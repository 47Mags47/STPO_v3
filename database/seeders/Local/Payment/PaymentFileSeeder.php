<?php

namespace Database\Seeders\Local\Payment;

use App\Models\Administrate\Bank;
use App\Models\Administrate\Division;
use App\Models\Base\UploadFile;
use App\Models\Payment\Event;
use App\Models\Payment\PaymentFile;
use Illuminate\Database\Seeder;

class PaymentFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::get('id')->pluck('id')->each(function ($eventId) {
            Bank::get('id')->pluck('id')->random(5)->each(function ($bankId) use ($eventId) {
                Division::get('id')->pluck('id')->random(5)->each(function ($divisionId) use ($eventId, $bankId) {
                    PaymentFile::factory()->create([
                        'event_id' => $eventId,
                        'bank_id' => $bankId,
                        'division_id' => $divisionId,
                        'file_id' => UploadFile::emptyFile()->file_id
                    ]);
                });
            });
        });
    }
}
