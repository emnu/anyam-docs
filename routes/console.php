<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:heartbeat', function () {
    $this->info('Anyam Docs heartbeat OK at '.now()->toIso8601String());
})->purpose('Verify Anyam Docs timer execution');
