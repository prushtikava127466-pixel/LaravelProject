<?php

namespace App\Http\Controllers;

use App\Models\CalibrationRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalibrationRecordController extends Controller
{
    public function dashboard(): View
    {
        $records = CalibrationRecord::query()->orderBy('next_due_date')->get();

        return view('dashboard', [
            'totalCount' => $records->count(),
            'overdueCount' => $records->where('due_status', 'overdue')->count(),
            'dueSoonCount' => $records->where('due_status', 'due-soon')->count(),
            'notDueCount' => $records->where('due_status', 'not-due')->count(),
            'upcomingRecords' => $records->take(6),
        ]);
    }

    public function index(Request $request): View
    {
        $query = CalibrationRecord::query()->orderBy('next_due_date');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('equipment_name', 'like', "%{$search}%")
                    ->orWhere('asset_number', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('responsible_technician', 'like', "%{$search}%");
            });
        }

        if ($request->query('status') === 'due') {
            $query->whereDate('next_due_date', '<=', today()->addDays(30));
        }

        return view('records.index', ['records' => $query->paginate(10)->withQueryString()]);
    }

    public function create(): View
    {
        return view('records.create');
    }

    public function store(Request $request): RedirectResponse
    {
        CalibrationRecord::create($this->validatedData($request));

        return redirect()->route('records.index')->with('success', 'Calibration record added successfully.');
    }

    public function edit(CalibrationRecord $record): View
    {
        return view('records.edit', compact('record'));
    }

    public function update(Request $request, CalibrationRecord $record): RedirectResponse
    {
        $record->update($this->validatedData($request, $record));

        return redirect()->route('records.index')->with('success', 'Calibration record updated successfully.');
    }

    public function destroy(CalibrationRecord $record): RedirectResponse
    {
        $record->delete();

        return redirect()->route('records.index')->with('success', 'Calibration record deleted.');
    }

    private function validatedData(Request $request, ?CalibrationRecord $record = null): array
    {
        $assetRule = 'unique:calibration_records,asset_number';
        if ($record) {
            $assetRule .= ','.$record->id;
        }

        return $request->validate([
            'equipment_name' => ['required', 'string', 'max:150'],
            'asset_number' => ['required', 'string', 'max:80', $assetRule],
            'department' => ['required', 'string', 'max:120'],
            'last_calibration_date' => ['required', 'date', 'before_or_equal:today'],
            'next_due_date' => ['required', 'date', 'after:last_calibration_date'],
            'calibration_result' => ['required', 'in:Pass,Pass with Adjustment,Fail'],
            'responsible_technician' => ['required', 'string', 'max:150'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'fee_amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ], [
            'asset_number.unique' => 'This asset or serial number is already in use.',
            'last_calibration_date.before_or_equal' => 'The last calibration date cannot be in the future.',
            'next_due_date.after' => 'The next due date must be after the last calibration date.',
        ]);
    }
}
