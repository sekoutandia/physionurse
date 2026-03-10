<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Practitioner;
use App\Models\Availability;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 1 admin, 1 patient
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@physionurse.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $patient = User::factory()->create([
            'name' => 'John Patient',
            'email' => 'patient@test.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        // Create 20 Practitioners
        $specialties = ['Généraliste', 'Dentiste', 'Gynécologue', 'Pédiatre', 'Ophtalmologue', 'Dermatologue', 'Kinésithérapeute', 'Cardiologue'];
        $locations = ['Paris', 'Lyon', 'Marseille', 'Toulouse', 'Nice', 'Nantes', 'Montpellier', 'Strasbourg', 'Bordeaux', 'Lille'];

        foreach ($specialties as $specialty) {
            for ($i = 0; $i < 5; $i++) {
                $user = User::factory()->create([
                    'role' => 'practitioner',
                    'password' => Hash::make('password'),
                ]);

                $location = $locations[array_rand($locations)];

                $practitioner = Practitioner::create([
                    'user_id' => $user->id,
                    'specialty' => $specialty,
                    'location' => $location,
                    'bio' => "Dr. {$user->name} est {$specialty} à {$location}. Il/elle vous accueille dans son cabinet pour des consultations personnalisées. Spécialiste reconnu(e) en {$specialty}, il/elle prend en charge tous les types de besoins liés à sa spécialité.",
                ]);

                // Add availabilities for the next 7 days
                $today = Carbon::today()->addHours(9); // Start at 9 AM
                
                for ($day = 1; $day <= 7; $day++) {
                    // Skip weekends
                    if ($today->copy()->addDays($day)->isWeekend()) continue;

                    $currentDate = $today->copy()->addDays($day);
                    
                    // Add 4 random slots per day
                    for ($slot = 0; $slot < 4; $slot++) {
                        $start = $currentDate->copy()->addHours(rand(0, 8)); // Random hour between 9 AM and 5 PM
                        
                        Availability::create([
                            'practitioner_id' => $practitioner->id,
                            'is_available' => true,
                            'start_time' => $start,
                            'end_time' => $start->copy()->addMinutes(30),
                        ]);
                    }
                }
            }
        }
    }
}
