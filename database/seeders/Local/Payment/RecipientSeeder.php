<?php

namespace Database\Seeders\Local\Payment;

use App\Models\Payment\PaymentFile;
use App\Models\Payment\Recipient;
use Illuminate\Database\Seeder;

class RecipientSeeder extends Seeder
{
    public function run(): void
    {
        $paymentFilesIds = PaymentFile::pluck('id');

        foreach ($paymentFilesIds as $fileId) {
            Recipient::factory(5)->create([
                'file_id' => $fileId,
            ]);
        }
    }
}
