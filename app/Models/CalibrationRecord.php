<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalibrationRecord extends Model
{
    protected $fillable = [
        'equipment_name', 'asset_number', 'department', 'last_calibration_date',
        'next_due_date', 'calibration_result', 'responsible_technician', 'remarks',
        'fee_amount', 'payment_status', 'receipt_number', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'last_calibration_date' => 'date',
            'next_due_date' => 'date',
            'paid_at' => 'datetime',
            'fee_amount' => 'decimal:2',
        ];
    }

    public function getDueStatusAttribute(): string
    {
        if ($this->next_due_date->isPast() && !$this->next_due_date->isToday()) {
            return 'overdue';
        }

        return $this->next_due_date->lte(today()->addDays(30)) ? 'due-soon' : 'not-due';
    }
}
