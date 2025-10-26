<?php

namespace Database\Factories;

use App\Models\Url;
use App\Services\ShortCodeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Url>
 */
class UrlFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Url::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'long_url' => $this->faker->url(),
            'short_code' => '',
            'clicks' => $this->faker->numberBetween(0, 1000),
        ];
    }

    /**
     * Indicate that the URL should have a specific short code.
     */
    public function withShortCode(string $shortCode): static
    {
        return $this->state(fn (array $attributes) => [
            'short_code' => $shortCode,
        ]);
    }

    /**
     * Indicate that the URL should have many clicks.
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'clicks' => $this->faker->numberBetween(100, 10000),
        ]);
    }

    /**
     * Indicate that the URL should have no clicks.
     */
    public function unused(): static
    {
        return $this->state(fn (array $attributes) => [
            'clicks' => 0,
        ]);
    }

    /**
     * Indicate that the URL should be for a specific domain.
     */
    public function forDomain(string $domain): static
    {
        return $this->state(fn (array $attributes) => [
            'long_url' => 'https://' . $domain . '/' . $this->faker->slug(),
        ]);
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Url $url) {
            if (empty($url->short_code)) {
                $url->update([
                    'short_code' => ShortCodeGenerator::generate($url->id),
                ]);
            }
        });
    }
}


