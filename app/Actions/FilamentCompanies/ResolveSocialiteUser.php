<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use Laravel\Socialite\AbstractUser;
use Laravel\Socialite\Contracts\User;
use Laravel\Socialite\Facades\Socialite;
use Wallo\FilamentCompanies\Contracts\ResolvesSocialiteUsers;
use Wallo\FilamentCompanies\Enums\Feature;

class ResolveSocialiteUser implements ResolvesSocialiteUsers
{
    /**
     * Resolve the user for a given provider.
     */
    public function resolve(string $provider): User
    {
        $user = Socialite::driver($provider)->user();

        if (Feature::GenerateMissingEmails->isEnabled() && $user instanceof AbstractUser) {
            $domain = config('app.domain');
            $domainSuffix = is_string($domain) ? $domain : '';
            $id = $user->getId();

            $user->email = $user->getEmail() ?? "{$id}@{$provider}{$domainSuffix}";
        }

        return $user;
    }
}
