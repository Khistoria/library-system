@extends('layouts.user')

@section('content')

<style>
    .dashboard-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .welcome {
        margin-bottom: 25px;
    }

    .welcome h1 {
        color: #55734d;
        margin: 0;
        font-size: 30px;
    }

    .welcome p {
        color: #777;
        margin-top: 6px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        border: 1px solid #9aad90;
        border-radius: 18px;
        padding: 24px;
        text-align: center;
        box-shadow: 4px 5px 8px rgba(0,0,0,.18);
    }

    .stat-card h4 {
        color: #d9a060;
        margin: 0;
        font-size: 12px;
        text-transform: uppercase;
    }

    .stat-card h2 {
        color: #55734d;
        font-size: 38px;
        margin: 12px 0 0;
    }

    .stat-card .red {
        color: #e15b5b;
    }

    .bottom-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 22px;
    }

    .panel {
        background: #fff4e8;
        border: 1px solid #d08b45;
        border-radius: 18px;
        padding: 22px;
    }

    .panel h3 {
        color: #55734d;
        margin-top: 0;
        text-align: center;
    }

    .chart-scroll {
        width: 100%;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .chart {
        height: 280px;
        min-width: 650px;
        display: flex;
        align-items: end;
        gap: 14px;
        border-left: 1px solid #e2c8aa;
        border-bottom: 1px solid #e2c8aa;
        padding: 20px 10px 0;
    }

    .bar-wrap {
        flex: 1;
        min-width: 42px;
        text-align: center;
        font-size: 12px;
        color: #55734d;
        font-weight: bold;
    }

    .bar {
        width: 100%;
        max-width: 35px;
        margin: 0 auto 8px;
        background: #55734d;
        border-radius: 4px 4px 0 0;
        min-height: 2px;
        position: relative;
    }

    .bar-count {
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        color: #55734d;
        font-size: 12px;
        font-weight: bold;
    }

    .penalty-box {
        background: #f7eadc;
        border: 1px solid #d8b98e;
        border-radius: 10px;
        padding: 18px;
        text-align: center;
        margin-bottom: 18px;
    }

    .penalty-box p {
        margin: 0;
        color: #55734d;
        font-size: 13px;
        font-weight: bold;
    }

    .penalty-box h1 {
        color: #7b8f75;
        margin: 12px 0 0;
        font-size: 34px;
    }

    .penalty-info {
        font-size: 13px;
        color: #55734d;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
    }

    .frontdesk-note {
        width: 100%;
        background: #fff8e6;
        color: #8b541a;
        border: 1px solid #d9a060;
        border-radius: 8px;
        padding: 12px;
        font-weight: bold;
        text-align: center;
        line-height: 1.5;
    }

    @media(max-width: 900px) {
        .stats,
        .bottom-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-page">

    <div class="welcome">
        <h1>
            Good Day, {{ $user->name ?? 'User' }}!
        </h1>
        <p>Here is your borrowing and reservation summary.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h4>Borrowed Books</h4>
            <h2>{{ $borrowedBooks ?? 0 }}</h2>
        </div>

        <div class="stat-card">
            <h4>Reserved Books</h4>
            <h2>{{ $reservedBooks ?? 0 }}</h2>
        </div>

        <div class="stat-card">
            <h4>Overdue Books</h4>
            <h2 class="red">{{ $overdueBooks ?? 0 }}</h2>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="panel">
            <h3>Monthly Borrowing Activity</h3>

            <div class="chart-scroll">
                <div class="chart">
                    @foreach($chartData as $data)
                        <div class="bar-wrap">
                           <div class="bar" data-height="{{ $data['height'] ?? 2 }}">
                                <span class="bar-count">{{ $data['total'] }}</span>
                            </div>
                            {{ $data['month'] }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="panel">
            <h3>Penalty Summary</h3>

            <div class="penalty-box">
                <p>Outstanding</p>
                <h1>₱{{ number_format($totalPenalty ?? 0, 2) }}</h1>
            </div>

            <div class="penalty-info">
                <span>Rate</span>
                <strong>₱/day</strong>
            </div>

            <div class="penalty-info">
                <span>Books affected</span>
                <strong>{{ $overdueBooks ?? 0 }}</strong>
            </div>

            <div class="frontdesk-note">
                Please pay your penalty at the
                <br>
                <strong>Library Front Desk.</strong>
            </div>
        </div>
    </div>

</div>

<script>
    document.querySelectorAll('.bar').forEach(function(bar) {
        bar.style.height = bar.dataset.height + 'px';
    });
</script>
@endsection