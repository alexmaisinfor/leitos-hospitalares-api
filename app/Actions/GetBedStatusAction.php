<?php

namespace App\Actions;

use App\Models\Bed;

class GetBedStatusAction
{
    public function execute(Bed $bed): Bed
    {
        return $bed->load('occupation.patient');
    }
}
