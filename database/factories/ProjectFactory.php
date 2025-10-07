<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<\App\Models\Project> */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $name = Str::limit($this->faker->unique()->sentence(3), 45, '');
        return [
            'name' => $name,
            'description' => $this->faker->paragraphs(3, true),
        ];
    }
}
