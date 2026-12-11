<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * Shared handling of the login account behind a teacher / guardian / student profile.
 */
trait ManagesUserAccount
{
    protected function accountRules(User $user = null)
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->ignore(optional($user)->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    protected function createAccount(array $data, $role)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $role,
        ]);
    }

    /**
     * A blank password keeps the current one.
     */
    protected function updateAccount(User $user, array $data)
    {
        $account = ['name' => $data['name'], 'email' => $data['email']];
        if (!empty($data['password'])) {
            $account['password'] = $data['password'];
        }

        $user->update($account);
    }
}
