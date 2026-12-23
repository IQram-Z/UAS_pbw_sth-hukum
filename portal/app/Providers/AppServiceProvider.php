<?php

namespace App\Providers;

use App\Models\ConsultationRequest;
use App\Models\LegalCategory;
use App\Models\LegalReference;
use App\Models\LegalService;
use App\Models\User;
use App\Policies\ConsultationRequestPolicy;
use App\Policies\LegalCategoryPolicy;
use App\Policies\LegalReferencePolicy;
use App\Policies\LegalServicePolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(LegalService::class, LegalServicePolicy::class);
        Gate::policy(LegalCategory::class, LegalCategoryPolicy::class);
        Gate::policy(LegalReference::class, LegalReferencePolicy::class);
        Gate::policy(ConsultationRequest::class, ConsultationRequestPolicy::class);
    }
}
