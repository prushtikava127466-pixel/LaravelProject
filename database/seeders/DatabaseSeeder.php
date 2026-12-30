<?php

namespace Database\Seeders;

use App\Models\CalibrationRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();

        foreach ([
            ['Bedside patient monitor', 'PM-ICU-042', 'Intensive Care', -338, -8, 'Pass', 'Amina Rahman', 1800],
            ['Volumetric infusion pump', 'IP-ER-117', 'Emergency', -353, 12, 'Pass', 'Daniel Cruz', 1250],
            ['Defibrillator unit', 'DF-CAR-008', 'Cardiology', -310, 55, 'Pass with Adjustment', 'Maya Patel', 2500],
            ['Portable suction unit', 'SU-OR-031', 'Operating Room', -395, -33, 'Pass', 'Omar Hassan', 900],
            ['Digital weighing scale', 'WS-OPD-026', 'Outpatient', -275, 90, 'Pass', 'Lena Brooks', 650],
            ['Syringe infusion pump', 'SP-NICU-064', 'Neonatal ICU', -370, 7, 'Fail', 'Noah Kim', 1450],
        ] as [$equipment, $asset, $department, $lastOffset, $dueOffset, $result, $technician, $fee]) {
            CalibrationRecord::updateOrCreate(['asset_number' => $asset], [
                'equipment_name' => $equipment,
                'department' => $department,
                'last_calibration_date' => $today->copy()->addDays($lastOffset),
                'next_due_date' => $today->copy()->addDays($dueOffset),
                'calibration_result' => $result,
                'responsible_technician' => $technician,
                'remarks' => null,
                'fee_amount' => $fee,
            ]);
        }

        User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@calibration.local')], [
            'name' => env('ADMIN_NAME', 'Calibration Administrator'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
        ]);
    }
}
