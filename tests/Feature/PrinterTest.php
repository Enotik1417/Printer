<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Printer;

class PrinterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Printer::create([
            'brand'            => 'Canon',
            'model'            => 'i-SENSYS LBP6030B',
            'serial_number'    => 'CN09812376',
            'status'           => 'in_stock',
            'condition_status' => 'broken',
            'office'           => null,
            'workplace_number' => null,
        ]);

        Printer::create([
            'brand'            => 'HP',
            'model'            => 'LaserJet Pro M404dn',
            'serial_number'    => 'VNC3K12345',
            'status'           => 'occupied',
            'condition_status' => 'working',
            'office'           => 'Кабинет 102',
            'workplace_number' => 15,
        ]);
    }

    public function test_printer_2_success(): void
    {
        $printer = [
            'id'    => 2,
            'brand' => 'HP',
        ];

        $response = $this->getJson('/api/printers/' . $printer['id']);

        $response->assertStatus(200)
            ->assertJsonFragment($printer);
    }
   public function test_printer_2_patch(): void
{
    $update = [
        'office'=> 'Кабинет 53',
        'workplace_number'=> 14,
    ];

    $response = $this->patchJson('/api/printers/2', $update);

    $response->assertStatus(200)
        ->assertJsonFragment($update);
}

}
