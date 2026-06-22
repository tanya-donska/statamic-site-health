<?php

namespace Alexhalchenko\SiteHealth;

use Spatie\Health\Checks\Checks\CacheCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;
use Spatie\Health\Facades\Health;
use Statamic\Facades\CP\Nav;
use Statamic\Facades\Utility;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $viewNamespace = 'site-health';

    public function bootAddon(): void
    {
        Health::checks([
            UsedDiskSpaceCheck::new()->warnWhenUsedSpaceIsAbovePercentage(70)->failWhenUsedSpaceIsAbovePercentage(90),
            CacheCheck::new(),
            DebugModeCheck::new(),
            EnvironmentCheck::new(),
            OptimizedAppCheck::new(),
        ]);

        Utility::register('site-health')
            ->title('Site Health')
            ->navTitle('Site Health')
            ->icon('pulse-heartbeat-monitor-health')
            ->description('System health checks — cache, disk space, debug mode, environment.')
            ->view('site-health::cp.health', fn () => HealthReport::data());

        // Prominent top-level link (Inertia navigation to the utility = smooth, no reload).
        Nav::extend(function ($nav) {
            $nav->tools('Site Health')
                ->url(url('/cp/utilities/site-health'))
                ->icon('pulse-heartbeat-monitor-health');
        });
    }
}
