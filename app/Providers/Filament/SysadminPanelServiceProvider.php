<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use A2Insights\FilamentSaas\Dashboard\DashboardPlugin;
use A2Insights\FilamentSaas\Features\FeaturesPlugin;
use A2Insights\FilamentSaas\Settings\Http\Middleware\Locale;
use A2Insights\FilamentSaas\Settings\SettingsPlugin;
use A2Insights\FilamentSaas\System\SystemPlugin;
use A2Insights\FilamentSaas\User\Filament\Components\Phone;
use A2Insights\FilamentSaas\User\Filament\Components\Username;
use A2Insights\FilamentSaas\User\Filament\UserResource;
use A2Insights\FilamentSaas\User\Http\Middleware\ApplyUserTheme;
use A2Insights\FilamentSaas\User\UserPlugin;
use A2Insights\FilamentSaas\User\UserPreferences;
use App\Filament\Pages\Dashboard;
use App\Models\User;
use Awcodes\QuickCreate\QuickCreatePlugin;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use DutchCodingCompany\FilamentDeveloperLogins\FilamentDeveloperLoginsPlugin;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Platform;
use Filament\Support\Enums\Width;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Kenepa\Banner\BannerPlugin;
use Marjose123\FilamentWebhookServer\WebhookPlugin;
use pxlrbt\FilamentEnvironmentIndicator\EnvironmentIndicatorPlugin;
use pxlrbt\FilamentSpotlight\SpotlightPlugin;
use SpyApp\ThemeAberdeen\ThemeAberdeenPlugin;
use SpyApp\ThemeEdinburgh\ThemeEdinburghPlugin;
use SpyApp\ThemeInverness\ThemeInvernessPlugin;
use VitisStudio\FilamentHoverSidebar\HoverSidebarPlugin;

class SysadminPanelServiceProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('sysadmin')
            ->homeUrl('/')
            ->path('sysadmin')
            ->authGuard('web')
            ->login()
            ->passwordReset()
            ->emailVerification()
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->unsavedChangesAlerts()
            ->maxContentWidth(Width::Full)
            ->databaseNotifications()
            ->databaseNotificationsPollingInterval('30s')
            ->plugins([
                FilamentDeveloperLoginsPlugin::make()
                    ->enabled(fn (): bool => app()->environment('local'))
                    ->switchable(true)
                    ->users(fn (): array => $this->developerLoginUsers()),
                BannerPlugin::make()->persistsBannersInDatabase(),
                QuickCreatePlugin::make()
                    ->includes([
                        UserResource::class,
                    ]),
                SpotlightPlugin::make(),
                FilamentShieldPlugin::make()->registerNavigation(false),
                BreezyCore::make()
                    ->myProfile(
                        shouldRegisterUserMenu: true,
                        shouldRegisterNavigation: false,
                        hasAvatars: true,
                        slug: 'my-profile'
                    )->enableTwoFactorAuthentication(
                        force: false,
                    )
                    ->myProfileComponents([Phone::class, Username::class])
                    ->avatarUploadComponent(fn (BaseFileUpload $fileUpload): BaseFileUpload => $fileUpload
                        ->visibility('private')
                        ->directory('avatars')
                        ->disk('avatars')),
                WebhookPlugin::make(),
                EnvironmentIndicatorPlugin::make(),
                HoverSidebarPlugin::make()
                    ->openDelay(90)
                    ->closeDelay(180),
                UserPlugin::make(),
                DashboardPlugin::make()
                    ->page(Dashboard::class)
                    ->accountWidget()
                    ->appInfoWidget()
                    ->userAccessHeatmapWidget()
                    ->widgetGrid(),
                FeaturesPlugin::make(),
                SettingsPlugin::make(),
                SystemPlugin::make(),
            ])
            ->when(
                fn (): bool => ! app()->runningInConsole() && $this->currentUserTheme() === 'aberdeen',
                fn (Panel $panel): Panel => $panel->plugin(ThemeAberdeenPlugin::make())
            )
            ->when(
                fn (): bool => ! app()->runningInConsole() && $this->currentUserTheme() === 'inverness',
                fn (Panel $panel): Panel => $panel->plugin(ThemeInvernessPlugin::make())
            )
            ->when(
                fn (): bool => ! app()->runningInConsole() && $this->currentUserTheme() === 'edinburgh',
                fn (Panel $panel): Panel => $panel->plugin(ThemeEdinburghPlugin::make())
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                Locale::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                ApplyUserTheme::class,
            ])
            ->viteTheme('resources/css/filament/sysadmin/theme.css')
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchFieldSuffix(fn (): ?string => match (Platform::detect()) {
                Platform::Windows, Platform::Linux => 'CTRL+K',
                Platform::Mac => '⌘K',
                default => null,
            });
    }

    /**
     * @return array<string, string>
     */
    private function developerLoginUsers(): array
    {
        if (! app()->environment('local')) {
            return [];
        }

        $query = User::query()->with('roles');
        $query->getQuery()->orderBy('id')->limit(10);

        return $query
            ->get()
            ->mapWithKeys(static function (User $user): array {
                $roles = $user->roles->pluck('name')->implode(', ');
                $label = $roles !== '' ? "{$user->name} ({$roles})" : $user->name;

                return [$label => $user->email];
            })
            ->all();
    }

    private function currentUserTheme(): ?string
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return null;
        }

        $preferences = $user->preferences;

        if (! $preferences instanceof UserPreferences) {
            return null;
        }

        return is_string($preferences->app_theme) ? $preferences->app_theme : null;
    }
}
