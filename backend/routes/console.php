<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:seplag', function () {
    $this->info('SEPLAG/SUBORC API pronta.');
});
