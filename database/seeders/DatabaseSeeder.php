<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cria o usuário de teste para o desafio
        User::create([
            'name' => 'Candidato Estágio',
            'email' => 'estagio@teste.com',
            'password' => Hash::make('senha123'),
        ]);
    }
}