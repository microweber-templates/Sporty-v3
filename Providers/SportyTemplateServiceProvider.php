<?php

namespace Templates\Sporty\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class SportyTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Sporty';

    protected string $moduleNameLower = 'sporty';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
