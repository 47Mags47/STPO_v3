<?php

namespace Database\Factories\Buh\Deceased;

use App\Models\Buh\Deceased\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => $this->faker->numerify('###-#######'),
            'in_date' => now()->addDay($this->faker->numberBetween(-5, 5)),
        ];
    }
}
