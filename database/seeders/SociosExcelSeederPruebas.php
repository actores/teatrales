<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SociosExcelSeederPruebas extends Seeder
{
    public function run(): void
    {
        $correoBase = 'ericknicolashernandezdiaz@gmail.com';

        $socios = [
            ['name' => 'Socio Prueba Uno',     'identificacion' => '1000000001', 'genero' => 'Hombre', 'tipo_socio' => 'Adherido',      'fecha_nacimiento' => '1990-01-15', 'direccion' => 'Calle 1 # 1-01', 'telefono' => '3000000001', 'estado' => 'Activo'],
            ['name' => 'Socia Prueba Dos',     'identificacion' => '1000000002', 'genero' => 'Mujer',  'tipo_socio' => 'Adherido',      'fecha_nacimiento' => '1985-05-20', 'direccion' => 'Calle 2 # 2-02', 'telefono' => '3000000002', 'estado' => 'Activo'],
            ['name' => 'Socio Prueba Tres',    'identificacion' => '1000000003', 'genero' => 'Hombre', 'tipo_socio' => 'Activo',        'fecha_nacimiento' => '1978-09-10', 'direccion' => 'Calle 3 # 3-03', 'telefono' => '3000000003', 'estado' => 'Activo'],
            ['name' => 'Socia Prueba Cuatro',  'identificacion' => '1000000004', 'genero' => 'Mujer',  'tipo_socio' => 'Activo',        'fecha_nacimiento' => '1992-12-01', 'direccion' => 'Calle 4 # 4-04', 'telefono' => '3000000004', 'estado' => 'Activo'],
            ['name' => 'Erick Admin Prueba',   'identificacion' => '1023019881', 'genero' => 'Hombre', 'tipo_socio' => 'Administrador', 'fecha_nacimiento' => '1997-03-16', 'direccion' => 'Dirección admin', 'telefono' => '3229356936', 'estado' => 'Activo'],
        ];

        foreach ($socios as $index => $s) {
            // Generamos correo único usando alias de Gmail: usuario+1@gmail.com
            $email = $this->generarEmailUnico($correoBase, $index + 1);

            $idLimpia = isset($s['identificacion']) ? preg_replace('/[^0-9]/', '', $s['identificacion']) : null;
            if (empty($idLimpia)) {
                $idLimpia = null;
            }

            try {
                DB::table('users')->updateOrInsert(
                    ['email' => trim($email)],
                    [
                        'name'             => $s['name'] ?? 'Sin Nombre',
                        'identificacion'   => $idLimpia,
                        'genero'           => $s['genero'] ?? null,
                        'tipo_socio'       => $s['tipo_socio'] ?? 'Adherido',
                        'fecha_nacimiento' => $this->validarFecha($s['fecha_nacimiento'] ?? null),
                        'direccion'        => $s['direccion'] ?? null,
                        'telefono'         => $s['telefono'] ?? null,
                        'estado'           => $s['estado'] ?? 'Activo',
                        'password'         => $idLimpia ? Hash::make($idLimpia . '*2026') : Hash::make('Socio*2026'),
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ]
                );
            } catch (\Exception $e) {
                $this->command->error("Error con el correo " . $email . ": " . $e->getMessage());
                Log::error("Error importando socio: " . $email, ['error' => $e->getMessage()]);
            }
        }

        $this->command->info('Proceso de importación de socios de prueba finalizado.');
    }

    /**
     * Convierte ericknicolashernandezdiaz@gmail.com en ericknicolashernandezdiaz+N@gmail.com
     */
    private function generarEmailUnico(string $base, int $n): string
    {
        [$usuario, $dominio] = explode('@', $base);
        return $usuario . '+' . $n . '@' . $dominio;
    }

    private function validarFecha($fecha)
    {
        if (!$fecha || $fecha == '0000-00-00') return null;
        try {
            return \Carbon\Carbon::parse($fecha)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}