<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class VendorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vendor::insert([
            [
                'name'       => 'Ahmed Traders',
                'contact'    => '0301-1234567',
                'email'      => 'ahmed.traders@gmail.com',
                'gst_number' => '351234567890',
                'address'    => 'Shahrah-e-Faisal, Karachi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Asad Distributors',
                'contact'    => '0322-9876543',
                'email'      => 'asad.dist@gmail.com',
                'gst_number' => '421234567890',
                'address'    => 'Gulberg III, Lahore',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Al-Faisal Cosmetics',
                'contact'    => '0333-1122334',
                'email'      => 'alfaisal.cosmetics@yahoo.com',
                'gst_number' => '611234567890',
                'address'    => 'Mall Road, Lahore',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Bismillah Wholesalers',
                'contact'    => '0345-6677889',
                'email'      => 'bismillah@wholesale.pk',
                'gst_number' => '721234567890',
                'address'    => 'Jinnah Road, Quetta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Khan & Sons',
                'contact'    => '0300-9988776',
                'email'      => 'khan.sons@gmail.com',
                'gst_number' => '131234567890',
                'address'    => 'Saddar, Peshawar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'City Cosmetics',
                'contact'    => '0315-2233445',
                'email'      => 'info@citycosmetics.pk',
                'gst_number' => '891234567890',
                'address'    => 'Blue Area, Islamabad',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Metro Distributors',
                'contact'    => '0341-5566778',
                'email'      => 'metro@distributors.com',
                'gst_number' => '551234567890',
                'address'    => 'Hyderi Market, Karachi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Zahid Traders',
                'contact'    => '0302-4455661',
                'email'      => 'zahid.traders@hotmail.com',
                'gst_number' => '901234567890',
                'address'    => 'Model Town, Sialkot',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);        
    }
}
