@extends('layouts.admin')

@section('content')

<style>
    .profile-title {
        color: #55734d;
        font-size: 28px;
        margin-bottom: 30px;
    }

    .profile-card {
        background: #fff1e6;
        border: 1px solid #d9a060;
        border-radius: 10px;
        padding: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .profile-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .avatar {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #d9a060;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        font-weight: bold;
    }

    .profile-name {
        font-size: 24px;
        font-weight: bold;
    }

    .profile-id {
        font-size: 12px;
        color: #333;
        margin-top: 4px;
    }

    .edit-btn {
        background: #55734d;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 20px;
        font-weight: bold;
        cursor: pointer;
    }

    .info-card {
        background: #fff1e6;
        border: 1px solid #d9a060;
        border-radius: 10px;
        padding: 25px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        border-bottom: 2px solid #d9a060;
        padding: 14px 0;
        font-size: 14px;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: bold;
    }
</style>

<h1 class="profile-title">My Profile</h1>

<div class="profile-card">
    <div class="profile-left">
        <div class="avatar">
            {{ strtoupper(substr($admin->name ?? 'Admin', 0, 1)) }}{{ strtoupper(substr($admin->name ?? 'User', 1, 1)) }}
        </div>

        <div>
            <div class="profile-name">
                {{ $admin->name ?? 'Admin User' }}
            </div>

            <div class="profile-id">
                Admin ID: {{ $admin->id ?? 'N/A' }}
            </div>
        </div>
    </div>

    <button class="edit-btn">✎ Edit</button>
</div>

<div class="info-card">
    <div class="info-row">
        <div class="info-label">Email</div>
        <div>{{ $admin->email ?? 'admin@email.com' }}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Phone</div>
        <div>+63 9264154116</div>
    </div>

    <div class="info-row">
        <div class="info-label">Department</div>
        <div>Department of Library Resources</div>
    </div>

    <div class="info-row">
        <div class="info-label">Member since</div>
        <div>{{ isset($admin->created_at) ? date('F Y', strtotime($admin->created_at)) : 'April 2019' }}</div>
    </div>
</div>

@endsection