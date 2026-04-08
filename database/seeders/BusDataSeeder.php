<?php

namespace Database\Seeders;

use App\Models\BusCompany;
use App\Models\BusRoute;
use App\Models\RouteStop;
use App\Models\User;
use Illuminate\Database\Seeder;

class BusDataSeeder extends Seeder
{
    public function run(): void
    {
        // Bus Companies
        $companies = [
            ['name' => 'Victory Liner', 'code' => 'VL', 'description' => 'Leading bus company in Luzon'],
            ['name' => 'DLTB Co.', 'code' => 'DLTB', 'description' => 'DL Transport Bus Company'],
            ['name' => 'JAC Liner', 'code' => 'JAC', 'description' => 'Reliable CALABARZON transport'],
            ['name' => 'Five Star Bus', 'code' => 'FS', 'description' => 'Quality bus service since 1972'],
        ];

        foreach ($companies as $c) {
            BusCompany::create($c);
        }

        // Routes with stops
        $routes = [
            [
                'name' => 'Cubao - Los Baños (via SLEX)',
                'origin' => 'Cubao',
                'destination' => 'Los Baños',
                'base_price' => 180.00,
                'companies' => ['DLTB', 'JAC'],
                'stops' => ['Cubao', 'Ortigas', 'Magallanes', 'Alabang', 'Santa Rosa', 'Calamba', 'Los Baños'],
            ],
            [
                'name' => 'EDSA Route (Monumento - Baclaran)',
                'origin' => 'Monumento',
                'destination' => 'Baclaran',
                'base_price' => 65.00,
                'companies' => ['FS'],
                'stops' => ['Monumento', 'Balintawak', 'Quezon Ave', 'Cubao', 'Ortigas', 'Guadalupe', 'Ayala', 'Taft Ave', 'Baclaran'],
            ],
            [
                'name' => 'Manila - Baguio',
                'origin' => 'Manila',
                'destination' => 'Baguio',
                'base_price' => 485.00,
                'companies' => ['VL'],
                'stops' => ['Manila', 'Balintawak', 'Meycauayan', 'Malolos', 'San Fernando', 'Dau', 'Tarlac', 'Rosario', 'Baguio'],
            ],
            [
                'name' => 'Cubao - Lucena',
                'origin' => 'Cubao',
                'destination' => 'Lucena',
                'base_price' => 250.00,
                'companies' => ['JAC', 'DLTB'],
                'stops' => ['Cubao', 'Ortigas', 'Alabang', 'Calamba', 'Los Baños', 'San Pablo', 'Lucena'],
            ],
            [
                'name' => 'Cubao - Batangas',
                'origin' => 'Cubao',
                'destination' => 'Batangas',
                'base_price' => 200.00,
                'companies' => ['DLTB', 'JAC'],
                'stops' => ['Cubao', 'Magallanes', 'Alabang', 'Santa Rosa', 'Lipa', 'Batangas'],
            ],
        ];

        foreach ($routes as $routeData) {
            $route = BusRoute::create([
                'name' => $routeData['name'],
                'origin' => $routeData['origin'],
                'destination' => $routeData['destination'],
                'base_price' => $routeData['base_price'],
            ]);

            foreach ($routeData['stops'] as $i => $stopName) {
                RouteStop::create([
                    'bus_route_id' => $route->id,
                    'stop_name' => $stopName,
                    'stop_order' => $i + 1,
                ]);
            }

            $companyIds = BusCompany::whereIn('code', $routeData['companies'])->pluck('id');
            $route->companies()->attach($companyIds);
        }

        // Conductor accounts
        $conductors = [
            [
                'name' => 'Juan Cruz',
                'email' => 'conductor1@gobus.ph',
                'password' => 'password123',
                'role' => 'conductor',
                'email_verified_at' => now(),
                'assigned_route_id' => 1,
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'conductor2@gobus.ph',
                'password' => 'password123',
                'role' => 'conductor',
                'email_verified_at' => now(),
                'assigned_route_id' => 2,
            ],
            [
                'name' => 'Pedro Reyes',
                'email' => 'conductor3@gobus.ph',
                'password' => 'password123',
                'role' => 'conductor',
                'email_verified_at' => now(),
                'assigned_route_id' => 3,
            ],
        ];

        foreach ($conductors as $c) {
            User::create($c);
        }

        // Demo passenger (already verified)
        User::create([
            'name' => 'Demo Passenger',
            'email' => 'passenger@gobus.ph',
            'password' => 'password123',
            'role' => 'passenger',
            'email_verified_at' => now(),
            'phone' => '09171234567',
            'age' => 28,
            'gender' => 'male',
        ]);

        // Additional test passengers (verified)
        User::create([
            'name' => 'John Doe',
            'email' => 'john@gobus.ph',
            'password' => 'password123',
            'role' => 'passenger',
            'email_verified_at' => now(),
            'phone' => '09198765432',
            'age' => 25,
            'gender' => 'male',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@gobus.ph',
            'password' => 'password123',
            'role' => 'passenger',
            'email_verified_at' => now(),
            'phone' => '09175551234',
            'age' => 30,
            'gender' => 'female',
        ]);

        User::create([
            'name' => 'Test User',
            'email' => 'test@gobus.ph',
            'password' => 'password123',
            'role' => 'passenger',
            'email_verified_at' => now(),
            'phone' => '09161112222',
            'age' => 35,
            'gender' => 'other',
        ]);
    }
}
