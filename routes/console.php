<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('bakesphere:about', function () {
    $this->info('BakeSphere ERP - Bakery/Pastry Management ERP for CIT210.');
});
