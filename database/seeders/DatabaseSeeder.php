<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@mystiker.test'])
            ->forceFill(['name' => 'Admin', 'password' => 'admin12345', 'is_admin' => true])->save();
    }
}
