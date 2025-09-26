<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::insert([
            [
                'name'       => 'Khalil Ahmed',
                'contact'    => '0301-6543210',
                'email'      => 'khalil.ahmed@gmail.com',
                'gst_number' => '351234567891',
                'address'    => 'Gulshan-e-Iqbal, Karachi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Saleem Raza',
                'contact'    => '0321-7788990',
                'email'      => 'saleem.raza@yahoo.com',
                'gst_number' => '421234567891',
                'address'    => 'Township, Lahore',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Zara Fatima',
                'contact'    => '0332-1239874',
                'email'      => 'zara.fatima@gmail.com',
                'gst_number' => '611234567891',
                'address'    => 'G-11 Markaz, Islamabad',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Umar Farooq',
                'contact'    => '0345-6677001',
                'email'      => 'umar.farooq@hotmail.com',
                'gst_number' => '721234567891',
                'address'    => 'Saddar, Rawalpindi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Ayesha Noor',
                'contact'    => '0307-9988772',
                'email'      => 'ayesha.noor@outlook.com',
                'gst_number' => '131234567891',
                'address'    => 'F-7 Sector, Islamabad',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Bilal Khan',
                'contact'    => '0315-2244668',
                'email'      => 'bilal.khan@gmail.com',
                'gst_number' => '891234567891',
                'address'    => 'Samanabad, Faisalabad',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Shazia Bibi',
                'contact'    => '0341-5566447',
                'email'      => 'shazia.bibi@live.com',
                'gst_number' => '551234567891',
                'address'    => 'Jinnah Colony, Multan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Tariq Mehmood',
                'contact'    => '0302-4477885',
                'email'      => 'tariq.mehmood@gmail.com',
                'gst_number' => '901234567891',
                'address'    => 'Iqbal Town, Gujranwala',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
    }
}
