<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\ConnectedAccount as AppConnectedAccount;
use Illuminate\Contracts\Auth\Authenticatable;
use Laravel\Socialite\Contracts\User as ProviderUser;
use Laravel\Socialite\Two\User as OAuth2User;
use Wallo\FilamentCompanies\ConnectedAccount;
use Wallo\FilamentCompanies\Contracts\CreatesConnectedAccounts;

class CreateConnectedAccount implements CreatesConnectedAccounts
{
    /**
     * Create a connected account for a given user.
     */
    public function create(Authenticatable $user, string $provider, ProviderUser $providerUser): ConnectedAccount
    {
        $token = $providerUser instanceof OAuth2User ? $providerUser->token : null;
        $refreshToken = $providerUser instanceof OAuth2User ? $providerUser->refreshToken : null;
        $expiresIn = $providerUser instanceof OAuth2User ? $providerUser->expiresIn : null;
        $tokenSecret = property_exists($providerUser, 'tokenSecret') && is_string($providerUser->tokenSecret)
            ? $providerUser->tokenSecret
            : null;

        return AppConnectedAccount::query()->forceCreate([
            'user_id' => $user->getAuthIdentifier(),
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
        ]);
    }
}
