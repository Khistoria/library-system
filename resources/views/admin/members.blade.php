@extends('layouts.admin')

@section('content')

<style>
    .members-box {
        border: 1px solid #d08b45;
        background: #fffdf9;
        padding: 14px;
        border-radius: 6px;
    }

    .toolbar {
        display: flex;
        gap: 14px;
        align-items: center;
        margin-bottom: 12px;
    }

    .search-input {
        flex: 1;
        border: 1px solid #333;
        border-radius: 22px;
        padding: 10px 16px;
        font-style: italic;
        background: white;
    }

    .btn-green {
        background: #a8c99f;
        border: 1px solid #55734d;
        color: #31552c;
        padding: 9px 18px;
        border-radius: 4px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
    }

    .btn-brown {
        background: #d9a060;
        border: 1px solid #8b541a;
        color: white;
        padding: 9px 18px;
        border-radius: 4px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-edit {
        background: #c9f5bd;
        border: 1px solid #55734d;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
        font-weight: bold;
    }

    .btn-deactivate {
        background: #ffd5d2;
        border: 1px solid #9b3930;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
        font-weight: bold;
    }

    .member-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #55734d;
        color: white;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
        margin-right: 10px;
    }

    .member-name {
        display: flex;
        align-items: center;
    }

    .status-active {
        color: green;
        font-weight: bold;
    }

    .status-suspended {
        color: #b36b00;
        font-weight: bold;
    }

    .status-deactivated {
        color: red;
        font-weight: bold;
    }

    .form-box {
        background: #fff1e6;
        border: 1px solid #d08b45;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        display: none;
    }

    .form-box input,
    .form-box select {
        margin: 5px;
        padding: 9px;
        width: 230px;
    }

    .edit-row {
        background: #fff1e6;
        display: none;
    }

    .footer-info {
        color: #d08b45;
        padding: 14px;
        font-size: 16px;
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

    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
</style>

@if(session('success'))
    <div class="alert success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="members-box">

    <form method="GET" action="{{ route('admin.members') }}" class="toolbar">
        <input
            type="text"
            name="search"
            class="search-input"
            placeholder="🔍 Search by name, ID, or email"
            value="{{ request('search') }}"
        >

        @if(request('status') == 'Deactivated')
            <a href="{{ route('admin.members') }}" class="btn-brown">
                Active Accounts
            </a>
        @else
            <a href="{{ route('admin.members', ['status' => 'Deactivated']) }}" class="btn-green">
                Deactivated Accounts
            </a>
        @endif

        <button type="button" class="btn-green" onclick="toggleRegisterForm()">
            Register Member
        </button>

        <button type="submit" class="btn-brown">
            Search
        </button>
    </form>

    <div id="registerForm" class="form-box">
        <h3>Register Member</h3>

        <form method="POST" action="{{ route('admin.members.store') }}">
            @csrf

            <input type="text" name="name" placeholder="Full name" required>
            <input type="email" name="email" placeholder="Email address" required>

            <button type="submit" class="btn-green">
                Save Member
            </button>
        </form>

        <small>Default password will be: <strong>password123</strong></small>
    </div>

    <table>
        <tr>
            <th>Members</th>
            <th>ID</th>
            <th>Email</th>
            <th>Books Borrowed</th>
            <th>Account Status</th>
            <th>Action</th>
        </tr>

        @foreach($members as $member)
            @php
                $words = explode(' ', $member->name);
                $initials = '';

                foreach ($words as $word) {
                    if ($word != '') {
                        $initials .= strtoupper(substr($word, 0, 1));
                    }

                    if (strlen($initials) >= 2) {
                        break;
                    }
                }
            @endphp

            <tr>
                <td>
                    <div class="member-name">
                        <span class="member-avatar">{{ $initials }}</span>
                        {{ $member->name }}
                    </div>
                </td>

                <td>
                    MEM-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
                </td>

                <td>{{ $member->email }}</td>

                <td>{{ $member->books_borrowed }}</td>

                <td>
                    @if($member->account_status == 'Active')
                        <span class="status-active">Active</span>
                    @elseif($member->account_status == 'Suspended')
                        <span class="status-suspended">Suspended</span>
                    @else
                        <span class="status-deactivated">Deactivated</span>
                    @endif
                </td>

                <td>
                    <div class="action-buttons">
                        <button class="btn-edit" onclick="toggleEditForm('{{ $member->id }}')">
                            ✎ Edit
                        </button>

                        @if($member->account_status == 'Deactivated')
                            <form method="POST" action="{{ route('admin.members.reactivate', $member->id) }}">
                                @csrf
                                <button type="submit" class="btn-green">
                                    Reactivate
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.members.deactivate', $member->id) }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="btn-deactivate"
                                    onclick="return confirm('Deactivate this member?')"
                                >
                                    🚫 Deactivate
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>

            <tr id="editForm{{ $member->id }}" class="edit-row">
                <td colspan="6">
                    <form method="POST" action="{{ route('admin.members.update', $member->id) }}">
                        @csrf

                        <input type="text" name="name" value="{{ $member->name }}" required>
                        <input type="email" name="email" value="{{ $member->email }}" required>

                        <select name="account_status" required>
                            <option value="Active" {{ $member->account_status == 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Suspended" {{ $member->account_status == 'Suspended' ? 'selected' : '' }}>
                                Suspended
                            </option>

                            <option value="Deactivated" {{ $member->account_status == 'Deactivated' ? 'selected' : '' }}>
                                Deactivated
                            </option>
                        </select>

                        <button type="submit" class="btn-green">
                            Update Member
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <div class="footer-info">
        Showing {{ $members->firstItem() ?? 0 }} to {{ $members->lastItem() ?? 0 }} of {{ $members->total() }} users
    </div>

    {{ $members->links() }}

</div>

<script>
    function toggleRegisterForm() {
        let form = document.getElementById('registerForm');

        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    function toggleEditForm(id) {
        let form = document.getElementById('editForm' + id);

        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'table-row';
        } else {
            form.style.display = 'none';
        }
    }
</script>

@endsection