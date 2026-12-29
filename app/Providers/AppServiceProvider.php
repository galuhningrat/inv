<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\Borrowing;
use App\Models\Maintenance;
use App\Models\IntangibleAsset;
use App\Models\ProcurementOffer;
use App\Models\User;
use App\Policies\AssetPolicy;
use App\Policies\AssetRequestPolicy;
use App\Policies\BorrowingPolicy;
use App\Policies\MaintenancePolicy;
use App\Policies\IntangibleAssetPolicy;
use App\Policies\ProcurementOfferPolicy;
use App\Policies\UserPolicy;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Asset::class, AssetPolicy::class);
        Gate::policy(AssetRequest::class, AssetRequestPolicy::class);
        Gate::policy(Borrowing::class, BorrowingPolicy::class);
        Gate::policy(Maintenance::class, MaintenancePolicy::class);
        Gate::policy(IntangibleAsset::class, IntangibleAssetPolicy::class);
        Gate::policy(ProcurementOffer::class, ProcurementOfferPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Gate::define('access-module', function ($user, string $module): bool {
            $modules = config('permissions.roles.' . $user->level, []);

            return in_array($module, $modules, true);
        });

        Gate::define('view-report', function ($user, string $type) {
            return in_array($type, ['assets', 'intangible', 'borrowing', 'maintenance', 'financial'], true)
                && in_array($user->level, config('permissions.reports.' . $type, []), true);
        });

        Gate::define('view-activity-logs', fn ($user): bool =>
            in_array($user->level, config('permissions.gates.viewActivityLogs', []), true)
        );

        Gate::define('manage-users', fn ($user): bool =>
            in_array($user->level, config('permissions.gates.manageUsers', []), true)
        );

        Gate::define('manage-intangible-assets', fn ($user): bool =>
            in_array($user->level, config('permissions.gates.manageIntangibleAssets', []), true)
        );

        Gate::define('manage-qr-codes', function ($user, $asset = null): bool {
            if (in_array($user->level, config('permissions.gates.manageQrCodes', []), true)) {
                return true;
            }
            if ($asset !== null && in_array($user->level, ['Kalab', 'Aslab'], true)) {
                return $user->unit_id !== null && (int) $asset->unit_id === (int) $user->unit_id;
            }
            return false;
        });

        Gate::define('manage-asset-batches', fn ($user): bool =>
            in_array($user->level, config('permissions.gates.manageAssetBatches', []), true)
        );

        $bumpDashCache = static function (): void {
            $next = ((int) \Illuminate\Support\Facades\Cache::get('sinadas:dash:version', 1)) + 1;
            \Illuminate\Support\Facades\Cache::forever('sinadas:dash:version', $next);
        };

        foreach ([
            \App\Models\Asset::class,
            \App\Models\AssetBatch::class,
            \App\Models\Borrowing::class,
            \App\Models\Maintenance::class,
            \App\Models\AssetRequest::class,
            \App\Models\IntangibleAsset::class,
            \App\Models\User::class,
        ] as $watchedModel) {
            $watchedModel::saved($bumpDashCache);
            $watchedModel::deleted($bumpDashCache);
        }

        Gate::define('filter-report-units', fn ($user): bool =>
            in_array($user->level, config('permissions.gates.filterReportUnits', []), true)
        );

        Gate::define('view-maintenance-details', fn ($user): bool =>
            in_array($user->level, config('permissions.gates.viewMaintenanceDetails', []), true)
        );

        Gate::define('show-procurement-offer-management-link', fn ($user): bool =>
            in_array($user->level, config('permissions.abilities.procurementOffers.showManagementLink', []), true)
        );

        Gate::define('receive-across-units', fn ($user): bool =>
            in_array($user->level, config('permissions.abilities.assetRequests.receiveAcrossUnits', []), true)
        );

        //
        \URL::forceRootUrl(\Config::get('app.url'));
        // And this if you wanna handle https URL scheme
        // It's not usefull for http://www.example.com, it's just to make it more independant from the constant value
        if (\Str::contains(\Config::get('app.url'), 'https://')) {
            \URL::forceScheme('https');
            //use \URL:forceSchema('https') if you use laravel < 5.4
        }
    }
}
