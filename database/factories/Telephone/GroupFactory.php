<?php

namespace Database\Factories\Telephone;

use App\Models\Telephone\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    protected $model = Group::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->company(),
            'parent_id' => $this->faker->boolean() ? Group::randomOrCreate()->id : null,
        ];
    }
}
