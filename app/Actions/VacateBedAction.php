<?php

namespace App\Actions;

use App\Models\Bed;
use Illuminate\Support\Facades\DB;

class VacateBedAction
{
    public function execute(Bed $bed): void
    {
        DB::transaction(function () use ($bed): void {
            $lockedBed = Bed::query()->whereKey($bed->id)->lockForUpdate()->firstOrFail();

            $lockedBed->occupation()->lockForUpdate()->delete();
        }, attempts: 3);
    }
}
