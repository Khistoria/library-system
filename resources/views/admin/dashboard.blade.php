@extends('layouts.admin')

@section('content')

<style>
    .summary-label {
        display: inline-block;
        background: #8b541a;
        color: white;
        padding: 7px 12px;
        border-radius: 5px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: #f8f8f8;
        border: 1px solid #a8c99f;
        border-radius: 18px;
        padding: 20px;
        text-align: center;
        box-shadow: 4px 5px 8px rgba(0,0,0,.18);
    }

    .summary-card h4 {
        color: #d9a060;
        font-size: 13px;
        margin: 0 0 10px;
        text-transform: uppercase;
    }

    .summary-card h2 {
        color: #55734d;
        font-size: 38px;
        margin: 0;
    }

    .logs-title {
        display: inline-block;
        background: #8b541a;
        color: white;
        padding: 7px 12px;
        border-radius: 5px;
        font-weight: bold;
        margin: 15px 0;
    }

    .logs-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
    }

    .log-box {
        border-radius: 16px 16px 0 0;
        overflow: hidden;
        border: 1px solid #55734d;
    }

    .log-header {
        background: #55734d;
        color: white;
        text-align: center;
        padding: 12px;
        font-weight: bold;
        font-size: 18px;
    }

    .log-row {
        padding: 12px;
        border-bottom: 1px solid #9aad90;
        font-size: 14px;
        background: #f9fbf8;
    }

    .empty-log {
        padding: 15px;
        color: #777;
        text-align: center;
        background: #f9fbf8;
    }

    .request-type {
        font-weight: bold;
        color: #55734d;
    }

    @media(max-width: 900px) {
        .summary-cards,
        .logs-wrapper {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="summary-label">
    Summary
</div>

<div class="summary-cards">

    <div class="summary-card">
        <h4>Borrowed Books</h4>
        <h2>{{ $borrowedBooks ?? 0 }}</h2>
    </div>

    <div class="summary-card">
        <h4>Active Members</h4>
        <h2>{{ $activeMembers ?? 0 }}</h2>
    </div>

    <div class="summary-card">
        <h4>Pending Request</h4>
        <h2>{{ $pendingRequests ?? 0 }}</h2>
    </div>

    <div class="summary-card">
        <h4>Overdue Books</h4>
        <h2>{{ $overdueBooks ?? 0 }}</h2>
    </div>

</div>

<div class="logs-title">
    Recent Logs
</div>

<div class="logs-wrapper">

    <div class="log-box">
        <div class="log-header">ACTIVITY LOGS</div>

        @forelse($activityLogs as $log)
            <div class="log-row">
                {{ $log->activity }}
                <br>
                <small>{{ $log->created_at }}</small>
            </div>
        @empty
            <div class="empty-log">
                No activity logs yet.
            </div>
        @endforelse
    </div>

    <div class="log-box">
        <div class="log-header">REQUEST LOGS</div>

        @forelse($requestLogs as $request)
            <div class="log-row">
                <span class="request-type">
                    {{ $request->request_type }}
                </span>
                <br>

                @if($request->request_type == 'Borrow Request')
                    {{ $request->member_name }} requested to borrow
                    "<strong>{{ $request->book_title }}</strong>"

                @elseif($request->request_type == 'Return Request')
                    {{ $request->member_name }} requested to return
                    "<strong>{{ $request->book_title }}</strong>"

                @elseif($request->request_type == 'Reservation Request')
                    {{ $request->member_name }} requested reservation for
                    "<strong>{{ $request->book_title }}</strong>"
                @endif

                <br>
                <small>Status: {{ $request->status }} | {{ $request->request_date }}</small>
            </div>
        @empty
            <div class="empty-log">
                No request logs yet.
            </div>
        @endforelse
    </div>

</div>

@endsection