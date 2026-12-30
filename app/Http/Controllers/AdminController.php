<?php

namespace App\Http\Controllers;

use App\Models\CalibrationRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'recordCount' => CalibrationRecord::count(),
            'pendingCount' => CalibrationRecord::where('payment_status', 'pending')->count(),
            'paidCount' => CalibrationRecord::where('payment_status', 'paid')->count(),
            'paidTotal' => (float) CalibrationRecord::where('payment_status', 'paid')->sum('fee_amount'),
            'pendingRecords' => CalibrationRecord::where('payment_status', 'pending')->orderBy('created_at')->take(6)->get(),
        ]);
    }

    public function payments(Request $request): View
    {
        $query = CalibrationRecord::query()->orderByDesc('created_at');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('equipment_name', 'like', "%{$search}%")
                    ->orWhere('asset_number', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('receipt_number', 'like', "%{$search}%");
            });
        }

        if (in_array($request->query('status'), ['pending', 'paid'], true)) {
            $query->where('payment_status', $request->query('status'));
        }

        return view('admin.payments', ['records' => $query->paginate(12)->withQueryString()]);
    }

    public function confirmPayment(CalibrationRecord $record): RedirectResponse
    {
        if ($record->payment_status === 'paid') {
            return redirect()->route('admin.receipt', $record)->with('success', 'This payment was already confirmed.');
        }

        DB::transaction(function () use ($record): void {
            $lockedRecord = CalibrationRecord::query()->lockForUpdate()->findOrFail($record->id);
            if ($lockedRecord->payment_status === 'paid') {
                return;
            }

            $lockedRecord->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'receipt_number' => 'CAL-'.now()->format('Ymd').'-'.str_pad((string) $lockedRecord->id, 6, '0', STR_PAD_LEFT),
            ]);
        });

        return redirect()->route('admin.receipt', $record)->with('success', 'Payment confirmed. The receipt is ready.');
    }

    public function receipt(CalibrationRecord $record): View
    {
        abort_unless($record->payment_status === 'paid', 404);

        return view('admin.receipt', compact('record'));
    }
}
