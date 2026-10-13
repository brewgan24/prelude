<?php

namespace App\Providers\Filament;

use App\Filament\AvatarProviders\InitialsAvatarProvider;
use App\Http\Middleware\SetLocale;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            // Navigasi antar halaman admin tanpa reload penuh (CSS/JS/font tidak dimuat ulang).
            // Prefetching memuat halaman tujuan saat kursor diarahkan ke link.
            ->spa(hasPrefetching: true)

            // KUSTOMISASI TEMA PRELUDE
            ->brandName('Prelude Admin')
            // Font disajikan dari server sendiri, bukan fonts.bunny.net.
            ->font(
                'Poppins',
                url: fn (): string => asset('fonts/poppins/index.css'),
                provider: LocalFontProvider::class,
                preload: fn (): array => [asset('fonts/poppins/poppins-latin-400-normal.woff2')],
            )
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            ->colors([
                'primary' => Color::hex('#8B4513'), // Brown (Tombol dan elemen utama)
                'warning' => Color::Amber,          // Amber (Elemen peringatan)
                'gray' => Color::Stone,          // Cream/Warm Gray (Background agar bernuansa hangat)
                // Warna standar bawaan agar tidak error saat memunculkan notifikasi
                'danger' => Color::Rose,
                'info' => Color::Blue,
                'success' => Color::Emerald,
            ])

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                SetLocale::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => view('filament.locale-switcher')->render(),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => view('filament.locale-switcher', ['centered' => true])->render(),
            );
    }
}
