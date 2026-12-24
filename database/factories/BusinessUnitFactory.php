<?php

namespace Database\Factories;

use App\Models\BusinessUnit;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessUnit>
 */
class BusinessUnitFactory extends Factory
{
    protected $model = BusinessUnit::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'code' => 'BU-'.strtoupper($this->faker->unique()->bothify('???###')),
            'name' => $this->faker->unique()->words(3, true),
            'description' => $this->faker->sentence(),
            'head_user_id' => null,
            'image' => null,
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['status' => 'inactive']);
    }
}
