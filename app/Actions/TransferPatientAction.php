<?php

namespace App\Actions;

use App\Models\Bed;
use App\Models\BedOccupation;
use App\Models\Patient;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferPatientAction
{
    public function execute(Patient $patient, int $newBedId): BedOccupation
    {
        try {
            return DB::transaction(function () use ($patient, $newBedId): BedOccupation {
                $lockedNewBed = Bed::query()->whereKey($newBedId)->lockForUpdate()->firstOrFail();
                $lockedPatient = Patient::query()->whereKey($patient->id)->lockForUpdate()->firstOrFail();

                $currentOccupation = $lockedPatient
                    ->bedOccupation()
                    ->lockForUpdate()
                    ->first();

                if (! $currentOccupation) {
                    throw ValidationException::withMessages([
                        'patient_id' => 'O paciente informado nao possui ocupacao ativa.',
                    ]);
                }

                if ((int) $currentOccupation->bed_id === (int) $lockedNewBed->id) {
                    return $currentOccupation->load(['bed.occupation.patient', 'patient']);
                }

                if ($lockedNewBed->occupation()->lockForUpdate()->exists()) {
                    throw ValidationException::withMessages([
                        'new_bed_id' => 'O novo leito informado ja esta ocupado.',
                    ]);
                }

                $currentOccupation->delete();

                return BedOccupation::query()->create([
                    'bed_id' => $lockedNewBed->id,
                    'patient_id' => $lockedPatient->id,
                    'occupied_at' => now(),
                ])->load(['bed.occupation.patient', 'patient']);
            }, attempts: 3);
        } catch (QueryException $exception) {
            $this->throwBusinessErrorForUniqueConstraint($exception);

            throw $exception;
        }
    }

    private function throwBusinessErrorForUniqueConstraint(QueryException $exception): void
    {
        if ($exception->getCode() !== '23000') {
            return;
        }

        throw ValidationException::withMessages([
            'transfer' => 'Nao foi possivel transferir. O novo leito ou paciente ja possui ocupacao ativa.',
        ]);
    }
}
