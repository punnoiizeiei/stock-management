<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Ink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Initial Standard Departments (idempotent)
        $departments = [
            ['name' => 'ฝ่ายบริหาร / สำนักงานกลาง', 'code' => 'MGT', 'contact_person' => null],
            ['name' => 'แผนกสารสนเทศ (IT)', 'code' => 'IT', 'contact_person' => null],
            ['name' => 'แผนกบัญชีและการเงิน', 'code' => 'ACC', 'contact_person' => null],
            ['name' => 'แผนกทรัพยากรบุคคล (HR)', 'code' => 'HR', 'contact_person' => null],
            ['name' => 'แผนกจัดซื้อและพัสดุ', 'code' => 'PROC', 'contact_person' => null],
            ['name' => 'แผนกการตลาด', 'code' => 'MKT', 'contact_person' => null],
            ['name' => 'แผนกขายและบริการลูกค้า', 'code' => 'SALES', 'contact_person' => null],
            ['name' => 'แผนกคลังสินค้าและจัดส่ง', 'code' => 'WH', 'contact_person' => null],
        ];

        $deptMap = [];
        foreach ($departments as $d) {
            $dept = Department::firstOrCreate(['name' => $d['name']], $d);
            $deptMap[$d['code']] = $dept;
        }

        // 2. Default Initial Admin Account (idempotent)
        User::updateOrCreate(
            ['email' => 'admin@stock.com'],
            [
                'name' => 'ผู้ดูแลระบบ (Admin)',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'department_id' => $deptMap['IT']->id ?? null,
            ]
        );

        // 3. Initial Ink Stock (idempotent - firstOrCreate preserves live stock counts)
        $inks = [
            [
                'code' => 'WISE-TN1000',
                'name' => 'WISE TN-1000 (Black)',
                'brand' => 'WISE',
                'model' => 'TN-1000',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 3,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'WISE-CRG325',
                'name' => 'WISE CRG325 (Black)',
                'brand' => 'WISE',
                'model' => 'CRG325',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'COLORFLY-TN2360-2380',
                'name' => 'Color Fly TN2360/2380 (Black)',
                'brand' => 'Color Fly',
                'model' => 'TN2360/2380',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'WISE-W1107A',
                'name' => 'WISE W1107A (Black)',
                'brand' => 'WISE',
                'model' => 'W1107A',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 4,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'COLORFLY-DR1050-1000',
                'name' => 'Color Fly DR1050/1000 (Drum Unit)',
                'brand' => 'Color Fly',
                'model' => 'DR1050/1000',
                'color' => 'Other / อื่นๆ',
                'color_code' => '#6b7280',
                'type' => 'Drum Unit (ชุดดรัม)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 4,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'WISE-TN2380',
                'name' => 'WISE TN2380 (Black)',
                'brand' => 'WISE',
                'model' => 'TN2380',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 4,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'WISE-D111S',
                'name' => 'WISE D111S (Black)',
                'brand' => 'WISE',
                'model' => 'D111S',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 3,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'WISE-W1110-1112A',
                'name' => 'WISE W1110/1112A (Black)',
                'brand' => 'WISE',
                'model' => 'W1110/1112A',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 4,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'COLORFLY-CF279A',
                'name' => 'Color Fly CF279A (Black)',
                'brand' => 'Color Fly',
                'model' => 'CF279A',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Toner Cartridge (เลเซอร์)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 5,
                'min_stock' => 2,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'HERO-DR2255',
                'name' => 'HERO DR-2255 (Drum Unit)',
                'brand' => 'HERO',
                'model' => 'DR-2255',
                'color' => 'Other / อื่นๆ',
                'color_code' => '#6b7280',
                'type' => 'Drum Unit (ชุดดรัม)',
                'unit' => 'กล่อง',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'BROTHER-BTD60BK',
                'name' => 'Brother BT-D60 BK (Black)',
                'brand' => 'Brother',
                'model' => 'BT-D60 BK',
                'color' => 'Black (ดำ)',
                'color_code' => '#1f2937',
                'type' => 'Ink Bottle (ขวดหมึกอิงค์แทงค์)',
                'unit' => 'ขวด',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'BROTHER-BT5000C',
                'name' => 'Brother BT-5000 C (Cyan)',
                'brand' => 'Brother',
                'model' => 'BT-5000 C',
                'color' => 'Cyan (ฟ้า)',
                'color_code' => '#0284c7',
                'type' => 'Ink Bottle (ขวดหมึกอิงค์แทงค์)',
                'unit' => 'ขวด',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'BROTHER-BT5000M',
                'name' => 'Brother BT-5000 M (Magenta)',
                'brand' => 'Brother',
                'model' => 'BT-5000 M',
                'color' => 'Magenta (ชมพู/แดง)',
                'color_code' => '#db2777',
                'type' => 'Ink Bottle (ขวดหมึกอิงค์แทงค์)',
                'unit' => 'ขวด',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
            [
                'code' => 'BROTHER-BT5000Y',
                'name' => 'Brother BT-5000 Y (Yellow)',
                'brand' => 'Brother',
                'model' => 'BT-5000 Y',
                'color' => 'Yellow (เหลือง)',
                'color_code' => '#eab308',
                'type' => 'Ink Bottle (ขวดหมึกอิงค์แทงค์)',
                'unit' => 'ขวด',
                'compatible_printers' => null,
                'location' => null,
                'current_stock' => 2,
                'min_stock' => 1,
                'price_per_unit' => 0,
                'notes' => null,
            ],
        ];

        foreach ($inks as $inkData) {
            Ink::firstOrCreate(['code' => $inkData['code']], $inkData);
        }
    }
}
