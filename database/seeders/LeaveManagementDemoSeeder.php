<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class LeaveManagementDemoSeeder extends Seeder
{
    /**
     * Seed demo data for users, employees, and leave requests.
     */
    public function run(): void
    {
        $faker = fake('uk_UA');
        $defaultPassword = Hash::make('Password123!');
        $leaveTypes = array_keys(config('leave.types'));
        $statusPool = ['Pending', 'Approved', 'Rejected'];

        // Ensure admin account exists
        User::updateOrCreate(
            ['email' => 'admin@leavems.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $demoEmployees = [
            ['name' => 'Іван Петренко', 'email' => 'ivan.petrenko@chnu.edu.ua'],
            ['name' => 'Оксана Шевченко', 'email' => 'oksana.shevchenko@chnu.edu.ua'],
            ['name' => 'Михайло Гончар', 'email' => 'mykhailo.honchar@chnu.edu.ua'],
            ['name' => 'Наталія Бойко', 'email' => 'nataliia.boiko@chnu.edu.ua'],
            ['name' => 'Юрій Коваленко', 'email' => 'yurii.kovalenko@chnu.edu.ua'],
            ['name' => 'Софія Романюк', 'email' => 'sofiia.romaniuk@chnu.edu.ua'],
            ['name' => 'Андрій Левченко', 'email' => 'andrii.levchenko@chnu.edu.ua'],
            ['name' => 'Марія Климчук', 'email' => 'mariia.klymchuk@chnu.edu.ua'],
            ['name' => 'Олег Васильчук', 'email' => 'oleh.vasylchuk@chnu.edu.ua'],
            ['name' => 'Катерина Стельмах', 'email' => 'kateryna.stelmakh@chnu.edu.ua'],
        ];

        foreach ($demoEmployees as $person) {
            $user = User::updateOrCreate(
                ['email' => $person['email']],
                [
                    'name' => $person['name'],
                    'password' => $defaultPassword,
                    'role' => 'user',
                    'email_verified_at' => now(),
                ]
            );

            $employee = Employee::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'casual_leave' => 0,
                    'sick_leave' => 0,
                    'emergency_leave' => 0,
                    'total_leave' => 0,
                    'status' => 'active',
                ]
            );

            // Reset previous leave requests for idempotency
            $employee->leaveRequests()->delete();

            $leaveCounters = [
                'casual_leave' => 0,
                'sick_leave' => 0,
                'emergency_leave' => 0,
                'total_leave' => 0,
            ];

            $requestCount = rand(2, 4);

            for ($i = 0; $i < $requestCount; $i++) {
                $leaveType = Arr::random($leaveTypes);
                $status = Arr::random($statusPool);

                $startDate = Carbon::instance($faker->dateTimeBetween('-4 months', '+3 months'));
                $duration = rand(2, 10);
                $endDate = (clone $startDate)->addDays($duration);

                $comment = $status === 'Rejected'
                    ? $faker->sentence(6)
                    : null;

                LeaveRequest::create([
                    'employee_id' => $employee->id,
                    'leave_type' => $leaveType,
                    'leave_from' => $startDate->toDateString(),
                    'leave_to' => $endDate->toDateString(),
                    'reason' => $faker->sentence(12),
                    'status' => $status,
                    'comment' => $comment,
                ]);

                if ($status === 'Approved') {
                    $trackColumn = data_get(config('leave.types'), $leaveType . '.track_column');
                    $days = $startDate->diffInDays($endDate) + 1;
                    if ($trackColumn && array_key_exists($trackColumn, $leaveCounters)) {
                        $leaveCounters[$trackColumn] += $days;
                    }
                    $leaveCounters['total_leave'] += $days;
                }
            }

            $employee->update($leaveCounters);
        }
    }
}
