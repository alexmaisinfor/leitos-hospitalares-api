<?php

namespace App\Actions;

use App\Models\Bed;
use App\Models\Patient;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindPatientCurrentBedByCpfAction
{
    public function execute(string $cpf): Bed
    {
        $patient = Patient::query()
            ->where('cpf', $cpf)
            ->with('bedOccupation.bed.occupation.patient')
            ->first();

        $bed = $patient?->bedOccupation?->bed;

        if (! $bed) {
            throw new NotFoundHttpException('Paciente sem leito ativo.');
        }

        return $bed;
    }
}
