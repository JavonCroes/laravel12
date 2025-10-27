<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Todo', 'Doing', 'Testing', 'Verify', 'Done'];
        foreach ($names as $name) {
            Activity::firstOrCreate(['name' => $name]);
        }
    }
}

