<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        $schedules = [
            [
                'subject' => 'Morning Assembly',
                'day' => 'monday',
                'time_in_start' => '07:00',
                'time_in_end' => '07:30',
                'time_out_start' => '08:00',
                'time_out_end' => '08:30',
                'is_active' => true,
            ],
            [
                'subject' => 'General Assembly',
                'day' => 'friday',
                'time_in_start' => '15:00',
                'time_in_end' => '15:30',
                'time_out_start' => '17:00',
                'time_out_end' => '17:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Computer Laboratory',
                'day' => 'tuesday',
                'time_in_start' => '09:00',
                'time_in_end' => '09:30',
                'time_out_start' => '12:00',
                'time_out_end' => '12:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Physics Laboratory',
                'day' => 'wednesday',
                'time_in_start' => '13:00',
                'time_in_end' => '13:30',
                'time_out_start' => '16:00',
                'time_out_end' => '16:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Chemistry Laboratory',
                'day' => 'thursday',
                'time_in_start' => '10:00',
                'time_in_end' => '10:30',
                'time_out_start' => '13:00',
                'time_out_end' => '13:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Library Hours',
                'day' => 'monday',
                'time_in_start' => '14:00',
                'time_in_end' => '14:30',
                'time_out_start' => '16:00',
                'time_out_end' => '16:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Research Workshop',
                'day' => 'wednesday',
                'time_in_start' => '09:00',
                'time_in_end' => '09:30',
                'time_out_start' => '11:00',
                'time_out_end' => '11:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Student Council Meeting',
                'day' => 'friday',
                'time_in_start' => '13:00',
                'time_in_end' => '13:30',
                'time_out_start' => '14:00',
                'time_out_end' => '14:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Sports Training',
                'day' => 'tuesday',
                'time_in_start' => '15:00',
                'time_in_end' => '15:30',
                'time_out_start' => '17:00',
                'time_out_end' => '17:30',
                'is_active' => true,
            ],
            [
                'subject' => 'Music Club',
                'day' => 'thursday',
                'time_in_start' => '14:00',
                'time_in_end' => '14:30',
                'time_out_start' => '16:00',
                'time_out_end' => '16:30',
                'is_active' => true,
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
} 