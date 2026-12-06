<?php

namespace Database\Factories;

use App\Models\Passport;
use App\Models\User;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;

class PassportFactory extends Factory
{
    protected $model = Passport::class;

    public function definition(): array
    {
        return [
            'citizen_id' => null,
            'previous_passport_id' => null,
            'passport_number' => $this->generatePassportNumber(),
            'governorate_id' => Governorate::inRandomOrder()->value('id'),

            'witness_1_front' => 'passports/witnesses/01M86YSXF60256X628D1YBPP9G.jpg',
            'witness_1_back' => 'passports/witnesses/01M86YSXFA0VRAXMXWRGXMQR38.jpg',
            'witness_2_front' => 'passports/witnesses/01M86YSXFF2AES9B2S5SK0XQ9A.jpeg',
            'witness_2_back' => 'passports/witnesses/01M86YSXFKAZVMBV371XGXHKGN.jpeg',

            'issue_date' => null,
            'expiry_date' => null,

            'type' => fake()->randomElement([
                'ordinary',
                'diplomatic',
                'official',
            ]),

            'status' => 'pending',
            'notes' => fake()->optional()->sentence(),
            'rejection_reason' => null,
            'print_count' => 0,

            'issued_by' => User::inRandomOrder()->value('id'),
            'approved_by' => null,
            'approved_at' => null,
        ];
    }

    protected function generatePassportNumber(): string
    {
        do {
            $number = (string) fake()->unique()->numerify('########');
        } while (Passport::where('passport_number', $number)->exists());

        return $number;
    }
}
