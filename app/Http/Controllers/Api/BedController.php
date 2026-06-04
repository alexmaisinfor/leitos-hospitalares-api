<?php

namespace App\Http\Controllers\Api;

use App\Actions\ListBedsWithStatusAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\BedResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BedController extends Controller
{
    public function index(ListBedsWithStatusAction $action): AnonymousResourceCollection
    {
        return BedResource::collection($action->execute());
    }
}
