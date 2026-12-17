<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\ServiceEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceEnquiryFactory extends Factory
{
    /** @extends Factory<ServiceEnquiry> */
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->optional()->phoneNumber(),
            'organization' => fake()->optional()->company(),
            'subject' => fake()->sentence(),
            'message' => fake()->paragraph(),
            'preferred_contact_method' => fake()->optional()->randomElement(['email', 'phone']),
            'status' => 'new',
        ];
    }
}
