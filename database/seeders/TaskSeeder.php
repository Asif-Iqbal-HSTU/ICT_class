<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tasks')->insert([
            [
                'title' => 'Learn Laravel',
                'description' => 'Understand Laravel routing, controllers, and Blade templates.',
                'completed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Create To-Do App',
                'description' => 'Build a simple CRUD application using Laravel and Blade.',
                'completed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Learn Eloquent ORM',
                'description' => 'Practice inserting, updating, deleting, and retrieving records.',
                'completed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Practice Bootstrap',
                'description' => 'Create a responsive user interface for the task list.',
                'completed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Complete Laravel Project',
                'description' => null,
                'completed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
