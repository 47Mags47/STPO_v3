<?php

namespace Database\Seeders\Local\Telephone;

use App\Models\Telephone\Contact;
use App\Models\Telephone\Group;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contacts = Contact::factory(10)->create();

        $contacts->each(function (Contact $contact) {
            $contact->groups()->attach(Group::all()->random(rand(0,3))->pluck("id")->toArray());
        });
    }
}
