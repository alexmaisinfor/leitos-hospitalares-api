<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('Hospital bed management API ready.');
})->purpose('Display an inspiring message');
