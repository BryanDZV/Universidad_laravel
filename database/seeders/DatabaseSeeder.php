<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Estudiante;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        //usuarios fijos
        User::create([
            'login' => 'admin_biblio',
            'name' => 'pepe',
            'password'  => Hash::make('admin123'),
            'role' => 'administrador'
        ]);
        User::create([
            'login' => 'biblio1',
            'name' => 'juan',
            'password'  => Hash::make('biblio123'),
            'role' => 'bibliotecario'
        ]);
        $alu1 = User::create([
            'login' => 'alu1',
            'name' => 'carlos',
            'password'  => Hash::make('alu123'),
            'role' => 'estudiante'
        ]);

        //vincular alu1 con su perfil
        $estudiante1 = Estudiante::create([
            'user_id' => $alu1->id,
            'matricula' => '2026XYZ123',
            'carrera' => 'Ingeniería Informática'
        ]);

        //genera 20 libros aleatorios
        Libro::factory(20)->create();

        //prestamos 2 vinculados al estudiante que teine id
        Prestamo::create([
            'estudiantes_id' => $estudiante1->id,
            'libro_id' => 1,
            'fecha_devolucion' => null,
            'fecha_prestamo' => now()->subDays(7)->toDateString(),

        ]);
        Prestamo::create([
            'estudiantes_id' => $estudiante1->id,
            'libro_id' => 2,
            'fecha_devolucion' => now()->subDays(2)->toDateString(),
            'fecha_prestamo' => now()->toDateString()

        ]);
    }
}
