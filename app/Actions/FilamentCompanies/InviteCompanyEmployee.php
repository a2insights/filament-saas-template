<?php

declare(strict_types=1);

namespace App\Actions\FilamentCompanies;

use App\Models\Company;
use App\Models\User;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Validation\Validator as ValidationValidator;
use Wallo\FilamentCompanies\Contracts\InvitesCompanyEmployees;
use Wallo\FilamentCompanies\Events\InvitingCompanyEmployee;
use Wallo\FilamentCompanies\FilamentCompanies;
use Wallo\FilamentCompanies\Mail\CompanyInvitation;
use Wallo\FilamentCompanies\Rules\Role;

class InviteCompanyEmployee implements InvitesCompanyEmployees
{
    /**
     * Invite a new company employee to the given company.
     *
     * @throws AuthorizationException
     */
    public function invite(User $user, Company $company, string $email, ?string $role = null): void
    {
        Gate::forUser($user)->authorize('addCompanyEmployee', $company);

        $this->validate($company, $email, $role);

        InvitingCompanyEmployee::dispatch($company, $email, $role);

        $invitation = $company->companyInvitations()->create([
            'email' => $email,
            'role' => $role,
        ]);

        Mail::to($email)->send(new CompanyInvitation($invitation));
    }

    /**
     * Validate the invite employee operation.
     */
    protected function validate(Company $company, string $email, ?string $role): void
    {
        Validator::make([
            'email' => $email,
            'role' => $role,
        ], $this->rules($company), [
            'email.unique' => __('filament-companies::default.errors.employee_already_invited'),
        ])->after(
            $this->ensureUserIsNotAlreadyOnCompany($company, $email)
        )->validateWithBag('addCompanyEmployee');
    }

    /**
     * Get the validation rules for inviting a company employee.
     *
     * @return array<string, list<Role|Unique|string>>
     */
    protected function rules(Company $company): array
    {
        $rules = [
            'email' => [
                'required',
                'email',
                Rule::unique('company_invitations')->where(static function (Builder $query) use ($company): void {
                    $query->where('company_id', $company->id);
                }),
            ],
        ];

        if (FilamentCompanies::hasRoles()) {
            $rules['role'] = ['required', 'string', new Role];
        }

        return $rules;
    }

    /**
     * Ensure that the employee is not already on the company.
     *
     * @return Closure(ValidationValidator): void
     */
    protected function ensureUserIsNotAlreadyOnCompany(Company $company, string $email): Closure
    {
        return static function (ValidationValidator $validator) use ($company, $email): void {
            $message = __('filament-companies::default.errors.employee_already_belongs_to_company');

            $validator->errors()->addIf(
                $company->hasUserWithEmail($email),
                'email',
                is_string($message) ? $message : 'Employee already belongs to company.'
            );
        };
    }
}
