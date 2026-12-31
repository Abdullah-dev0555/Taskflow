<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaskflowSeeder extends Seeder
{
    public function run(): void
    {
        // Create or Update Users

        $users = [
            [
                'name' => 'Ali Khan',
                'email' => 'ali@gmail.com',
            ],
            [
                'name' => 'Ahmed Ali',
                'email' => 'ahmed@gmail.com',
            ],
            [
                'name' => 'Sara Khan',
                'email' => 'sara@gmail.com',
            ],
            [
                'name' => 'Usman Malik',
                'email' => 'usman@gmail.com',
            ],
            [
                'name' => 'Ayesha Noor',
                'email' => 'ayesha@gmail.com',
            ],
        ];

        foreach ($users as $user) {

            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // Get User IDs

        $userIds = DB::table('users')
            ->whereIn('email', array_column($users, 'email'))
            ->pluck('id', 'email');

        // Create or Update Tasks

        $tasks = [
            ['ali@gmail.com', 'Learn Laravel', 'Learn Laravel fundamentals', 'pending', '2027-01-05'],
            ['ali@gmail.com', 'Build TaskFlow', 'Develop a task management application', 'In Progress', '2027-01-10'],
            ['ali@gmail.com', 'Learn PHP', 'Practice PHP concepts', 'completed', '2027-01-03'],
            ['ali@gmail.com', 'Practice MySQL', 'Learn database queries', 'pending', '2027-01-12'],

            ['ahmed@gmail.com', 'Create Portfolio', 'Build a personal portfolio', 'In Progress', '2027-01-15'],
            ['ahmed@gmail.com', 'Learn HTML', 'Practice HTML elements', 'completed', '2027-01-06'],
            ['ahmed@gmail.com', 'Learn CSS', 'Practice CSS styling', 'pending', '2027-01-20'],
            ['ahmed@gmail.com', 'JavaScript Basics', 'Learn JavaScript fundamentals', 'pending', '2027-01-22'],

            ['sara@gmail.com', 'Design Website', 'Create website UI design', 'completed', '2027-01-08'],
            ['sara@gmail.com', 'Learn Bootstrap', 'Practice Bootstrap components', 'In Progress', '2027-01-18'],
            ['sara@gmail.com', 'Study JavaScript', 'Practice JavaScript functions', 'pending', '2027-01-25'],
            ['sara@gmail.com', 'Build Landing Page', 'Create a responsive landing page', 'pending', '2027-01-28'],

            ['usman@gmail.com', 'Learn Git', 'Understand Git commands', 'completed', '2027-01-09'],
            ['usman@gmail.com', 'Learn GitHub', 'Practice GitHub repositories', 'pending', '2027-01-19'],
            ['usman@gmail.com', 'Create API', 'Build a REST API using Laravel', 'In Progress', '2027-01-24'],
            ['usman@gmail.com', 'Test API', 'Test API endpoints', 'pending', '2027-01-29'],

            ['ayesha@gmail.com', 'Learn React', 'Study React components', 'In Progress', '2027-01-14'],
            ['ayesha@gmail.com', 'Learn Vue', 'Understand Vue basics', 'pending', '2027-01-21'],
            ['ayesha@gmail.com', 'Build Dashboard', 'Create an admin dashboard', 'completed', '2027-01-26'],
            ['ayesha@gmail.com', 'Test Project', 'Perform final project testing', 'pending', '2027-01-30'],
        ];

        foreach ($tasks as $task) {

            DB::table('tasks')->updateOrInsert(
                [
                    'user_id' => $userIds[$task[0]],
                    'title' => $task[1],
                ],
                [
                    'description' => $task[2],
                    'status' => $task[3],
                    'due_date' => $task[4],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
