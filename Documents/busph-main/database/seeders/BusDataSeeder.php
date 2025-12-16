<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;
use App\Models\Bus;
use App\Models\Schedule;
use Carbon\Carbon;

class BusDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Skip seeding if data already exists (only if table exists)
        try {
            if (Route::count() > 0) {
                $this->command->info('Routes already exist. Skipping seeder.');
                return;
            }
        } catch (\Exception $e) {
            // Table doesn't exist yet, continue with seeding
            $this->command->info('Routes table is empty. Proceeding with seeding...');
        }

        // Create Routes
        $routes = [
            [
                'origin' => 'Manila',
                'origin_lat' => 14.5995,
                'origin_lng' => 120.9842,
                'destination' => 'Baguio',
                'destination_lat' => 16.4023,
                'destination_lng' => 120.5960,
                'price' => 850.00,
            ],
            [
                'origin' => 'Manila',
                'origin_lat' => 14.5995,
                'origin_lng' => 120.9842,
                'destination' => 'Baguio',
                'destination_lat' => 16.4023,
                'destination_lng' => 120.5960,
                'price' => 750.00,
            ],
            [
                'origin' => 'Baguio',
                'origin_lat' => 16.4023,
                'origin_lng' => 120.5960,
                'destination' => 'Manila',
                'destination_lat' => 14.5995,
                'destination_lng' => 120.9842,
                'price' => 850.00,
            ],
            [
                'origin' => 'Manila',
                'origin_lat' => 14.5995,
                'origin_lng' => 120.9842,
                'destination' => 'Baguio',
                'destination_lat' => 16.4023,
                'destination_lng' => 120.5960,
                'price' => 750.00,
            ],
            [
                'origin' => 'Manila',
                'origin_lat' => 14.5995,
                'origin_lng' => 120.9842,
                'destination' => 'Baguio',
                'destination_lat' => 16.4023,
                'destination_lng' => 120.5960,
                'price' => 650.00,
            ],
            [
                'origin' => 'Baguio',
                'origin_lat' => 16.4023,
                'origin_lng' => 120.5960,
                'destination' => 'Manila',
                'destination_lat' => 14.5995,
                'destination_lng' => 120.9842,
                'price' => 750.00,
            ],
            [
                'origin' => 'Manila',
                'origin_lat' => 14.5995,
                'origin_lng' => 120.9842,
                'destination' => 'Baguio',
                'destination_lat' => 16.4023,
                'destination_lng' => 120.5960,
                'price' => 650.00,
            ],
            [
                'origin' => 'Baguio',
                'origin_lat' => 16.4023,
                'origin_lng' => 120.5960,
                'destination' => 'Manila',
                'destination_lat' => 14.5995,
                'destination_lng' => 120.9842,
                'price' => 850.00,
            ],
            [
                'origin' => 'Manila',
                'origin_lat' => 14.5995,
                'origin_lng' => 120.9842,
                'destination' => 'Baguio',
                'destination_lat' => 16.4023,
                'destination_lng' => 120.5960,
                'price' => 750.00,
            ],
            [
                'origin' => 'Baguio',
                'origin_lat' => 16.4023,
                'origin_lng' => 120.5960,
                'destination' => 'Manila',
                'destination_lat' => 14.5995,
                'destination_lng' => 120.9842,
                'price' => 650.00,
            ],
        ];

        $createdRoutes = [];
        foreach ($routes as $routeData) {
            $route = Route::create($routeData);
            $createdRoutes[] = $route;
        }

        // Create Buses
        $buses = [
            ['bus_number' => 'BUS-001', 'type' => 'Deluxe', 'capacity' => 45, 'operator' => 'BusPH Express'],
            ['bus_number' => 'BUS-002', 'type' => 'Regular', 'capacity' => 50, 'operator' => 'BusPH Express'],
            ['bus_number' => 'BUS-003', 'type' => 'Deluxe', 'capacity' => 45, 'operator' => 'BusPH Express'],
            ['bus_number' => 'BUS-004', 'type' => 'Regular', 'capacity' => 50, 'operator' => 'BusPH Express'],
            ['bus_number' => 'BUS-005', 'type' => 'Deluxe', 'capacity' => 45, 'operator' => 'BusPH Express'],
        ];

        $createdBuses = [];
        foreach ($buses as $busData) {
            $bus = Bus::create($busData);
            $createdBuses[] = $bus;
        }

        // Create Schedules for the next 30 days
        $today = Carbon::now()->startOfDay();
        $departureTimes = ['06:00', '08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00', '22:00'];
        
        for ($day = 0; $day < 30; $day++) {
            $scheduleDate = $today->copy()->addDays($day);
            
            foreach ($createdRoutes as $index => $route) {
                // Assign buses to routes in a round-robin fashion
                $bus = $createdBuses[$index % count($createdBuses)];
                
                // Create multiple schedules per day for each route
                foreach ($departureTimes as $time) {
                    $departureDateTime = $scheduleDate->copy()->setTimeFromTimeString($time);
                    // Default travel time is 6 hours for Manila-Baguio route
                    $arrivalDateTime = $departureDateTime->copy()->addHours(6);
                    
                    Schedule::create([
                        'bus_id' => $bus->id,
                        'route_id' => $route->id,
                        'departure_time' => $departureDateTime,
                        'arrival_time' => $arrivalDateTime,
                        'available' => true,
                    ]);
                }
            }
        }

        $this->command->info('Successfully seeded routes, buses, and schedules!');
    }
}

