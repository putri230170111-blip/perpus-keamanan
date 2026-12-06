<?php

namespace Database\Factories;

use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Password bawaan yang dipakai ulang pada factory pengujian.
     */
    protected static ?string $password;

    /**
     * Definisi nilai bawaan model User (data fiktif).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $teleponFiktif = '0812'.fake()->numerify('########');

        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'telepon_enc' => app(AesGcmService::class)->encrypt($teleponFiktif),
            'role' => 'anggota',
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Menandai akun uji sebagai admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }
}
