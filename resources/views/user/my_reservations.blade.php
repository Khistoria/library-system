@extends('layouts.user')

@section('content')

<style>
    .reservation-page{
        max-width:1150px;
        margin:auto;
    }

    .reservation-header{
        display:flex;
        justify-content:space-between;
        align-items:end;
        margin-bottom:18px;
        flex-wrap:wrap;
        gap:15px;
    }

    .title-area h1{
        margin:0;
        color:#55734d;
        font-size:32px;
    }

    .title-area p{
        margin:5px 0 0;
        color:#777;
        font-size:14px;
    }

    .search-box{
        position:relative;
    }

    .search-box span{
        position:absolute;
        left:14px;
        top:50%;
        transform:translateY(-50%);
        color:#888;
    }

    .search-box input{
        width:330px;
        padding:11px 15px 11px 38px;
        border:1px solid #d08b45;
        border-radius:25px;
        outline:none;
    }

    .alert{
        padding:12px;
        margin-bottom:15px;
        border-radius:8px;
        font-weight:bold;
    }

    .success{
        background:#e5ffe8;
        color:#276b33;
    }

    .error{
        background:#ffe2e2;
        color:#a33;
    }

    .reservation-box{
        background:#fff8ef;
        border:1px solid #d08b45;
        border-radius:20px;
        padding:20px;
        overflow-x:auto;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th{
        border:none;
        border-bottom:2px solid #b58a5b;
        color:#31552c;
        padding:14px;
        text-align:center;
    }

    td{
        border:none;
        border-bottom:1px solid #ead7c0;
        padding:22px 15px;
        text-align:center;
        vertical-align:middle;
    }

    .title{
        font-weight:bold;
        font-size:17px;
    }

    .details{
        line-height:1.7;
        color:#55734d;
        font-weight:bold;
    }

    .status{
        display:inline-block;
        padding:7px 20px;
        border-radius:20px;
        font-weight:bold;
        color:white;
    }

    .pending{
        background:#a8c99f;
    }

    .ready{
        background:#55734d;
    }

    .borrow-btn{
        background:#d9a060;
        color:white;
        border:none;
        padding:10px 18px;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
    }

    .cancel-btn{
        background:#ff3434;
        color:white;
        border:none;
        padding:10px 18px;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
    }

    .action-form{
        display:inline-block;
        margin:3px;
    }

    .info-box{
        margin-top:25px;
        background:#b7c2ae;
        border-radius:22px;
        padding:18px 25px;
        display:flex;
        align-items:center;
        gap:18px;
        color:#111;
        font-size:18px;
    }

    .info-icon{
        font-size:34px;
    }
</style>

<div class="reservation-page">

<div class="reservation-header">

<div class="title-area">
<h1>My Reservations</h1>
<p>Books you've reserved and are waiting to pick up.</p>
</div>

<div class="search-box">
<span>🔍</span>

<input
type="text"
id="searchReservation"
placeholder="Search by title"
onkeyup="searchReservation()">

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

<div class="reservation-box">

<table id="reservationTable">

<tr>
<th>Title</th>
<th>Details</th>
<th>Status</th>
<th>Action</th>
</tr>

@forelse($reservations as $reservation)

<tr>

<td class="title">
{{ $reservation->title }}
</td>

<td class="details">

Reserved:
{{ date('F d, Y',strtotime($reservation->reservation_date)) }}

@if($reservation->status=='ready_to_borrow')

<br>

Pick up now

@endif

</td>

<td>

@if($reservation->status=='ready_to_borrow')

<span class="status ready">
Ready
</span>

@else

<span class="status pending">
Pending
</span>

@endif

</td>

<td>

@if($reservation->status=='ready_to_borrow')

<form method="POST"
action="{{ route('user.borrow.request',$reservation->book_id) }}"
class="action-form">

@csrf

<button class="borrow-btn">
Borrow
</button>

</form>

@endif

<form method="POST"
action="{{ route('user.reservations.cancel',$reservation->id) }}"
class="action-form">

@csrf

<button
class="cancel-btn"
onclick="return confirm('Cancel reservation?')">

Cancel

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="4">

No reservations found.

</td>

</tr>

@endforelse

</table>

</div>

<div class="info-box">

<div class="info-icon">
ℹ️
</div>

<div>
Reserved books must be picked up within <b>3 days</b>.
Unclaimed reservations will automatically cancel.
</div>

</div>

</div>

<script>

function searchReservation(){

let input=document.getElementById('searchReservation').value.toLowerCase();

let table=document.getElementById('reservationTable');

let rows=table.getElementsByTagName('tr');

for(let i=1;i<rows.length;i++){

let title=rows[i].getElementsByTagName('td')[0];

if(title){

let txt=title.textContent.toLowerCase();

rows[i].style.display=txt.includes(input)?'':'none';

}

}

}

</script>

@endsection