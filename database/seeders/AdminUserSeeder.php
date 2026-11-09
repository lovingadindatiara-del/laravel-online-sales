<?php 
 
namespace Database\Seeders; 
 
use App\Models\User; 
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\Hash; 
 
class AdminUserSeeder extends Seeder 
{ 
    public function run(): void 
    { 
        User::updateOrCreate( 
            ['email' => 'lovingadn@gmail.com'], 
            [ 
                'name' => 'Loving Tiara Adinda', 
                'password' => Hash::make('Admin12345!'), 
                'role' => 'admin', 
            ] 
        ); 
    } 
} 
