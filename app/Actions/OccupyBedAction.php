<?php

namespace App\Actions;

use App\Models\Bed;
use App\Models\BedOccupation;
use App\Models\Patient;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OccupyBedAction
{
    public function execute(Bed $bed, array $data): BedOccupation
    {
        try {
            return DB::transaction(function () use ($bed, $data): BedOccupation {
                $lockedBed = Bed::query()->whereKey($bed->id)->lockForUpdate()->firstOrFail();
                $lockedPatient = $this->resolvePatient($data);

                if ($lockedBed->occupation()->lockForUpdate()->exists()) {
                    throw ValidationException::withMessages([
                        'bed_id' => 'O leito informado ja esta ocupado.',
                    ]);
                }

                if ($lockedPatient->bedOccupation()->lockForUpdate()->exists()) {
                    throw ValidationException::withMessages([
                        'patient_id' => 'O paciente informado ja esta alocado em outro leito.',
                    ]);
                }

                return BedOccupation::query()->create([
                    'bed_id' => $lockedBed->id,
                    'patient_id' => $lockedPatient->id,
                    'occupied_at' => now(),
                ])->load(['bed.occupation.patient', 'patient']);
            }, attempts: 3);
        } catch (QueryException $exception) {
            $this->throwBusinessErrorForUniqueConstraint($exception);

            throw $exception;
        }
    }

    private function resolvePatient(array $data): Patient
    {
        $query = Patient::query()->lockForUpdate();

        if (isset($data['patient_id'])) {
            return $query->whereKey($data['patient_id'])->firstOrFail();
        }

        return $query->where('cpf', $data['cpf'])->firstOrFail();
    }

    private function throwBusinessErrorForUniqueConstraint(QueryException $exception): void
    {
        if ($exception->getCode() !== '23000') {
            return;
        }

        throw ValidationException::withMessages([
            'occupation' => 'Nao foi possivel realizar a alocacao. O leito ou paciente ja possui ocupacao ativa.',
        ]);
    }
}
