<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Support\NumberSeries\DbNumberSeries;
use App\Support\NumberSeries\NumberSeries;
use Illuminate\Support\Facades\Gate;
use App\Modules\Accounting\Models\Account;
use App\Modules\Accounting\Policies\AccountPolicy;
use App\Modules\Accounting\Models\Voucher;
use App\Modules\Accounting\Policies\VoucherPolicy;
use App\Modules\Fees\Models\FeeBill;
use App\Modules\Fees\Models\FeePayment;
use App\Modules\Fees\Policies\FeeBillPolicy;
use App\Modules\Fees\Policies\FeePaymentPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(NumberSeries::class, DbNumberSeries::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Account::class, AccountPolicy::class);
        Gate::policy(Voucher::class, VoucherPolicy::class);
        Gate::policy(FeeBill::class, FeeBillPolicy::class);
        Gate::policy(FeePayment::class, FeePaymentPolicy::class);
    }
}
