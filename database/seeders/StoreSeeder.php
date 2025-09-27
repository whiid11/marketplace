<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\User;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'seller')->get();

        foreach ($users as $user) {
            Store::factory()->create([
                'name' => $user->name . ' Store',
                'user_id' => $user->id,
            ]);
        }
    }
}
