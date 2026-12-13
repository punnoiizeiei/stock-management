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
        ];

        foreach ($inks as $inkData) {
            Ink::firstOrCreate(['code' => $inkData['code']], $inkData);
        }
    }
}
