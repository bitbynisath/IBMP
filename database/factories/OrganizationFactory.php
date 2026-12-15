<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    protected $model = Organization::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parent_id' => null,
            'org_type' => 'company',
            'code' => 'ORG-'.strtoupper($this->faker->unique()->bothify('???###')),
            'name' => $this->faker->company(),
            'registration_no' => $this->faker->bothify('REG-#####'),
            'founded_by' => $this->faker->name(),
            'address' => $this->faker->address(),
            'phone' => $this->faker->numerify('011#######'),
            'email' => $this->faker->companyEmail(),
            'currency_code' => 'LKR',
            'image' => null,
            'status' => 'active',
        ];
    }

    public function group(): static
    {
        return $this->state(fn () => ['org_type' => 'group', 'parent_id' => null]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['status' => 'inactive']);
    }
}
