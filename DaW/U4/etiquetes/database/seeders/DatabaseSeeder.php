<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Label;
use App\Models\User;

class DatabaseSeeder extends Seeder
{

    use WithoutModelEvents;
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
        ]);
        User::factory()->create([
            'name' => 'Usuari de prova',
            'email' => 'prova@example.com',
        ]);
        User::factory()->count(2)->create();

        Label::factory()
            ->count(15)
            ->recycle(User::all())
            ->create();
    }
}
