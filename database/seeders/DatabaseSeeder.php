<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Le compte de démonstration permet d'ouvrir l'application en local.
     * Il n'est jamais créé en production : voir docs/HYPOTHESES.md.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'patron@daama.bj'],
            ['name' => 'Patron du dépôt', 'password' => 'daama2026'],
        );
    }
}
