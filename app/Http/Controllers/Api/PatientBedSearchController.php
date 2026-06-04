<?php

namespace App\Http\Controllers\Api;

use App\Actions\FindPatientCurrentBedByCpfAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\SearchPatientBedRequest;
use App\Http\Resources\BedResource;

class PatientBedSearchController extends Controller
{
    public function __invoke(SearchPatientBedRequest $request, FindPatientCurrentBedByCpfAction $action): BedResource
    {
        return new BedResource($action->execute($request->string('cpf')->toString()));
    }
}
