<?php

namespace Modules\Script\Providers;

use Catch\CatchAdmin;
use Catch\Providers\CatchModuleServiceProvider;

class ScriptServiceProvider extends CatchModuleServiceProvider
{
    /**
     * route path
     *
     * @return string
     */
    public function moduleName(): string
    {
        // TODO: Implement path() method.
        return 'script';
    }
}
