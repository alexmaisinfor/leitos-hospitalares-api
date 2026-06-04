<?php

namespace Tests\Feature;

use App\Models\Bed;
use App\Models\BedOccupation;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTransferApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_transfers_a_patient_to_another_bed(): void
    {
        $oldBed = Bed::factory()->create(['identifier' => 'UTI-01']);
        $newBed = Bed::factory()->create(['identifier' => 'UTI-02']);
        $patient = Patient::factory()->create();

        BedOccupation::factory()->create([
            'bed_id' => $oldBed->id,
            'patient_id' => $patient->id,
        ]);

        $response = $this->postJson("/api/patients/{$patient->id}/transfer", [
            'new_bed_id' => $newBed->id,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.bed.id', $newBed->id)
            ->assertJsonPath('data.patient.id', $patient->id);

        $this->assertDatabaseMissing('bed_occupations', [
            'bed_id' => $oldBed->id,
            'patient_id' => $patient->id,
        ]);

        $this->assertDatabaseHas('bed_occupations', [
            'bed_id' => $newBed->id,
            'patient_id' => $patient->id,
        ]);
    }

    public function test_it_rejects_transfer_to_an_occupied_bed(): void
    {
        $patient = Patient::factory()->create();
        $currentBed = Bed::factory()->create();
        $occupiedBed = Bed::factory()->create();

        BedOccupation::factory()->create([
            'bed_id' => $currentBed->id,
            'patient_id' => $patient->id,
        ]);

        BedOccupation::factory()->create([
            'bed_id' => $occupiedBed->id,
            'patient_id' => Patient::factory()->create()->id,
        ]);

        $this->postJson("/api/patients/{$patient->id}/transfer", [
            'new_bed_id' => $occupiedBed->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('new_bed_id');
    }

    public function test_it_rejects_transfer_when_patient_has_no_active_bed(): void
    {
        $patient = Patient::factory()->create();
        $newBed = Bed::factory()->create();

        $this->postJson("/api/patients/{$patient->id}/transfer", [
            'new_bed_id' => $newBed->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('patient_id');
    }

    public function test_it_searches_current_bed_by_patient_cpf(): void
    {
        $patient = Patient::factory()->create(['cpf' => '12345678901']);
        $occupation = BedOccupation::factory()->create([
            'patient_id' => $patient->id,
        ]);

        $this->getJson('/api/patients/search-bed?cpf=123.456.789-01')
            ->assertOk()
            ->assertJsonPath('data.id', $occupation->bed_id)
            ->assertJsonPath('data.patient.id', $patient->id);
    }

    public function test_search_current_bed_returns_not_found_when_patient_is_not_occupied(): void
    {
        Patient::factory()->create(['cpf' => '12345678901']);

        $this->getJson('/api/patients/search-bed?cpf=12345678901')
            ->assertNotFound();
    }
}
