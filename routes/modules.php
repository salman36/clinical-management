<?php
use Symfony\Component\Finder\Finder;

$files = Finder::create()
    ->in(app_path('Modules'))
    ->name('routes.php');

foreach($files as $file)
    require $file->getRealPath();