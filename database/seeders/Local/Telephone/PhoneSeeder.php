<?php

namespace Database\Seeders\Local\Telephone;

use App\Models\Telephone\Contact;
use App\Models\Telephone\Phone;
use Illuminate\Database\Seeder;

class PhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::all()->each(function (Contact $contact) {
            Phone::factory(rand(1, 7))->create([
                'contact_id' => $contact->id
            ]);
        });
    }
}
