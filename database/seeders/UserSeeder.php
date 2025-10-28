<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Exceptions\RoleDoesNotExist;



class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Bruce',
            'email' => 'admin@team.com',
            'password' => bcrypt('p455w0rd'),
        ]);
        $admin->assignRole('admin');

        $admin = User::create([
            'name' => 'Leandro',
            'email' => 'admin1@team.com',
            'password' => bcrypt('p455w0rd'),
        ]);
        $admin->assignRole('admin');

        $admin = User::create([
            'name' => 'Jorge.',
            'email' => 'admin2@team.com',
            'password' => bcrypt('p455w0rd'),
        ]);
        $admin->assignRole('admin');

        $tecnicobase = User::create([
            'name' => 'Jason',
            'email' => 'tecnicobase@team.com',
            'password' => bcrypt('base'),
        ]);
        $tecnicobase->assignRole('tecnicobase');

        $tecnicocampo = User::create([
            'name' => 'Jerry',
            'email' => 'tecnicocampo@team.com',
            'password' => bcrypt('campo'),
        ]);
        $tecnicocampo->assignRole('tecnicocampo');

        $vendedor = User::create([
            'name' => 'Susan',
            'email' => 'vendedor@team.com',
            'password' => bcrypt('vendedor'),
        ]);
        $vendedor->assignRole('vendedor');

        $this->command->info('usuarios de prueba sembradas!');

    }
}
