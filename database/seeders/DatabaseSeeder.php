<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = config('app.superadmin.email');
        $password = config('app.superadmin.password');

        if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
            throw new RuntimeException('Set SUPERADMIN_EMAIL and SUPERADMIN_PASSWORD before running the database seeder.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Superadmin',
                'password' => $password,
                'role' => 'superadmin',
            ],
        );

        $category = Category::firstOrCreate(['name' => 'Umum']);

        Item::firstOrCreate(
            ['code' => 'BRG-001'],
            [
                'category_id' => $category->id,
                'name' => 'Contoh Barang',
                'unit' => 'pcs',
                'stock' => 10,
                'price' => 10000,
            ],
        );
    }
}
