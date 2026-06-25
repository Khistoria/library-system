@extends('layouts.user')

@section('content')

<style>
    .catalog-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .catalog-header {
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

    .filter-form {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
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
        width: 330px;
        padding: 11px 15px 11px 38px;
        border: 1px solid #55734d;
        border-radius: 25px;
        outline: none;
    }

    .category-select {
        width: 190px;
        padding: 11px 15px;
        border: 1px solid #55734d;
        border-radius: 8px;
        background: white;
        font-weight: bold;
        color: #55734d;
    }

    .btn-search {
        background: #a8c99f;
        border: 1px solid #55734d;
        padding: 10px 18px;
        border-radius: 8px;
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

    .catalog-box {
        background: #fff8ef;
        border: 1px solid #d08b45;
        border-radius: 18px;
        padding: 18px;
        overflow-x: auto;
    }

    .book-table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
    }

    .book-table th {
        color: #31552c;
        background: transparent;
        border: none;
        border-bottom: 1px solid #ccc;
        padding: 14px;
        text-align: center;
        font-size: 14px;
    }

    .book-table td {
        border: none;
        border-bottom: 1px solid #ead7c0;
        padding: 18px 14px;
        text-align: center;
        vertical-align: middle;
        font-size: 14px;
    }

    .book-title {
        font-weight: bold;
        color: #111;
    }

    .stock-green {
        color: #55734d;
        font-weight: bold;
    }

    .stock-red {
        color: red;
        font-weight: bold;
    }

    .borrow-btn {
        background: #a8c99f;
        border: 1px solid #55734d;
        color: white;
        padding: 8px 18px;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
        min-width: 95px;
    }

    .reserve-btn {
        background: #d9a060;
        border: 1px solid #8b541a;
        color: white;
        padding: 8px 18px;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
        min-width: 95px;
    }

    .disabled-btn {
        background: #ccc;
        border: 1px solid #999;
        color: #555;
        padding: 8px 18px;
        border-radius: 5px;
        font-weight: bold;
        cursor: not-allowed;
        min-width: 95px;
    }

    .borrow-btn:hover {
        background: #93bb88;
    }

    .reserve-btn:hover {
        background: #c58c48;
    }

    .status-note {
        font-size: 12px;
        color: #777;
        margin-top: 4px;
    }

    .empty-row {
        text-align: center;
        padding: 30px;
        color: #777;
        font-weight: bold;
    }

    @media(max-width: 850px) {
        .catalog-header {
            align-items: start;
        }

        .filter-form {
            width: 100%;
        }

        .search-input,
        .category-select {
            width: 100%;
        }
    }
</style>

<div class="catalog-page">

    <div class="catalog-header">
        <div class="title-area">
            <h1>Browse Books</h1>
            <p>Discover and borrow from our collection.</p>
        </div>

        <form method="GET" action="{{ route('user.catalog') }}" class="filter-form">
            <div class="search-wrap">
                <span>🔍</span>
                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Search by title, author, category..."
                    value="{{ request('search') }}"
                >
            </div>

            <select name="category_id" class="category-select">
                <option value="">All Categories</option>

                @if(isset($categories))
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                @endif
            </select>

            <button type="submit" class="btn-search">Search</button>
        </form>
    </div>

    @if(isset($user) && $user->account_status == 'Suspended')
        <div class="alert error">
            Your account is suspended. You cannot borrow or reserve books.
        </div>
    @endif

    @if(isset($user) && $user->account_status == 'Deactivated')
        <div class="alert error">
            Your account is deactivated. Please contact the library administrator.
        </div>
    @endif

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

    <div class="catalog-box">
        <table class="book-table">
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Categories</th>
                <th>Available</th>
                <th>Action</th>
            </tr>

            @forelse($books as $book)
                <tr>
                    <td class="book-title">{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category_name ?? 'Uncategorized' }}</td>

                    <td>
                        @if($book->available_copies > 0)
                            <span class="stock-green">
                                {{ $book->available_copies }}/{{ $book->total_copies }}
                            </span>
                        @else
                            <span class="stock-red">
                                {{ $book->available_copies }}/{{ $book->total_copies }}
                            </span>
                        @endif

                        @if($book->status == 'reserved')
                            <div class="status-note">Reserved Queue</div>
                        @endif
                    </td>

                    <td>
                        @if(isset($user) && in_array($user->account_status, ['Suspended', 'Deactivated']))
                            <button type="button" class="disabled-btn" disabled>
                                Blocked
                            </button>

                        @elseif($book->status == 'reserved')
                            <form method="POST" action="{{ route('user.borrow.request', $book->id) }}">
                                @csrf
                                <button type="submit" class="borrow-btn">
                                    Borrow
                                </button>
                            </form>

                        @elseif($book->available_copies > 0)
                            <form method="POST" action="{{ route('user.borrow.request', $book->id) }}">
                                @csrf
                                <button type="submit" class="borrow-btn">
                                    Borrow
                                </button>
                            </form>

                        @else
                            <form method="POST" action="{{ route('user.reserve.book', $book->id) }}">
                                @csrf
                                <button type="submit" class="reserve-btn">
                                    Request
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-row">
                        No books found.
                    </td>
                </tr>
            @endforelse
        </table>
    </div>

</div>

@endsection