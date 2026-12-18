<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('techjovem:info', function () {
    $this->info('TechJovem MVC / Laravel');
})->purpose('Exibe informações do projeto TechJovem');
