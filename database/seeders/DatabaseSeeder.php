<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['login' => 'Admin'],
            [
                'name' => 'Администратор',
                'email' => 'admin@example.test',
                'phone' => '89990000000',
                'password' => 'Admin@Biblio',
                'is_admin' => true,
            ]
        );
    }
}
