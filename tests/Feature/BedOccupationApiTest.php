<?php

namespace Tests\Feature;

use App\Models\Bed;
use App\Models\BedOccupation;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BedOccupationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_occupies_a_bed_with_patient_id(): void
    {
        $bed = Bed::factory()->create(['identifier' => 'UTI-01']);
        $patient = Patient::factory()->create(['cpf' => '12345678901']);

        $response = $this->postJson("/api/beds/{$bed->id}/occupy", [
            'patient_id' => $patient->id,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.bed.id', $bed->id)
            ->assertJsonPath('data.patient.id', $patient->id);

        $this->assertDatabaseHas('bed_occupations', [
            'bed_id' => $bed->id,
            'patient_id' => $patient->id,
        ]);
    }

    public function test_it_occupies_a_bed_with_patient_cpf(): void
    {
        $bed = Bed::factory()->create();
        $patient = Patient::factory()->create(['cpf' => '12345678901']);

        $response = $this->postJson("/api/beds/{$bed->id}/occupy", [
            'cpf' => '123.456.789-01',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.patient.id', $patient->id);
    }

    public function test_it_rejects_occupying_an_already_occupied_bed(): void
    {
        $bed = Bed::factory()->create();
        $currentPatient = Patient::factory()->create();
        $newPatient = Patient::factory()->create();

        BedOccupation::factory()->create([
            'bed_id' => $bed->id,
            'patient_id' => $currentPatient->id,
        ]);

        $response = $this->postJson("/api/beds/{$bed->id}/occupy", [
            'patient_id' => $newPatient->id,
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('bed_id');
    }

    public function test_it_rejects_occupying_a_patient_that_already_has_a_bed(): void
    {
        $currentBed = Bed::factory()->create();
        $newBed = Bed::factory()->create();
        $patient = Patient::factory()->create();

        BedOccupation::factory()->create([
            'bed_id' => $currentBed->id,
            'patient_id' => $patient->id,
        ]);

        $response = $this->postJson("/api/beds/{$newBed->id}/occupy", [
            'patient_id' => $patient->id,
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('patient_id');
    }

    public function test_it_vacates_a_bed(): void
    {
        $occupation = BedOccupation::factory()->create();

        $this->deleteJson("/api/beds/{$occupation->bed_id}/vacate")
            ->assertNoContent();

        $this->assertDatabaseMissing('bed_occupations', [
            'id' => $occupation->id,
        ]);
    }

    public function test_bed_status_returns_current_patient(): void
    {
        $occupation = BedOccupation::factory()->create();

        $this->getJson("/api/beds/{$occupation->bed_id}/status")
            ->assertOk()
            ->assertJsonPath('data.occupied', true)
            ->assertJsonPath('data.patient.id', $occupation->patient_id);
    }

    public function test_beds_index_returns_occupation_status(): void
    {
        $occupied = BedOccupation::factory()->create();
        $freeBed = Bed::factory()->create(['identifier' => 'UTI-99']);

        $this->getJson('/api/beds')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $occupied->bed_id,
                'occupied' => true,
            ])
            ->assertJsonFragment([
                'id' => $freeBed->id,
                'occupied' => false,
            ]);
    }
}
