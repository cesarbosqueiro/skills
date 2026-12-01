<?php

declare(strict_types=1);

arch('own code declares strict types', function (): void {
    expect('App')->toUseStrictTypes();
});

arch('actions keep the suffix and stay out of facades and requests', function (): void {
    expect('App\Actions')
        ->classes()
        ->toHaveSuffix('Action');
    expect('App\Actions')
        ->not->toUse(['Illuminate\Support\Facades', 'Illuminate\Http\Request']);
});

arch('domain does not depend on the framework', function (): void {
    expect('App\Domain')
        ->not->toUse(['Illuminate', 'App\Models', 'App\Http']);
});

arch('application code reads configuration, never the environment', function (): void {
    expect('App')
        ->not->toUse(['env', 'dd', 'dump', 'var_dump']);
});
