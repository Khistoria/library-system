@extends('layouts.user')

@section('content')

<style>
    .borrowed-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .borrowed-header {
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
        width: 360px;
        padding: 11px 15px 11px 38px;
        border: 1px solid #d08b45;
        border-radius: 25px;
        outline: none;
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

    .borrowed-box {
        background: #fff8ef;
        border: 1px solid #d08b45;
        border-radius: 18px;
        padding: 18px;
        overflow-x: auto;
    }

    .borrowed-table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
    }

    .borrowed-table th {
        color: #31552c;
        background: transparent;
        border: none;
        border-bottom: 2px solid #b58a5b;
        padding: 14px;
        text-align: center;
        font-size: 15px;
    }

    .borrowed-table td {
        border: none;
        border-bottom: 1px solid #ead7c0;
        padding: 22px 14px;
        text-align: center;
        vertical-align: middle;
        font-size: 15px;
    }

    .book-title {
        font-weight: bold;
        color: #111;
    }

    .due-text {
        color: #111;
        margin-bottom: 6px;
    }

    .badge-on-time {
        background: #dff5dc;
        color: #55734d;
        padding: 6px 18px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .badge-overdue {
        background: #ffd7d7;
        color: #d62828;
        padding: 6px 18px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .badge-waiting {
        background: #fff0cc;
        color: #9b7b30;
        padding: 6px 18px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .btn-return {
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        min-width: 100px;
    }

    .btn-return.on-time {
        background: #d9a060;
    }

    .btn-return.overdue {
        background: #ff2f2f;
    }

    .btn-return:hover {
        opacity: .9;
    }

    .muted-action {
        color: #777;
        font-size: 13px;
        font-weight: bold;
    }

    .empty-row {
        text-align: center;
        padding: 30px;
        color: #777;
        font-weight: bold;
    }


.filter-select {
    padding: 11px 15px;
    border: 1px solid #d08b45;
    border-radius: 25px;
    outline: none;
    background: white;
    color: #55734d;
    font-weight: bold;
}

    @media(max-width: 850px) {
        .search-input {
            width: 100%;
        }

        .borrowed-header {
            align-items: start;
        }

        .search-wrap {
            width: 100%;
        }
    }

</style>

<div class="borrowed-page">

    <div class="borrowed-header">
        <div class="title-area">
            <h1>My Borrowed Books</h1>
            <p>Books you are currently borrowing.</p>
        </div>

        <div class="search-wrap">
            <span>🔍</span>
           <input
    type="text"
    id="borrowSearch"
    class="search-input"
    placeholder="Search by title"
    onkeyup="searchBorrowedBooks()"
>

<select id="statusFilter" class="filter-select" onchange="searchBorrowedBooks()">
    <option value="all">All Status</option>
    <option value="on_time">Borrowed / On Time</option>
    <option value="pending_borrow">Pending Approval</option>
    <option value="return_requested">Return Requested</option>
    <option value="returned">Returned</option>
    <option value="rejected">Rejected</option>
    <option value="issue_flagged">Issue Flagged</option>
</select>
        </div>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="borrowed-box">
        <table class="borrowed-table" id="borrowedTable">
            <tr>
                <th>Title</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            @forelse($borrows as $borrow)
                @php
                    $isOverdue = $borrow->due_date
                        && $borrow->status == 'borrowed'
                        && strtotime(now()->toDateString()) > strtotime($borrow->due_date);
                @endphp

                <tr>
                    <td class="book-title">
                        {{ $borrow->title }}
                    </td>

                    <td>
                        @if($borrow->due_date)
                            <div class="due-text">
                                Due: {{ date('F d, Y', strtotime($borrow->due_date)) }}
                            </div>

                            @if($isOverdue)
                                <span class="badge-overdue">Overdue</span>
                            @else
                                <span class="badge-on-time">On time</span>
                            @endif
                        @else
                            <span class="badge-waiting">Waiting Approval</span>
                        @endif
                    </td>

                    <td>
                        @if($borrow->status == 'borrowed')
                            @if($isOverdue)
                                <span class="badge-overdue">Overdue</span>
                            @else
                                <span class="badge-on-time">On time</span>
                            @endif
                        @elseif($borrow->status == 'return_requested')
                            <span class="badge-waiting">Return Requested</span>
                        @elseif($borrow->status == 'pending_borrow')
                            <span class="badge-waiting">Pending Approval</span>
                        @else
                            <span class="badge-waiting">{{ ucwords(str_replace('_', ' ', $borrow->status)) }}</span>
                        @endif
                    </td>

                    <td>
                        @if($borrow->status == 'borrowed')
                            <form method="POST" action="{{ route('user.return.request', $borrow->id) }}">
                                @csrf

                                <button
                                    type="submit"
                                    class="btn-return {{ $isOverdue ? 'overdue' : 'on-time' }}"
                                    onclick="return confirm('Submit return request for this book?')"
                                >
                                    Return
                                </button>
                            </form>
                        @elseif($borrow->status == 'return_requested')
                            <span class="muted-action">Waiting for admin</span>
                        @else
                            <span class="muted-action">No action</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-row">
                        No borrowed books found.
                    </td>
                </tr>
            @endforelse
        </table>
    </div>

</div>
<script>
    function searchBorrowedBooks() {
        let searchInput = document.getElementById('borrowSearch').value.toLowerCase();
        let statusFilter = document.getElementById('statusFilter').value.toLowerCase();
        let table = document.getElementById('borrowedTable');
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            let titleCell = rows[i].getElementsByTagName('td')[0];
            let statusCell = rows[i].getElementsByTagName('td')[2];

            if (titleCell && statusCell) {
                let titleText = titleCell.textContent.toLowerCase();
                let statusText = statusCell.textContent.toLowerCase().trim().replaceAll(' ', '_');

                let matchesSearch = titleText.includes(searchInput);
                let matchesStatus = statusFilter === 'all' || statusText.includes(statusFilter);

                rows[i].style.display = matchesSearch && matchesStatus ? '' : 'none';
            }
        }
    }
</script>

@endsection