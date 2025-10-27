<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Project;


class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Create some projects
        $projects = Project::factory(20)->create();

        // Also create at least 10 tasks to satisfy assignment dependencies
        // Tasks will create their own related user and activity if needed
        \App\Models\Task::factory(10)->create([
            // let factory choose random relations; no overrides required
        ]);
    }
}
