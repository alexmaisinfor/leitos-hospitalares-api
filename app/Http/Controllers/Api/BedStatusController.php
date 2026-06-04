<?php

namespace App\Http\Controllers\Api;

use App\Actions\GetBedStatusAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\BedResource;
use App\Models\Bed;

class BedStatusController extends Controller
{
    public function __invoke(Bed $bed, GetBedStatusAction $action): BedResource
    {
        return new BedResource($action->execute($bed));
    }
}
