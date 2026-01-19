<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Modules\SICA\Entities\Person;
use Modules\SICA\Entities\Role;
use Modules\SICA\Entities\EPS;
use Modules\SICA\Entities\PensionEntity;
use Modules\SICA\Entities\PopulationGroup;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateUsersWithRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:create-with-roles 
                            {--email= : Email del usuario}
                            {--name= : Nombre completo del usuario}
                            {--document= : Número de documento}
                            {--role= : Rol a asignar (superadmin, sigac.academic_coordinator, sica.coordinator)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea usuarios con roles específicos (Superadministrador SICEFA, Coordinador Académico SIGAC, sica.coordinator)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== Creación de Usuarios con Roles Específicos ===');
        $this->newLine();

        // Definir los usuarios a crear con sus roles
        $usersToCreate = [
            [
                'name' => 'Shadow',
                'email' => 'shadow@gmail.com',
                'document' => '1000000001',
                'roles' => ['superadmin']
            ],
            [
                'name' => 'Rumi',
                'email' => 'Rumi@gmail.com',
                'document' => '1000000002',
                'roles' => ['sigac.academic_coordinator']
            ],
            [
                'name' => 'Teo',
                'email' => 'Teo@gmail.com',
                'document' => '1000000003',
                'roles' => ['sica.coordinator']
            ]
        ];

        $createdUsers = [];

        foreach ($usersToCreate as $userData) {
            $this->info("Procesando: {$userData['name']}...");
            
            try {
                DB::beginTransaction();

                // Verificar si el usuario ya existe
                $existingUser = User::where('email', $userData['email'])->first();
                
                if ($existingUser) {
                    $this->warn("  ⚠ El usuario con email {$userData['email']} ya existe. Se actualizarán los roles.");
                    $user = $existingUser;
                } else {
                    // Crear o buscar la persona
                    $person = $this->createOrFindPerson($userData);
                    
                    // Generar contraseña segura
                    $plainPassword = $this->generateSecurePassword();
                    
                    // Crear el usuario
                    $user = User::create([
                        'nickname' => $this->extractNickname($userData['name']),
                        'person_id' => $person->id,
                        'email' => $userData['email'],
                        'password' => Hash::make($plainPassword),
                    ]);

                    $this->info("  ✓ Usuario creado exitosamente");
                }

                // Asignar roles
                $roleIds = [];
                foreach ($userData['roles'] as $roleSlug) {
                    $role = Role::where('slug', $roleSlug)->first();
                    if ($role) {
                        $roleIds[] = $role->id;
                        $this->info("  ✓ Rol asignado: {$role->name} ({$roleSlug})");
                    } else {
                        $this->error("  ✗ Rol no encontrado: {$roleSlug}");
                    }
                }

                if (!empty($roleIds)) {
                    $user->roles()->syncWithoutDetaching($roleIds);
                }

                DB::commit();

                // Guardar información del usuario creado
                if (!isset($plainPassword)) {
                    // Si el usuario ya existía, no tenemos la contraseña original
                    $plainPassword = '*** Usuario ya existía - Contraseña no disponible ***';
                }

                $createdUsers[] = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $plainPassword,
                    'roles' => $userData['roles']
                ];

                $this->info("  ✓ Proceso completado para {$userData['name']}");
                $this->newLine();

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("  ✗ Error al crear usuario: " . $e->getMessage());
                $this->newLine();
            }
        }

        // Mostrar resumen de credenciales
        $this->displayCredentials($createdUsers);

        return 0;
    }

    /**
     * Crea o busca una persona en la base de datos
     */
    private function createOrFindPerson($userData)
    {
        // Buscar persona por documento
        $person = Person::where('document_number', $userData['document'])->first();

        if (!$person) {
            // Obtener o crear los registros requeridos
            $population_group = PopulationGroup::firstOrCreate(['name' => 'NINGUNA']);
            $eps = EPS::firstOrCreate(['name' => 'NO REGISTRA']);
            $pension_entity = PensionEntity::firstOrCreate(['name' => 'NO REGISTRA']);

            // Dividir el nombre completo
            $nameParts = explode(' ', $userData['name'], 2);
            $firstName = strtoupper($nameParts[0]);
            $firstLastName = isset($nameParts[1]) ? strtoupper(explode(' ', $nameParts[1])[0]) : 'USUARIO';
            $secondLastName = isset($nameParts[1]) && count(explode(' ', $nameParts[1])) > 1 
                ? strtoupper(explode(' ', $nameParts[1])[1]) 
                : 'SISTEMA';

            // Crear nueva persona
            $person = Person::create([
                'document_type' => 'Cédula de ciudadanía',
                'document_number' => $userData['document'],
                'first_name' => $firstName,
                'first_last_name' => $firstLastName,
                'second_last_name' => $secondLastName,
                'personal_email' => $userData['email'],
                'misena_email' => $userData['email'],
                'eps_id' => $eps->id,
                'population_group_id' => $population_group->id,
                'pension_entity_id' => $pension_entity->id,
            ]);

            $this->info("  ✓ Persona creada: {$person->first_name} {$person->first_last_name}");
        } else {
            $this->info("  ✓ Persona encontrada: {$person->first_name} {$person->first_last_name}");
        }

        return $person;
    }

    /**
     * Genera una contraseña segura
     */
    private function generateSecurePassword($length = 12)
    {
        // Generar contraseña con mayúsculas, minúsculas, números y símbolos
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%&*';
        
        $password = '';
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $symbols[rand(0, strlen($symbols) - 1)];
        
        $all = $uppercase . $lowercase . $numbers . $symbols;
        for ($i = strlen($password); $i < $length; $i++) {
            $password .= $all[rand(0, strlen($all) - 1)];
        }
        
        return str_shuffle($password);
    }

    /**
     * Extrae un nickname del nombre completo
     */
    private function extractNickname($fullName)
    {
        $parts = explode(' ', $fullName);
        if (count($parts) >= 2) {
            return strtolower($parts[0] . '.' . $parts[1]);
        }
        // Si solo hay un nombre, usar el nombre completo en minúsculas
        return strtolower($fullName);
    }

    /**
     * Muestra las credenciales de los usuarios creados
     */
    private function displayCredentials($users)
    {
        $this->newLine();
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('                    CREDENCIALES DE ACCESO');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->newLine();

        foreach ($users as $user) {
            $this->line("👤 Usuario: {$user['name']}");
            $this->line("📧 Email: {$user['email']}");
            $this->line("🔑 Contraseña: {$user['password']}");
            $this->line("🎭 Roles: " . implode(', ', $user['roles']));
            $this->newLine();
            $this->line('───────────────────────────────────────────────────────────');
            $this->newLine();
        }

        $this->warn('⚠️  IMPORTANTE: Guarda estas credenciales de forma segura.');
        $this->warn('⚠️  Las contraseñas no se mostrarán nuevamente.');
        $this->newLine();
    }
}