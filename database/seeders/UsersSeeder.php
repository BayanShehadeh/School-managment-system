<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * One demo account per role. Password for all: password
     */
    public function run()
    {
        foreach (array_keys(User::ROLES) as $role) {
            User::updateOrCreate(
                ['email' => "{$role}@school.test"],
                ['name' => User::ROLES[$role], 'password' => 'password', 'role' => $role]
            );
        }
    }
}
