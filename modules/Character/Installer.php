<?php

namespace Modules\Character;

use Catch\Support\Module\Installer as ModuleInstaller;
use Modules\Character\Providers\CharacterServiceProvider;

class Installer extends ModuleInstaller
{
    protected function info(): array
    {
        // TODO: Implement info() method.
        return [
            'title' => '角色',
            'name' => 'character',
            'path' => 'Character',
            'keywords' => '',
            'description' => '人物形象',
            'provider' => CharacterServiceProvider::class,
        ];
    }

    protected function requirePackages(): void
    {
        // TODO: Implement requirePackages() method.
    }

    protected function removePackages(): void
    {
        // TODO: Implement removePackages() method.
    }
}
