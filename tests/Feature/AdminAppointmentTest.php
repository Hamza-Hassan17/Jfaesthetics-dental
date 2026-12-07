<?php

namespace Tests\Feature;

use App\Http\Livewire\Admins\Appiontment;
use App\Models\patient;
use App\Models\User;
use Database\Seeders\DentalDoctorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAppointmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function creating_an_appointment_saves_the_selected_dental_doctor_and_manual_fee()
    {
        $this->actingAs(User::factory()->create());
        (new DentalDoctorSeeder())->run();

        $doctor = \App\Models\doctor::whereHas('employ', fn ($query) => $query->where('phone', '0334-9775767'))->firstOrFail();

        $patient = patient::create([
            'name' => 'Test Patient', 'email' => 'p@example.com', 'phone' => '923001112233',
            'address' => 'Karachi', 'gender' => 'Female', 'age' => 30, 'bloodgroup' => 'O+',
        ]);

        Livewire::test(Appiontment::class)
            ->call('show_create_form')
            ->set('patient_id', $patient->id)
            ->set('doctor_id', $doctor->id)
            ->set('consultation_fee', 2300)
            ->assertSee('Tuesday, Thursday, Saturday')
            ->assertSee('Dental Implants')
            ->set('intime', '2026-09-01T09:00')
            ->set('description', 'Routine checkup')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'intime' => '2026-09-01 09:00:00',
            'description' => 'Routine checkup',
            'consultation_fee' => 2300,
        ]);

        $appointment = \App\Models\appointment::where('patient_id', $patient->id)->first();
        $this->assertEquals('Dr. Ather Khan', $appointment->doctor->employ->name);
        $this->assertNotEmpty($appointment->case_no);

        $secondDoctor = \App\Models\doctor::whereHas('employ', fn ($query) => $query->where('phone', '0321-2600936'))->firstOrFail();

        Livewire::test(Appiontment::class)
            ->call('edit', $appointment->id)
            ->set('doctor_id', $secondDoctor->id)
            ->set('consultation_fee', 0)
            ->assertSee('Monday, Wednesday, Friday')
            ->assertSee('Root Canal Treatment (Endodontics)')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'doctor_id' => $secondDoctor->id,
            'consultation_fee' => 0,
        ]);
    }
}
