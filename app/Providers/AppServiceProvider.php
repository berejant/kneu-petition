<?php

namespace Kneu\Petition\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Kneu\Petition\Petition;
use Kneu\Petition\PetitionComment;
use Kneu\Petition\Policies\PetitionCommentPolicy;
use Kneu\Petition\Policies\PetitionPolicy;
use SocialiteProviders\Kneu\KneuExtendSocialite;
use SocialiteProviders\Manager\SocialiteWasCalled;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Gate::policy(Petition::class, PetitionPolicy::class);
        Gate::policy(PetitionComment::class, PetitionCommentPolicy::class);

        // Власні шаблони з розміткою Bootstrap 5: resources/views/vendor/pagination
        Paginator::defaultView('pagination::default');
        Paginator::defaultSimpleView('pagination::simple-default');

        Event::listen(SocialiteWasCalled::class, [KneuExtendSocialite::class, 'handle']);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        setlocale(LC_ALL, config('app.locale'), 'uk_UA', 'uk_UA.utf8');
        \Carbon\Carbon::setLocale(config('app.locale'));
    }
}
