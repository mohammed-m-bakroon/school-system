<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Intentionally empty: the app ships with no demo accounts or sample data.
 *
 * Seeded accounts with a shared, published password are an easy way into a
 * live school (whoever signs in first also gets to enroll their own two-factor
 * app). Create the first super admin with `php artisan school:create-admin`,
 * then add teachers, courses and students from the admin panel. Tests build
 * their own data with the model factories.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //
    }
}
