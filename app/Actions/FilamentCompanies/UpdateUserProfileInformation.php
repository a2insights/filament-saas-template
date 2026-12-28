<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Wallo\FilamentCompanies\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->validateWithBag('updateProfileInformation');

        if (isset($input['photo']) && $input['photo'] instanceof UploadedFile) {
            $user->updateProfilePhoto($input['photo']);
        }

        $name = isset($input['name']) && is_string($input['name']) ? $input['name'] : $user->name;
        $email = isset($input['email']) && is_string($input['email']) ? $input['email'] : $user->email;

        if ($email !== $user->email && $this->userMustVerifyEmail()) {
            $this->updateVerifiedUser($user, $name, $email);
        } else {
            $user->forceFill([
                'name' => $name,
                'email' => $email,
            ])->save();
        }
    }

    /**
     * Determine if the user must verify their email address.
     */
    protected function userMustVerifyEmail(): bool
    {
        $interfaces = class_implements(User::class);

        return is_array($interfaces) && in_array(MustVerifyEmail::class, $interfaces, true);
    }

    /**
     * Update the given verified user's profile information.
     */
    protected function updateVerifiedUser(User $user, string $name, string $email): void
    {
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
