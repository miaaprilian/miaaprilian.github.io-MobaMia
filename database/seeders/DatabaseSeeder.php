<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('heroes')->insert([
          [  
            'nama_hero' => 'Miya',
            'role' => 'Marksman',
            'tipe_damage' => 'Physical',
            'kesulitan' => 'Mudah',
            'skill_utama' => 'Rain of Arrows'
          ],
          [
            'nama_hero' => 'Alucard',
            'role' => 'Fighter',
            'tipe_damage' => 'Physical',
            'kesulitan' => 'Sedang',
            'skill_utama' => 'Fission Wave' 
          ],
          [
            'nama_hero' => 'Kagura',
            'role' => 'Mage',
            'tipe_damage' => 'Magical',
            'kesulitan' => 'Sulit',
            'skill_utama' => 'Yin Yang Overturn' 
          ],
          [
            'nama_hero' => 'Franco',
            'role' => 'Tank',
            'tipe_damage' => 'Physical',
            'kesulitan' => 'Mudah',
            'skill_utama' => 'Iron Hook' 
          ],
          [
            'nama_hero' => 'Gusion',
            'role' => 'Assassin',
            'tipe_damage' => 'Magical',
            'kesulitan' => 'Sulit',
            'skill_utama' => 'Sword Spike' 
          ],
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
