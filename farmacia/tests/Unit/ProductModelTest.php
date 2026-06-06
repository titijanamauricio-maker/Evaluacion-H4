<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductModelTest extends TestCase
{
    public function test_maps_form_input_to_real_product_columns(): void
    {
        $mapped = Product::mapFormData([
            'code' => 'P-001',
            'name' => 'Paracetamol',
            'price' => '12.50',
            'laboratory' => 'Bayer',
        ], 7);

        $this->assertSame('P-001', $mapped['codigo']);
        $this->assertSame('Paracetamol', $mapped['nombre']);
        $this->assertSame(12.50, $mapped['precio_venta']);
        $this->assertSame(7, $mapped['laboratorio_id']);
    }
}
