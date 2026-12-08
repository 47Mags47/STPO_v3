<?php

namespace Database\Factories\Telephone;

use App\Models\Telephone\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'full_name' => $this->faker->userName(),
        ];
    }
}
