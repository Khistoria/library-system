@extends('layouts.admin')

@section('content')

<style>
   .penalty-page {
    padding: 20px;
    width: 100%;
}

   .penalty-card {
    background: #fff4e8;
    border: 1px solid #444;
    border-radius: 18px;
    padding: 18px;
    width: 90%;
    margin: 40px auto 0 auto;
}

    .penalty-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .penalty-header h1 {
        color: #3d6b4a;
        margin: 0 0 15px;
        font-size: 32px;
    }

    .filter-select {
        background: #e8ffe8;
        border: 1px solid #7baa7b;
        padding: 10px 18px;
        font-weight: bold;
        color: #235c35;
    }

    .penalty-table {
        width: 100%;
        border-collapse: collapse;
        background: #f8f8f8;
    }

    .penalty-table th,
    .penalty-table td {
        border: 1px solid #777;
        text-align: center;
        padding: 10px;
        font-size: 14px;
    }

    .penalty-table th {
        color: #235c35;
        font-weight: bold;
    }

    .red {
        color: red;
        font-weight: bold;
    }

    .green {
        color: green;
        font-weight: bold;
    }

    .warning-btn {
        background: #ffb6aa;
        border: 1px solid #8f4b45;
        padding: 8px 12px;
        font-weight: bold;
        cursor: pointer;
    }

    .paid-btn {
        background: #dfffdc;
        border: 1px solid #4d7c46;
        padding: 8px 12px;
        font-weight: bold;
        cursor: pointer;
    }

    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .success {
        background: #e5ffe8;
        color: #276b33;
    }

    .error {
        background: #ffe2e2;
        color: #a33;
    }
</style>

<div class="penalty-page">

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="penalty-card">
        <div class="penalty-header">
            <h1>Penalty Tracker</h1>

            <form method="GET" action="{{ route('admin.reports') }}">
                <select name="filter" class="filter-select" onchange="this.form.submit()">
                    <option value="all" {{ ($filter ?? 'all') == 'all' ? 'selected' : '' }}>Filter: All</option>
                    <option value="unpaid" {{ ($filter ?? '') == 'unpaid' ? 'selected' : '' }}>Filter: Unpaid</option>
                    <option value="paid" {{ ($filter ?? '') == 'paid' ? 'selected' : '' }}>Filter: Paid</option>
                </select>
            </form>
        </div>

        <table class="penalty-table">
            <tr>
                <th>Offending<br>Members</th>
                <th>Overdue / Issue<br>Book Title</th>
                <th>Reason</th>
                <th>Accrued<br>Penalty</th>
                <th>Status</th>
                <th>Account<br>Status</th>
                <th>Action</th>
            </tr>

            @forelse($penalties as $penalty)
                <tr>
                    <td>{{ $penalty->member_name }}</td>
                    <td>{{ $penalty->book_title }}</td>
                    <td class="red">{{ $penalty->reason ?? 'Late return' }}</td>
                    <td class="red">₱{{ number_format($penalty->amount, 2) }}</td>

                    <td class="{{ $penalty->status == 'paid' ? 'green' : 'red' }}">
                        {{ ucfirst($penalty->status) }}
                    </td>

                    <td class="{{ $penalty->account_status == 'Suspended' ? 'red' : 'green' }}">
                        {{ $penalty->account_status }}
                    </td>

                    <td>
                        @if($penalty->status == 'unpaid')
                            <form method="POST" action="{{ route('admin.penalty.paid', $penalty->id) }}">
                                @csrf
                                <button type="submit" class="paid-btn" onclick="return confirm('Mark this penalty as paid?')">
                                    Mark Paid
                                </button>
                            </form>
                        @else
                            Paid
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No penalties found.</td>
                </tr>
            @endforelse
        </table>
    </div>
</div>

@endsection