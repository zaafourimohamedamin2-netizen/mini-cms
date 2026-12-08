<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('cms:info', function () { $this->info('Mini CMS - Laravel'); })->purpose('Afficher les informations du Mini CMS');
