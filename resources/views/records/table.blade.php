<div class="table-wrap">
    <table class="records-table">
        <thead><tr><th>Equipment</th><th>Department</th><th>Last calibrated</th><th>Next due</th><th>Status</th><th>Result</th><th>Payment</th><th class="action-column">Actions</th></tr></thead>
        <tbody>
        @forelse ($records as $record)
            <tr>
                <td><div class="equipment-cell"><span class="equipment-icon">✚</span><span><strong>{{ $record->equipment_name }}</strong><small>{{ $record->asset_number }}</small></span></div></td>
                <td>{{ $record->department }}</td>
                <td>{{ $record->last_calibration_date->format('M j, Y') }}</td>
                <td class="due-date">{{ $record->next_due_date->format('M j, Y') }}</td>
                <td><span class="status-pill status-{{ $record->due_status }}"><i></i>{{ $record->due_status === 'due-soon' ? 'Due soon' : ucfirst(str_replace('-', ' ', $record->due_status)) }}</span></td>
                <td><span class="result-text result-{{ $record->calibration_result === 'Fail' ? 'fail' : 'pass' }}">{{ $record->calibration_result }}</span></td>
                <td><span class="status-pill {{ $record->payment_status === 'paid' ? 'status-not-due' : 'status-due-soon' }}"><i></i>{{ ucfirst($record->payment_status) }}</span></td>
                <td><div class="row-actions"><a href="{{ route('records.edit', $record) }}" aria-label="Edit {{ $record->equipment_name }}">Edit</a><form method="POST" action="{{ route('records.destroy', $record) }}" data-confirm="Delete this calibration record? This action cannot be undone.">@csrf @method('DELETE')<button class="link-danger" type="submit">Delete</button></form></div></td>
            </tr>
        @empty
            @if (!isset($compact) || !$compact)
                <tr><td colspan="8" class="table-empty">No records match your search. Try another term or add an equipment record.</td></tr>
            @endif
        @endforelse
        </tbody>
    </table>
</div>
