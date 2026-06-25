@extends('layouts.user')

@section('content')

<style>
    .profile-container{
        max-width:900px;
        margin:auto;
    }

    .page-title{
        color:#55734d;
        font-size:38px;
        font-weight:bold;
        margin-bottom:25px;
    }

    .profile-card{
        background:#fff8ef;
        border:1px solid #d08b45;
        border-radius:18px;
        padding:22px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    }

    .profile-info{
        display:flex;
        align-items:center;
        gap:20px;
    }

    .avatar{
        width:72px;
        height:72px;
        border-radius:50%;
        background:#d9a060;
        color:white;
        font-size:30px;
        font-weight:bold;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .profile-name{
        font-size:32px;
        font-weight:bold;
        color:#2f4d2e;
    }

    .member-id{
        color:#666;
        margin-top:5px;
    }

    .btn-edit{
        background:#55734d;
        color:white;
        border:none;
        padding:12px 28px;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
    }

    .btn-edit:hover{
        background:#476241;
    }

    .details-card{
        background:#fff8ef;
        border:1px solid #d08b45;
        border-radius:18px;
        padding:10px 0;
    }

    .detail-row{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:18px 28px;
        border-bottom:1px solid #e5bb86;
    }

    .detail-row:last-child{
        border-bottom:none;
    }

    .detail-title{
        color:#31552c;
        font-weight:bold;
        width:220px;
    }

    .detail-value{
        color:#222;
        text-align:right;
        flex:1;
    }

    .edit-form{
        display:none;
        margin-top:20px;
        background:#fff8ef;
        border:1px solid #d08b45;
        border-radius:18px;
        padding:25px;
    }

    .form-group{
        margin-bottom:18px;
    }

    .form-group label{
        display:block;
        font-weight:bold;
        color:#55734d;
        margin-bottom:6px;
    }

    .form-group input{
        width:100%;
        padding:10px;
        border:1px solid #bbb;
        border-radius:8px;
    }

    .btn-save{
        background:#a8c99f;
        border:none;
        padding:10px 24px;
        font-weight:bold;
        border-radius:8px;
        cursor:pointer;
    }

    .btn-cancel{
        background:#f3b2b2;
        border:none;
        padding:10px 24px;
        font-weight:bold;
        border-radius:8px;
        cursor:pointer;
        margin-left:10px;
    }
</style>

<div class="profile-container">

    <div class="page-title">
        My Profile
    </div>

    <div class="profile-card">

        <div class="profile-info">

            <div class="avatar">
                {{ strtoupper(substr($user->name,0,1)) }}{{ strtoupper(substr(explode(' ',$user->name)[1] ?? '',0,1)) }}
            </div>

            <div>

                <div class="profile-name">
                    {{ $user->name }}
                </div>

                <div class="member-id">
                    Member ID :
                    {{ $user->id }}
                </div>

            </div>

        </div>

        <button class="btn-edit" onclick="toggleEdit()">
            ✏ Edit
        </button>

    </div>

    <div class="details-card">

        <div class="detail-row">
            <div class="detail-title">Email</div>
            <div class="detail-value">{{ $user->email }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-title">Phone</div>
            <div class="detail-value">
                {{ $user->phone ?? 'Not Set' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-title">Age</div>
            <div class="detail-value">
                {{ $user->age ?? 'Not Set' }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-title">Account Status</div>
            <div class="detail-value">
                {{ $user->account_status }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-title">Joined</div>
            <div class="detail-value">
                {{ \Carbon\Carbon::parse($user->created_at)->format('F d, Y') }}
            </div>
        </div>

    </div>

    <div class="edit-form" id="editForm">

        <form method="POST" action="{{ route('user.profile.update') }}">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ $user->name }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ $user->email }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input
                    type="text"
                    name="phone"
                    value="{{ $user->phone }}"
                >
            </div>

            <div class="form-group">
                <label>Age</label>
                <input
                    type="number"
                    name="age"
                    value="{{ $user->age }}"
                >
            </div>

            <button class="btn-save">
                Save Changes
            </button>

            <button
                type="button"
                class="btn-cancel"
                onclick="toggleEdit()">
                Cancel
            </button>

        </form>

    </div>

</div>

<script>

function toggleEdit(){

    let form=document.getElementById("editForm");

    if(form.style.display=="block"){
        form.style.display="none";
    }else{
        form.style.display="block";
    }

}

</script>

@endsection