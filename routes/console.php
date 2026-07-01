<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-uas', function () {
    $this->info('Project UAS Rekayasa Web - CRUD Data Campaign Iklan');
})->purpose('Menampilkan informasi project UAS');
