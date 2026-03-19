<?php

namespace Modules\Script;

use Catch\Support\Module\Installer as ModuleInstaller;
use Modules\Script\Providers\ScriptServiceProvider;

class Installer extends ModuleInstaller
{
    protected function info(): array
    {
        // TODO: Implement info() method.
        return [
            'title' => '剧本',
            'name' => 'script',
            'path' => 'Script',
            'keywords' => '',
            'description' => '剧本',
            'provider' => ScriptServiceProvider::class,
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
