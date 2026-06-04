<?php

namespace App\Actions;

use App\Models\Bed;
use Illuminate\Database\Eloquent\Collection;

class ListBedsWithStatusAction
{
    public function execute(): Collection
    {
        return Bed::query()
            ->with('occupation.patient')
            ->orderBy('identifier')
            ->get();
    }
}
