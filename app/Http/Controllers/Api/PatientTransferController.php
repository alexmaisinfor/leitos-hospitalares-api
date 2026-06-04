<?php

namespace App\Http\Controllers\Api;

use App\Actions\TransferPatientAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\TransferPatientRequest;
use App\Http\Resources\BedOccupationResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PatientTransferController extends Controller
{
    public function __invoke(TransferPatientRequest $request, Patient $patient, TransferPatientAction $action): JsonResponse
    {
        $occupation = $action->execute($patient, $request->integer('new_bed_id'));

        return (new BedOccupationResource($occupation))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }
}
