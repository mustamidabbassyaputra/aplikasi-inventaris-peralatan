<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $equipments = [
            [
                'category_id' => 1,
                'code' => 'ELK001',
                'name' => 'Laptop',
                'brand' => 'Asus',
                'condition' => 'baik',
            ],
            [
                'category_id' => 1,
                'code' => 'ELK002',
                'name' => 'Printer',
                'brand' => 'Epson',
                'condition' => 'baik',
            ],
            [
                'category_id' => 1,
                'code' => 'ELK003',
                'name' => 'Monitor',
                'brand' => 'Samsung',
                'condition' => 'perlu servis',
            ],
            [
                'category_id' => 1,
                'code' => 'ELK004',
                'name' => 'Keyboard',
                'brand' => 'Logitech',
                'condition' => 'baik',
            ],
            [
                'category_id' => 1,
                'code' => 'ELK005',
                'name' => 'Mouse',
                'brand' => 'Logitech',
                'condition' => 'rusak',
            ],
            [
                'category_id' => 2,
                'code' => 'FUR001',
                'name' => 'Meja Kerja',
                'brand' => 'Olympic',
                'condition' => 'baik',
            ],
            [
                'category_id' => 2,
                'code' => 'FUR002',
                'name' => 'Kursi Kerja',
                'brand' => 'Informa',
                'condition' => 'baik',
            ],
            [
                'category_id' => 2,
                'code' => 'FUR003',
                'name' => 'Lemari Arsip',
                'brand' => 'Olympic',
                'condition' => 'perlu servis',
            ],
            [
                'category_id' => 2,
                'code' => 'FUR004',
                'name' => 'Rak Buku',
                'brand' => 'IKEA',
                'condition' => 'baik',
            ],
            [
                'category_id' => 2,
                'code' => 'FUR005',
                'name' => 'Sofa',
                'brand' => 'Informa',
                'condition' => 'rusak',
            ],
            [
                'category_id' => 3,
                'code' => 'ALT001',
                'name' => 'Pulpen',
                'brand' => 'Pilot',
                'condition' => 'baik',
            ],
            [
                'category_id' => 3,
                'code' => 'ALT002',
                'name' => 'Pensil',
                'brand' => 'Faber-Castell',
                'condition' => 'baik',
            ],
            [
                'category_id' => 3,
                'code' => 'ALT003',
                'name' => 'Penghapus',
                'brand' => 'Joyko',
                'condition' => 'baik',
            ],
            [
                'category_id' => 3,
                'code' => 'ALT004',
                'name' => 'Penggaris',
                'brand' => 'Butterfly',
                'condition' => 'perlu servis',
            ],
            [
                'category_id' => 3,
                'code' => 'ALT005',
                'name' => 'Spidol',
                'brand' => 'Snowman',
                'condition' => 'rusak',
            ],
        ];

        foreach ($equipments as $equipment) {
            Equipment::updateOrCreate(
                ['code' => $equipment['code']],
                $equipment
            );
        }
    }
}
