<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UsersFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->email,
            'email_verified_at' => $this->faker->date('Y-m-d H:i:s'),
            'password' => $this->faker->lexify('1???@???A???'),
            'api_token' => $this->faker->text($this->faker->numberBetween(5, 80)),
            'remember_token' => $this->faker->text($this->faker->numberBetween(5, 100)),
            'created_at' => $this->faker->date('Y-m-d H:i:s'),
            'updated_at' => $this->faker->date('Y-m-d H:i:s'),
            'gender' => $this->faker->boolean,
            'photo' => $this->faker->text($this->faker->numberBetween(5, 255)),
            'phone' => $this->faker->numerify('0##########'),
            'default_sc_id' => $this->faker->numberBetween(0, 999),
            'city_id' => $this->faker->numberBetween(0, 999),
            'province_id' => $this->faker->numberBetween(0, 999),
            'status' => $this->faker->boolean
        ];
    }
}
