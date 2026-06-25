@extends('layouts.admin')

@section('content')

<style>
    .request-page { padding: 10px 0; }

    .top-tabs {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
    }

    .tab-btn {
        background: #d9a060;
        color: white;
        border: none;
        padding: 12px 18px;
        border-radius: 7px;
        font-weight: bold;
        cursor: pointer;
    }

    .tab-btn.active { background: #8b541a; }

    .search-box {
        flex: 1;
        max-width: 520px;
        padding: 10px 18px;
        border: 1px solid #111;
        border-radius: 25px;
        font-style: italic;
    }

    .tab-content { display: none; }
    .tab-content.active { display: block; }

    .request-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d08b45;
        background: white;
    }

    .request-table th {
        color: #31552c;
        background: #fffdf9;
        border: 1px solid #d08b45;
        padding: 14px;
        text-align: center;
    }

    .request-table td {
        border: 1px solid #d08b45;
        padding: 18px;
        text-align: center;
        font-size: 15px;
        vertical-align: top;
    }

    .btn-approve {
        background: #e9ffe4;
        border: 1px solid #55734d;
        padding: 8px 16px;
        border-radius: 3px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-reject {
        background: #ffd5d2;
        border: 1px solid #9b3930;
        padding: 8px 16px;
        border-radius: 3px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-confirm {
        background: #e9ffe4;
        border: 1px solid #55734d;
        padding: 6px 13px;
        border-radius: 3px;
        font-weight: bold;
        font-size: 11px;
        cursor: pointer;
    }

    .btn-save {
        background: #ffb6aa;
        border: 1px solid #8f4b45;
        padding: 8px 12px;
        font-weight: bold;
        cursor: pointer;
        border-radius: 3px;
    }

    .btn-skip {
        background: #ffe9b8;
        border: 1px solid #9b7b30;
        padding: 8px 16px;
        border-radius: 3px;
        font-weight: bold;
        cursor: pointer;
    }

    .action-form {
        display: inline-block;
        margin: 3px;
    }

    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .success { background: #e5ffe8; color: #276b33; }
    .error { background: #ffe2e2; color: #a33; }

    .queue-status { font-weight: bold; }
    .status-ready { color: #276b33; font-weight: bold; }
    .status-pending { color: #9b7b30; font-weight: bold; }
    .status-other { color: #555; font-weight: bold; }

    .flag-box {
        display: none;
        margin-top: 10px;
        padding: 12px;
        border: 1px solid #d08b45;
        background: #fff8ef;
        border-radius: 8px;
    }

    .flag-box select,
    .flag-box input {
        padding: 8px;
        margin: 5px;
        border: 1px solid #999;
        border-radius: 5px;
        width: 170px;
    }
</style>

<div class="request-page">

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="top-tabs">
        <button type="button" class="tab-btn active" onclick="showTab('borrowTab', this)">
            Borrow & Return Requests
        </button>

        <button type="button" class="tab-btn" onclick="showTab('reservationTab', this)">
            Reservations
        </button>

        <input
            type="text"
            id="searchInput"
            class="search-box"
            placeholder="Search by requester's name"
            onkeyup="searchCurrentTable()"
        >
    </div>

    <div id="borrowTab" class="tab-content active">
        <table class="request-table" id="borrowTable">
            <tr>
                <th>Members</th>
                <th>Books</th>
                <th>Request Type</th>
                <th>Request Date</th>
                <th>Action</th>
            </tr>

            @forelse($requests as $request)
                <tr>
                    <td>{{ $request->member_name }}</td>
                    <td>{{ $request->book_title }}</td>

                    <td>
                        @if($request->status == 'pending_borrow')
                            <strong>Borrow<br>Request</strong>
                        @elseif($request->status == 'return_requested')
                            <strong>Return<br>Request</strong>
                        @else
                            {{ $request->status }}
                        @endif
                    </td>

                    <td>{{ $request->updated_at }}</td>

                    <td>
                        @if($request->status == 'pending_borrow')
                            <form method="POST" action="{{ route('admin.borrow.approve', $request->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-approve">Approve</button>
                            </form>

                            <form method="POST" action="{{ route('admin.borrow.reject', $request->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-reject">Reject</button>
                            </form>

                        @elseif($request->status == 'return_requested')
                            <form method="POST" action="{{ route('admin.return.confirm', $request->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-confirm">Confirm<br>Return</button>
                            </form>

                            <button type="button" class="btn-reject flag-toggle-btn" data-id="{{ $request->id }}">
                                Flag Issue
                            </button>

                            <div id="flagBox{{ $request->id }}" class="flag-box">
                                <form method="POST" action="{{ route('admin.return.flag', $request->id) }}">
                                    @csrf

                                    <select name="reason" required>
                                        <option value="">Select Issue</option>
                                        <option value="Damaged book">Damaged book</option>
                                        <option value="Lost book">Lost book</option>
                                        <option value="Missing pages">Missing pages</option>
                                        <option value="Broken book">Broken book</option>
                                        <option value="Other issue">Other issue</option>
                                    </select>

                                    <input
                                        type="number"
                                        name="amount"
                                        value="150"
                                        min="1"
                                        step="0.01"
                                        required
                                    >

                                    <button type="submit" class="btn-save" onclick="return confirm('Save this penalty?')">
                                        Save Penalty
                                    </button>
                                </form>
                            </div>
                        @else
                            No action
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No borrow or return requests yet.</td>
                </tr>
            @endforelse
        </table>
    </div>

    <div id="reservationTab" class="tab-content">
        <table class="request-table" id="reservationTable">
            <tr>
                <th>Reserved Book</th>
                <th>Reserved By</th>
                <th>Current Book<br>Status</th>
                <th>Queue Position</th>
                <th>Reservation<br>Status</th>
                <th>Action</th>
            </tr>

            @forelse($reservations as $index => $reservation)
                <tr>
                    <td>{{ $reservation->book_title }}</td>
                    <td>{{ $reservation->member_name }}</td>

                    <td class="queue-status">
                        @if($reservation->status == 'ready_to_borrow')
                            Reserved for Member
                        @elseif($reservation->available_copies > 0 && $reservation->status == 'pending')
                            Waiting in Queue
                        @else
                            Checked Out
                        @endif
                    </td>

                    <td>
    @php
        $sameBookReservations = $reservations
            ->where('book_id', $reservation->book_id)
            ->whereIn('status', ['ready_to_borrow', 'pending'])
            ->values();

        $position = $sameBookReservations->search(function ($item) use ($reservation) {
            return $item->id == $reservation->id;
        }) + 1;
    @endphp

    {{ $position }}{{ $position == 1 ? 'st' : ($position == 2 ? 'nd' : ($position == 3 ? 'rd' : 'th')) }} in line
</td>

                    <td>
                        @if($reservation->status == 'ready_to_borrow')
                            <span class="status-ready">Ready to Borrow</span>
                        @elseif($reservation->status == 'pending')
                            <span class="status-pending">Pending</span>
                        @else
                            <span class="status-other">{{ ucfirst($reservation->status) }}</span>
                        @endif
                    </td>

                    <td>
                        @if($reservation->status == 'pending')
                            <form method="POST" action="{{ route('admin.reservations.reject', $reservation->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-reject" onclick="return confirm('Cancel this reservation?')">
                                    Cancel
                                </button>
                            </form>

                        @elseif($reservation->status == 'ready_to_borrow')
                            <form method="POST" action="{{ route('admin.reservations.claimed', $reservation->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-approve" onclick="return confirm('Mark this reservation as claimed?')">
                                    Claimed
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.reservations.skip', $reservation->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-skip" onclick="return confirm('Skip this member and move to next in line?')">
                                    Skip Queue
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.reservations.reject', $reservation->id) }}" class="action-form">
                                @csrf
                                <button type="submit" class="btn-reject" onclick="return confirm('Cancel this ready reservation and move to next in line?')">
                                    Cancel
                                </button>
                            </form>
                        @else
                            {{ ucfirst($reservation->status) }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No reservations yet.</td>
                </tr>
            @endforelse
        </table>
    </div>

</div>

<script>
    let currentTab = 'borrowTab';

    function showTab(tabId, button) {
        document.getElementById('borrowTab').classList.remove('active');
        document.getElementById('reservationTab').classList.remove('active');
        document.getElementById(tabId).classList.add('active');

        let buttons = document.querySelectorAll('.tab-btn');

        buttons.forEach(function(btn) {
            btn.classList.remove('active');
        });

        button.classList.add('active');
        currentTab = tabId;

        let search = document.getElementById('searchInput');

        if (tabId === 'reservationTab') {
            search.placeholder = "Search by reserver's name";
        } else {
            search.placeholder = "Search by requester's name";
        }

        search.value = '';
        searchCurrentTable();
    }

    function searchCurrentTable() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let tableId = currentTab === 'borrowTab' ? 'borrowTable' : 'reservationTable';
        let table = document.getElementById(tableId);
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            let memberCell;

            if (currentTab === 'borrowTab') {
                memberCell = rows[i].getElementsByTagName('td')[0];
            } else {
                memberCell = rows[i].getElementsByTagName('td')[1];
            }

            if (memberCell) {
                let text = memberCell.textContent.toLowerCase();
                rows[i].style.display = text.includes(input) ? '' : 'none';
            }
        }
    }

    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('flag-toggle-btn')) {
            let id = event.target.getAttribute('data-id');
            let box = document.getElementById('flagBox' + id);

            if (box) {
                box.style.display = box.style.display === 'block' ? 'none' : 'block';
            }
        }
    });
</script>

@endsection