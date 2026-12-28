<?php

declare(strict_types=1);

arch('no debugging functions left in app')
    ->expect(['dd', 'dump', 'ray', 'var_dump', 'print_r', 'die'])
    ->not->toBeUsedIn('App');

arch('no env calls outside config')
    ->expect('env')
    ->not->toBeUsedIn('App');

arch('php preset')
    ->preset()
    ->php();

arch('no insecure randomness or dangerous eval functions')
    ->expect(['mt_rand', 'srand', 'mt_srand', 'eval', 'extract'])
    ->not->toBeUsedIn('App');

arch('application contracts are interfaces')
    ->expect('App\Contracts')
    ->toBeInterfaces();

arch('application enums are enums')
    ->expect('App\Enums')
    ->toBeEnums();

arch('jobs implement should queue')
    ->expect('App\Jobs')
    ->toImplement('Illuminate\Contracts\Queue\ShouldQueue');
