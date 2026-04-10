@extends('layouts.app')
@section('title', 'Riwayat Aktivitas')
@section('subtitle', 'Log semua aktivitas sistem')

@section('content')
<div class="space-y-4">
    {{-- Filter --}}
    <form method="GET" class="flex flex-wrap items-end gap-3 p-4 rounded-xl bg-card border border-border">
        <div>
            <label class="form-label">Dari</label>
            <input type="date" name="start" class="form-input" value="{{ request('start') }}">
        </div>
        <div>
            <label class="form-label">Sampai</label>
            <input type="date" name="end" class="form-input" value="{{ request('end') }}">
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('history.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Tipe</th>
                    <th>Aktivitas</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $act)
                <tr>
                    <td>{{ $act->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @php
                        $typeColors = [
                            'stock_in' => 'badge-success',
                            'stock_out' => 'badge-destructive',
                            'product_create' => 'badge-primary',
                            'bundle_create' => 'badge-primary',
                            'adjustment' => 'badge-warning',
                        ];
                        @endphp
                        <span class="badge {{ $typeColors[$act->type] ?? 'badge-primary' }}">{{ $act->type }}</span>
                    </td>
                    <td>{{ $act->aktivitas }}</td>
                    <td>{{ $act->user->nama ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted-foreground py-8">Belum ada riwayat aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $activities->links() }}
</div>
@endsection
