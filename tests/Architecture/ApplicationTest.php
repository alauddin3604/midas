<?php

declare(strict_types=1);

$modules = collect(glob(__DIR__.'/../../modules/*', GLOB_ONLYDIR))
    ->map(fn (string $path): string => basename($path))
    ->all();

describe('modules', function () use ($modules): void {
    foreach ($modules as $module) {
        arch("{$module}: domain is independent")
            ->expect("Modules\\{$module}\\Domain")
            ->not->toUse([
                "Modules\\{$module}\\Application",
                "Modules\\{$module}\\Infrastructure",
                "Modules\\{$module}\\Interface",
            ]);

        arch("{$module}: application does not depend on infrastructure")
            ->expect("Modules\\{$module}\\Application")
            ->not->toUse("Modules\\{$module}\\Infrastructure");

        arch("{$module}: notifications are Laravel notifications")
            ->expect("Modules\\{$module}\\Infrastructure\\Notifications")
            ->toExtend(Illuminate\Notifications\Notification::class)
            ->ignoring("Modules\\{$module}\\Infrastructure\\Notifications\\Contracts");
    }
});
