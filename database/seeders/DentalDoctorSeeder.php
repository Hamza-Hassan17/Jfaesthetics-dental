<?php

namespace Database\Seeders;

use App\Models\doctor;
use App\Models\employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalDoctorSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach (config('dental.doctors') as $phone => $profile) {
                $employee = employee::firstOrCreate(['phone' => $phone], [
                    'name' => $profile['name'],
                    'qualification' => $profile['qualification'],
                    'position' => 'doctor',
                    'status' => 'active',
                    'salary' => 0,
                    'address' => config('dental.address'),
                    'image' => 'doctor.png',
                ]);

                $doctor = doctor::withTrashed()->firstOrCreate(['employee_id' => $employee->id]);
                if ($doctor->trashed()) {
                    $doctor->restore();
                }
            }
        });
    }
}
