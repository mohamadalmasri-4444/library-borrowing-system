<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class OwnerUserSeeder extends Seeder
{
    public function run(): void
    {
        $cfg = config('library.owner');

        if (empty($cfg['phone']) || empty($cfg['password'])) {
            throw new RuntimeException('Set OWNER_PHONE and OWNER_PASSWORD in .env before seeding.');
        }

        // Safe to run more than once (keyed by phone).
        $owner = User::firstOrNew(['phone' => $cfg['phone']]);
        $owner->name = $cfg['name'];
        $owner->password = $cfg['password'];          // hashed by the model cast
        $owner->role = UserRole::Owner;
        $owner->preferred_language ??= Language::Ar;
        $owner->save();
    }
}
