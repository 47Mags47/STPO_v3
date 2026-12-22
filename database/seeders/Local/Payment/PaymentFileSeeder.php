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
    public function run(): void
    {
        $event_ids      = Event::pluck('id')->random(3);
        $bank_ids       = Bank::pluck('id')->random(3);
        $division_ids   = Division::pluck('id')->random(3);
        $fileId         = UploadFile::emptyFile()->file_id;
        $now            = now();

        $chunk = [];

        foreach ($event_ids as $event_id) {
            foreach ($bank_ids as $bank_id) {
                foreach ($division_ids as $division_id) {
                    $chunk[] = array_merge(
                        PaymentFile::factory()->make([
                            'event_id'    => $event_id,
                            'bank_id'     => $bank_id,
                            'division_id' => $division_id,
                            'file_id'     => $fileId,
                        ])->attributesToArray(),
                        ['created_at' => $now, 'updated_at' => $now]
                    );
                }
            }
        }

        PaymentFile::insertOrIgnore($chunk);
    }
}
