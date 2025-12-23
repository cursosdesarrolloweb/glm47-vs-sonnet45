<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'sku' => 'DELL-XPS-13-001',
                'description' => 'Laptop ultradelgada con procesador Intel i7, 16GB RAM, 512GB SSD',
                'price' => 1299.99,
                'stock' => 25,
                'active' => true,
            ],
            [
                'name' => 'Monitor Samsung 27"',
                'sku' => 'SAM-MON-27-002',
                'description' => 'Monitor 4K de 27 pulgadas, 60Hz, resolución 3840x2160',
                'price' => 399.99,
                'stock' => 40,
                'active' => true,
            ],
            [
                'name' => 'Teclado Mecánico Corsair',
                'sku' => 'COR-KEY-MEC-003',
                'description' => 'Teclado mecánico RGB, switches Cherry MX, retroiluminado',
                'price' => 129.99,
                'stock' => 60,
                'active' => true,
            ],
            [
                'name' => 'Mouse Logitech MX Master',
                'sku' => 'LOG-MOUSE-MX-004',
                'description' => 'Mouse inalámbrico avanzado, múltiples dispositivos, batería de larga duración',
                'price' => 99.99,
                'stock' => 50,
                'active' => true,
            ],
            [
                'name' => 'Auriculares Sony WH-1000XM5',
                'sku' => 'SONY-HEAD-1000-005',
                'description' => 'Auriculares inalámbricos con cancelación de ruido activa, hasta 8 horas de batería',
                'price' => 399.99,
                'stock' => 35,
                'active' => true,
            ],
            [
                'name' => 'Webcam Logitech C920',
                'sku' => 'LOG-WEB-C920-006',
                'description' => 'Cámara web Full HD 1080p, micrófono incorporado, enfoque automático',
                'price' => 79.99,
                'stock' => 45,
                'active' => true,
            ],
            [
                'name' => 'Hub USB-C Anker 7 en 1',
                'sku' => 'ANK-HUB-7IN1-007',
                'description' => 'Hub con 7 puertos: HDMI, USB 3.0, USB-C, SD, microSD, audio',
                'price' => 49.99,
                'stock' => 80,
                'active' => true,
            ],
            [
                'name' => 'Cable HDMI 2.1 8K',
                'sku' => 'CAB-HDMI-8K-008',
                'description' => 'Cable HDMI 2.1 compatible con 8K, 2 metros de largo',
                'price' => 24.99,
                'stock' => 120,
                'active' => true,
            ],
            [
                'name' => 'SSD Samsung 970 EVO Plus 1TB',
                'sku' => 'SAM-SSD-970-009',
                'description' => 'SSD NVMe M.2, velocidad de lectura 4500MB/s, 1TB de capacidad',
                'price' => 149.99,
                'stock' => 55,
                'active' => true,
            ],
            [
                'name' => 'Dock Thunderbolt 3 OWC',
                'sku' => 'OWC-DOCK-TB3-010',
                'description' => 'Dock con 13 puertos Thunderbolt 3, soporte para 2 monitores 5K',
                'price' => 599.99,
                'stock' => 15,
                'active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
