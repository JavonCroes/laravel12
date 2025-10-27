<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

/** @extends Factory<\App\Models\Task> */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $start = Carbon::now()->subDays($this->faker->numberBetween(0, 30));
        $end = (clone $start)->addDays($this->faker->numberBetween(10, 30));

        $text = Str::limit($this->faker->text(200), 200, '');
        if (strlen($text) < 10) {
            $text = str_pad($text, 10, 'x');
        }

        return [
            'task' => $text,
            'begindate' => $start->toDateString(),
            'enddate' => $end->toDateString(),
            'user_id' => User::factory(),
            'project_id' => Project::factory(),
            'activity_id' => Activity::factory(),
        ];
    }
}

