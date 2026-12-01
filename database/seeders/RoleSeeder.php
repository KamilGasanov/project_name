<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $reader = Role::firstOrCreate(['code' => Role::READER], ['name' => 'Читатель']);
        $moderator = Role::firstOrCreate(['code' => Role::MODERATOR], ['name' => 'Модератор']);

        // Reserve the demo account before backfilling existing readers; never elevate a registered reader by email.
        $email = config('auth.lab_moderator_email');
        if (User::where('email', $email)->doesntExist()) {
            $password = config('auth.lab_moderator_password') ?: Str::random(40);
            $moderator->users()->create(['email' => $email, 'name' => 'Модератор', 'password' => $password]);
        }

        User::whereNull('role_id')->update(['role_id' => $reader->id]);

        $readerPassword = config('auth.lab_reader_password');
        $readerEmail = 'gasanovkamil516@gmail.com';
        if (filled($readerPassword) && User::where('email', $readerEmail)->doesntExist()) {
            $reader->users()->create([
                'email' => $readerEmail,
                'name' => 'Камиль',
                'password' => $readerPassword,
            ]);
        }
    }
}
