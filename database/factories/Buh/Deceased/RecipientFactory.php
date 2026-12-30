<?php

namespace Database\Factories\Buh\Deceased;

use App\Models\Buh\Deceased\Recipient;
use App\Models\Buh\Deceased\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipient>
 */
class RecipientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $deceasedGender = $this->faker->boolean()
            ? 'male'
            : 'female';

        $famalyGender = $this->faker->boolean()
            ? 'male'
            : 'female';

        $recipientGender = $this->faker->boolean()
            ? 'male'
            : 'female';

        return [
            'deceased_last_name' => $this->faker->lastName($deceasedGender),
            'deceased_first_name' => $this->faker->firstName($deceasedGender),
            'deceased_middle_name' => $this->faker->firstName('male') . ($deceasedGender === 'male' ? 'ов' : 'ова'),
            'famaly_member_last_name' => $this->faker->lastName($famalyGender),
            'famaly_member_first_name' => $this->faker->firstName($famalyGender),
            'famaly_member_middle_name' => $this->faker->firstName('male') . ($famalyGender === 'male' ? 'ов' : 'ова'),
            'recipient_last_name' => $this->faker->lastName($recipientGender),
            'recipient_first_name' => $this->faker->firstName($recipientGender),
            'recipient_middle_name' => $this->faker->firstName('male') . ($recipientGender === 'male' ? 'ов' : 'ова'),
            'is_recipient' => $this->faker->boolean(),
            'account' => $this->faker->numerify('####################'),
            'summ' => $this->faker->randomFloat(2, 0, 10000),
            'report_id' => Report::randomOrCreate(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Recipient $recipient) {
            if ($recipient->report_id === null)
                $recipient->report_id = Report::randomOrCreate();
        });
    }
}
