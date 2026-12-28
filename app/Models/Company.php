<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\CompanyFactory;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Collection;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Wallo\FilamentCompanies\Events\CompanyCreated;
use Wallo\FilamentCompanies\Events\CompanyDeleted;
use Wallo\FilamentCompanies\Events\CompanyUpdated;

class Company extends Model implements HasAvatar, HasMedia
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    use InteractsWithMedia;

    protected $table = 'companies';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'personal_company',
        'data',
    ];

    /**
     * The event map for the model.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => CompanyCreated::class,
        'updated' => CompanyUpdated::class,
        'deleted' => CompanyDeleted::class,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'personal_company' => 'boolean',
            'data' => 'array',
        ];
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->owner?->profile_photo_url;
    }

    public function getIncrementing(): bool
    {
        return true;
    }

    /**
     * Get the owner of the company.
     *
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get all the company's users including its owner.
     *
     * @return Collection<int, User>
     */
    public function allUsers(): Collection
    {
        $owner = $this->owner;

        return $this->users->merge($owner instanceof User ? [$owner] : []);
    }

    /**
     * Get all the users that belong to the company.
     *
     * @return BelongsToMany<User, $this, Pivot, 'employeeship'>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, Employeeship::class)
            ->withPivot('role')
            ->withTimestamps()
            ->as('employeeship');
    }

    /**
     * Determine if the given user belongs to the company.
     *
     * @api
     */
    public function hasUser(User $user): bool
    {
        return $this->users->contains($user) || $user->ownsCompany($this);
    }

    /**
     * Determine if the given email address belongs to a user on the company.
     */
    public function hasUserWithEmail(string $email): bool
    {
        return $this->allUsers()->contains(static fn (User $user): bool => $user->email === $email);
    }

    /**
     * Determine if the given user has the given permission on the company.
     *
     * @api
     */
    public function userHasPermission(User $user, string $permission): bool
    {
        return $user->hasCompanyPermission($this, $permission);
    }

    /**
     * Get all the pending user invitations for the company.
     *
     * @return HasMany<CompanyInvitation, $this>
     */
    public function companyInvitations(): HasMany
    {
        return $this->hasMany(CompanyInvitation::class);
    }

    /**
     * Remove the given user from the company.
     */
    public function removeUser(User $user): void
    {
        if ($user->current_company_id === $this->id) {
            $user->forceFill([
                'current_company_id' => null,
            ])->save();
        }

        $this->users()->detach($user);
    }

    /**
     * Purge all the company's resources.
     */
    public function purge(): void
    {
        $this->owner()->getQuery()->where('current_company_id', $this->id)
            ->update(['current_company_id' => null]);

        $this->users()->getQuery()->where('current_company_id', $this->id)
            ->update(['current_company_id' => null]);

        $this->users()->detach();

        $this->delete();
    }
}
