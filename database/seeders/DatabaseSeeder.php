<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\StaffSeeder;
use Database\Seeders\DepartamentoSeeder;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {      
        $this->call(DepartamentoSeeder::class);
        $this->call(StaffSeeder::class);
        $this->call(EstadosGeneralesSeeder::class);


        $staff = Staff::first(); 

        User::create([
            'email' => 'admin',
            'password' => Hash::make('123123123'),
            'role' => 'admin',
            'status' => true,
            'idStaff' => $staff->id,
        ]);
    }
}
