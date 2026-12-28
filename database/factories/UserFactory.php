<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Wallo\FilamentCompanies\FilamentCompanies;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password = null;

    /**
     * Define the model's default state.
     *
     * @return array{name: string, email: string, email_verified_at: Carbon, password: string, remember_token: string, profile_photo_path: null, current_company_id: null}
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'current_company_id' => null,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user should have a personal company.
     *
     * @param  (callable(CompanyFactory): CompanyFactory)|null  $callback
     */
    public function withPersonalCompany(?callable $callback = null): static
    {
        if (! FilamentCompanies::hasCompanyFeatures()) {
            return $this->state([]);
        }

        $factory = Company::factory()->state(function (array $attributes, ?Model $user): array {
            $name = $user instanceof User ? $user->name : 'User';
            $userId = $user instanceof User ? $user->id : null;

            return [
                'name' => $name.'\'s Company',
                'user_id' => $userId,
                'personal_company' => true,
            ];
        });

        if ($callback !== null) {
            $factory = $callback($factory);
        }

        return $this->has($factory, 'ownedCompanies');
    }
}
