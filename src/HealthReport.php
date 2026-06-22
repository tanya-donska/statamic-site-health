<?php

namespace Alexhalchenko\SiteHealth;

use Spatie\Health\Facades\Health;

class HealthReport
{
    protected static array $meta = [
        'Used Disk Space' => [
            'what' => 'How much of the server’s storage is in use.',
            'fix' => 'Delete old files/backups or upgrade your hosting storage before it fills up.',
        ],
        'Cache' => [
            'what' => 'Confirms the site can store and read cached data (used to keep pages fast).',
            'fix' => 'If this fails, your cache storage isn’t writable — contact your host or check permissions.',
        ],
        'Debug Mode' => [
            'what' => 'Detailed error pages should be switched OFF on the live site (they can expose private info).',
            'fix' => 'On the live server set APP_DEBUG=false in the .env file. (Fine to be on while building.)',
            'dev_expected' => true,
        ],
        'Environment' => [
            'what' => 'The site should run in “production” mode once live.',
            'fix' => 'On the live server set APP_ENV=production in the .env file.',
            'dev_expected' => true,
        ],
        'Optimized App' => [
            'what' => 'Configuration and routes should be pre-compiled on the live site for speed.',
            'fix' => 'Run “php artisan optimize” as part of your deploy. (Not needed while building locally.)',
            'dev_expected' => true,
        ],
    ];

    public static function data(): array
    {
        $results = collect(Health::registeredChecks())->map(function ($check) {
            $result = $check->run();
            $meta = static::$meta[$check->getLabel()] ?? [];

            return [
                'label' => $check->getLabel(),
                'status' => $result->status->value,
                'summary' => $result->getShortSummary(),
                'message' => $result->getNotificationMessage(),
                'what' => $meta['what'] ?? '',
                'fix' => $meta['fix'] ?? '',
                'dev_expected' => $meta['dev_expected'] ?? false,
            ];
        })->values();

        return [
            'results' => $results,
            'ranAt' => now()->toDayDateTimeString(),
            'isProduction' => app()->environment('production'),
            'counts' => [
                'ok' => $results->where('status', 'ok')->count(),
                'warning' => $results->whereIn('status', ['warning', 'skipped'])->count(),
                'failed' => $results->whereNotIn('status', ['ok', 'warning', 'skipped'])->count(),
            ],
        ];
    }
}
