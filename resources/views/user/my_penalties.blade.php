@extends('layouts.user')

@section('content')

<style>
    .penalty-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .penalty-header {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .title-area h1 {
        color: #55734d;
        margin: 0;
        font-size: 32px;
    }

    .title-area p {
        color: #777;
        margin: 5px 0 0;
        font-size: 14px;
    }

    .search-wrap {
        position: relative;
    }

    .search-wrap span {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #777;
    }

    .search-input {
        width: 340px;
        padding: 11px 15px 11px 38px;
        border: 1px solid #d08b45;
        border-radius: 25px;
        outline: none;
    }

    .summary-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: #fff8ef;
        border: 1px solid #d08b45;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 3px 4px 8px rgba(0,0,0,.12);
        text-align: center;
    }

    .summary-card h4 {
        margin: 0;
        color: #d9a060;
        text-transform: uppercase;
        font-size: 12px;
    }

    .summary-card h2 {
        margin: 10px 0 0;
        color: #55734d;
        font-size: 34px;
    }

    .summary-card .red {
        color: #d62828;
    }

    .penalty-box {
        background: #fff8ef;
        border: 1px solid #d08b45;
        border-radius: 18px;
        padding: 18px;
        overflow-x: auto;
    }

    .penalty-table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
    }

    .penalty-table th {
        color: #31552c;
        background: transparent;
        border: none;
        border-bottom: 2px solid #b58a5b;
        padding: 14px;
        text-align: center;
        font-size: 15px;
    }

    .penalty-table td {
        border: none;
        border-bottom: 1px solid #ead7c0;
        padding: 18px 14px;
        text-align: center;
        vertical-align: middle;
        font-size: 15px;
    }

    .book-title {
        font-weight: bold;
        color: #111;
    }

    .amount {
        font-weight: bold;
        color: #55734d;
    }

    .status-paid {
        background: #dff5dc;
        color: #276b33;
        padding: 7px 18px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .status-unpaid {
        background: #ffd7d7;
        color: #d62828;
        padding: 7px 18px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .empty-row {
        text-align: center;
        padding: 30px;
        color: #777;
        font-weight: bold;
    }

    @media(max-width: 850px) {
        .summary-row {
            grid-template-columns: 1fr;
        }

        .search-input {
            width: 100%;
        }

        .search-wrap {
            width: 100%;
        }
    }
</style>

<div class="penalty-page">

    <div class="penalty-header">
        <div class="title-area">
            <h1>My Penalties</h1>
            <p>Track your unpaid and paid library penalties.</p>
        </div>

        <div class="search-wrap">
            <span>🔍</span>
            <input
                type="text"
                id="penaltySearch"
                class="search-input"
                placeholder="Search by book or reason"
                onkeyup="searchPenalties()"
            >
        </div>
    </div>

    @php
        $unpaidCount = $penalties->where('status', 'unpaid')->count();
        $paidCount = $penalties->where('status', 'paid')->count();
    @endphp

    <div class="summary-row">
        <div class="summary-card">
            <h4>Total Unpaid</h4>
            <h2 class="{{ ($totalPenalty ?? 0) > 0 ? 'red' : '' }}">
                ₱{{ number_format($totalPenalty ?? 0, 2) }}
            </h2>
        </div>

        <div class="summary-card">
            <h4>Unpaid Penalties</h4>
            <h2 class="{{ $unpaidCount > 0 ? 'red' : '' }}">
                {{ $unpaidCount }}
            </h2>
        </div>

        <div class="summary-card">
            <h4>Paid Penalties</h4>
            <h2>
                {{ $paidCount }}
            </h2>
        </div>
    </div>

    <div class="penalty-box">
        <table class="penalty-table" id="penaltyTable">
            <tr>
                <th>Book Title</th>
                <th>Reason</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>

            @forelse($penalties as $penalty)
                <tr>
                    <td class="book-title">{{ $penalty->title }}</td>
                    <td>{{ $penalty->reason ?? 'Late return' }}</td>
                    <td class="amount">₱{{ number_format($penalty->amount, 2) }}</td>
                    <td>
                        @if($penalty->status == 'paid')
                            <span class="status-paid">Paid</span>
                        @else
                            <span class="status-unpaid">Unpaid</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-row">
                        No penalties found.
                    </td>
                </tr>
            @endforelse
        </table>
    </div>

</div>

<script>
    function searchPenalties() {
        let input = document.getElementById('penaltySearch').value.toLowerCase();
        let table = document.getElementById('penaltyTable');
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            let bookCell = rows[i].getElementsByTagName('td')[0];
            let reasonCell = rows[i].getElementsByTagName('td')[1];

            if (bookCell && reasonCell) {
                let text = (bookCell.textContent + ' ' + reasonCell.textContent).toLowerCase();
                rows[i].style.display = text.includes(input) ? '' : 'none';
            }
        }
    }
</script>

@endsection