<?php
namespace App\Providers;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as
ServiceProvider;
use Illuminate\Support\Facades\Event;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Keycloak\Provider as KeycloakProvider;
class EventServiceProvider extends ServiceProvider
{
protected $listen = [];
public function boot(): void
{
parent::boot();
// daftar driver 'keycloak' agar dikenal Socialite
Event::listen(function (SocialiteWasCalled $event) {
$event->extendSocialite('keycloak',
KeycloakProvider::class);
});
}
}