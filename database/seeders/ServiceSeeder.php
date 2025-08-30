<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'name' => 'Web Development',
            'description' => 'Full-stack web development service',
            'price' => 1500.00,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Mobile App Development',
            'description' => 'iOS and Android mobile app development',
            'price' => 2000.00,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'SEO Optimization',
            'description' => 'Improve your website ranking on search engines',
            'price' => 800.00,
            'is_active' => true,
        ]);
    }
}
