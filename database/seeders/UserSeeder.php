<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@caisse.local'],
            [
                'name'     => 'Administrateur Caisse',
                'email'    => 'admin@caisse.local',
                'password' => Hash::make('password'),
            ]
        );

        // Génère un token nommé 'chatbot-token' pour les tests
        $user->tokens()->where('name', 'chatbot-token')->delete();
        $plainToken = $user->createToken('chatbot-token')->plainTextToken;

        $this->command->info('');
        $this->command->info('══════════════════════════════════════════════');
        $this->command->info('  Utilisateur de test créé :');
        $this->command->info('  Email    : admin@caisse.local');
        $this->command->info('  Password : password');
        $this->command->info('  Token    : ' . $plainToken);
        $this->command->info('══════════════════════════════════════════════');
        $this->command->info('');
    }
}
