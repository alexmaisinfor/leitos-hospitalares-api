<?php

namespace App\Http\Controllers\Api;

use App\Actions\OccupyBedAction;
use App\Actions\VacateBedAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\OccupyBedRequest;
use App\Http\Resources\BedOccupationResource;
use App\Models\Bed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class BedOccupationController extends Controller
{
    public function occupy(OccupyBedRequest $request, Bed $bed, OccupyBedAction $action): JsonResponse
    {
        $occupation = $action->execute($bed, $request->validated());

        return (new BedOccupationResource($occupation))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function vacate(Bed $bed, VacateBedAction $action): Response
    {
        $action->execute($bed);

        return response()->noContent();
    }
}
