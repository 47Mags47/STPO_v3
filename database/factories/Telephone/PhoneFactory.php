<?php

namespace Database\Factories\Telephone;

use App\Models\Telephone\Contact;
use App\Models\Telephone\Phone;
use App\Models\Telephone\PhoneType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phone>
 */
class PhoneFactory extends Factory
{
    protected $model = Phone::class;

    public function definition(): array
    {
        $type = PhoneType::randomOrCreate();
        $number = '';

        switch ($type->code) {
            case 'mobile':
                $number = $this->faker->numerify('+7 (9##) ###-##-##');
                break;

            case 'city':
                $number = $this->faker->numerify('8 (####) ######');
                break;

            default:
                $number = 'null';
                break;
        }

        return [
            'contact_id' => Contact::randomOrCreate()->id,
            'type_id' => $type->id,
            'number' => $number,
        ];
    }
}
