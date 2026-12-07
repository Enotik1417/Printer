<?php

namespace Database\Seeders;

use App\Models\Printer;
use Illuminate\Database\Seeder;

class PrinterSeeder extends Seeder
{
    public function run(): void
    {
        $printers = [
            [
                'brand'            => 'HP',
                'model'            => 'LaserJet Pro M404dn',
                'serial_number'    => 'VNC3K12345',
                'status'           => 'occupied',
                'condition_status' => 'working',
                'office'           => 'Кабинет 101',
                'workplace_number' => 12,
            ],
            [
                'brand'            => 'Kyocera',
                'model'            => 'ECOSYS P2235dn',
                'serial_number'    => 'LWK9876543',
                'status'           => 'in_stock',
                'condition_status' => 'working',
                'office'           => null,
                'workplace_number' => null,
            ],
            [
                'brand'            => 'Canon',
                'model'            => 'i-SENSYS LBP6030B',
                'serial_number'    => 'CN09812376',
                'status'           => 'in_stock',
                'condition_status' => 'broken',
                'office'           => null,
                'workplace_number' => null,
            ],
        ];

        foreach ($printers as $printer) {
            Printer::updateOrCreate(
                ['serial_number' => $printer['serial_number']],
                $printer
            );
        }
    }
}
