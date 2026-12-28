<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Laravel\Socialite\Contracts\User;
use Laravel\Socialite\Two\User as OAuth2User;
use Wallo\FilamentCompanies\ConnectedAccount;
use Wallo\FilamentCompanies\Contracts\UpdatesConnectedAccounts;

class UpdateConnectedAccount implements UpdatesConnectedAccounts
{
    /**
     * Update a given connected account.
     *
     * @throws AuthorizationException
     */
    public function update(mixed $user, ConnectedAccount $connectedAccount, string $provider, User $providerUser): ConnectedAccount
    {
        Gate::forUser($user)->authorize('update', $connectedAccount);

        $token = $providerUser instanceof OAuth2User ? $providerUser->token : null;
        $refreshToken = $providerUser instanceof OAuth2User ? $providerUser->refreshToken : null;
        $expiresIn = $providerUser instanceof OAuth2User ? $providerUser->expiresIn : null;
        $tokenSecret = property_exists($providerUser, 'tokenSecret') && is_string($providerUser->tokenSecret)
            ? $providerUser->tokenSecret
            : null;

        $attributes = [
            'provider' => strtolower($provider),
            'provider_id' => $providerUser->getId(),
            'name' => $providerUser->getName(),
            'nickname' => $providerUser->getNickname(),
            'email' => $providerUser->getEmail(),
            'avatar_path' => $providerUser->getAvatar(),
            'token' => $token,
            'secret' => $tokenSecret,
            'refresh_token' => $refreshToken,
            'expires_at' => is_int($expiresIn) ? now()->addSeconds($expiresIn) : null,
        ];

        foreach ($attributes as $key => $value) {
            $connectedAccount->setAttribute($key, $value);
        }

        $connectedAccount->save();

        return $connectedAccount;
    }
}
