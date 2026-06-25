@extends('layouts.admin')

@section('content')

<style>
    .stats {
        display: flex;
        gap: 35px;
        justify-content: center;
        margin-bottom: 30px;
    }

    .stat-card {
        width: 240px;
        background: #f8f8f8;
        border: 1px solid #9aad90;
        border-radius: 18px;
        padding: 22px;
        text-align: center;
        box-shadow: 4px 5px 8px rgba(0,0,0,.18);
    }

    .stat-card h4 {
        color: #d9a060;
        margin: 0;
        font-size: 13px;
        text-transform: uppercase;
    }

    .stat-card h2 {
        color: #55734d;
        font-size: 38px;
        margin: 10px 0 0;
    }

    .catalog-box {
        background: #fff1e6;
        border: 2px solid #55734d;
        border-radius: 20px;
        padding: 18px;
    }

    .toolbar {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        align-items: center;
        flex-wrap: wrap;
    }

    .toolbar input,
    .toolbar select {
        border: 1px solid #55734d;
        border-radius: 20px;
        background: white;
        padding: 10px;
    }

    .btn-green {
        background: #a8c99f;
        border: 1px solid #55734d;
        font-weight: bold;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 4px;
    }

    .btn-edit {
        background: #c9f5bd;
        border: 1px solid #55734d;
        padding: 7px 10px;
        font-size: 18px;
        border-radius: 4px;
    }

    .btn-delete {
        background: #f5b3ad;
        border: 1px solid #9b3930;
        padding: 7px 10px;
        font-size: 18px;
        border-radius: 4px;
    }

    .form-box {
        background: #fff8f0;
        border: 1px solid #d9a060;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 12px;
    }

    .form-box input,
    .form-box select {
        margin: 5px;
    }

    .edit-row {
        background: #fff8f0;
    }

    .edit-form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        padding: 10px;
    }

    .edit-field label {
        display: block;
        font-weight: bold;
        color: #55734d;
        margin-bottom: 6px;
        font-size: 13px;
    }

    .edit-field input,
    .edit-field select {
        width: 100%;
        padding: 9px;
        border: 1px solid #55734d;
        border-radius: 6px;
        background: white;
    }

    .edit-note {
        font-size: 12px;
        color: #777;
        margin-top: 4px;
    }

    .edit-actions {
        margin-top: 15px;
        padding: 0 10px 10px;
    }

    .stock-red {
        color: red;
        font-weight: bold;
    }

    .stock-green {
        color: #55734d;
        font-weight: bold;
    }

    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        background: #eef5ea;
        color: #55734d;
        font-weight: bold;
        font-size: 12px;
    }
</style>

<div class="stats">
    <div class="stat-card">
        <h4>Unique Books</h4>
        <h2>{{ $uniqueBooks ?? 0 }}</h2>
    </div>

    <div class="stat-card">
        <h4>Existing Copies</h4>
        <h2>{{ $existingCopies ?? 0 }}</h2>
    </div>

    <div class="stat-card">
        <h4>Existing Categories</h4>
        <h2>{{ $existingCategories ?? 0 }}</h2>
    </div>
</div>

<div class="catalog-box">
@if(session('error'))
    <div style="background:#ffe2e2;color:#a33;padding:12px;margin-bottom:15px;border-radius:8px;font-weight:bold;">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div style="background:#e5ffe8;color:#276b33;padding:12px;margin-bottom:15px;border-radius:8px;font-weight:bold;">
        {{ session('success') }}
    </div>
@endif
    <form method="GET" action="{{ route('admin.books') }}" class="toolbar">
        <input
            type="text"
            name="search"
            placeholder="Search by title or author"
            value="{{ request('search') }}"
        >

        <select name="category_id">
            <option value="">All Categories</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-green">Search</button>
        <button type="button" class="btn-green" onclick="showAddBook()">Add Book</button>
        <button type="button" class="btn-green" onclick="showAddCategory()">New Categories</button>
    </form>

    <div id="addBookForm" class="form-box" style="display:none;">
        <h3>Add Book</h3>

        <form method="POST" action="{{ route('admin.books.store') }}">
            @csrf

            <input type="text" name="title" placeholder="Book title" required>
            <input type="text" name="author" placeholder="Author" required>

            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>

            <input type="number" name="total_copies" min="1" placeholder="Total copies" required>

            <button type="submit" class="btn-green">Save Book</button>
        </form>
    </div>

    <div id="addCategoryForm" class="form-box" style="display:none;">
        <h3>Add Category</h3>

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <input type="text" name="category_name" placeholder="Category name" required>

            <button type="submit" class="btn-green">Save Category</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Categories</th>
            <th>Stocks</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category_name }}</td>

                <td>
                    @if($book->available_copies == 0)
                        <span class="stock-red">
                            {{ $book->available_copies }}/{{ $book->total_copies }}
                        </span>
                    @else
                        <span class="stock-green">
                            {{ $book->available_copies }}/{{ $book->total_copies }}
                        </span>
                    @endif
                </td>

                <td>
                    <span class="status-badge">
                        {{ $book->status }}
                    </span>
                </td>

                <td>
                    <button class="btn-edit" onclick="showEditForm('{{ $book->id }}')">✎</button>

                    <form method="POST" action="{{ route('admin.books.delete', $book->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this book?')">
                            🗑
                        </button>
                    </form>
                </td>
            </tr>

            <tr id="editForm{{ $book->id }}" class="edit-row" style="display:none;">
                <td colspan="6">
                    <form method="POST" action="{{ route('admin.books.update', $book->id) }}">
                        @csrf

                        <div class="edit-form-grid">
                            <div class="edit-field">
                                <label>Book Title</label>
                                <input
                                    type="text"
                                    name="title"
                                    value="{{ $book->title }}"
                                    required
                                >
                            </div>

                            <div class="edit-field">
                                <label>Author</label>
                                <input
                                    type="text"
                                    name="author"
                                    value="{{ $book->author }}"
                                    required
                                >
                            </div>

                            <div class="edit-field">
                                <label>Category</label>
                                <select name="category_id" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="edit-field">
    <label>Status</label>

    <input
        type="text"
        value="{{ $book->available_copies > 0 ? 'Available' : 'Unavailable' }}"
        readonly
    >
</div>
                            <div class="edit-field">
                                <label>Total Copies</label>
                                <input
                                    type="number"
                                    name="total_copies"
                                    value="{{ $book->total_copies }}"
                                    min="1"
                                    required
                                >
                                <div class="edit-note">
                                    Total copies owned by the library.
                                </div>
                            </div>

                            <div class="edit-field">
                                <label>Available Copies</label>
                                <input
    type="number"
    name="available_copies"
    value="{{ $book->available_copies }}"
    min="0"
    max="{{ $book->total_copies }}"
    required
>
                                <div class="edit-note">
                                    Remaining copies available for borrowing.
                                </div>
                            </div>
                        </div>

                        <div class="edit-actions">
                            <button type="submit" class="btn-green">
                                Update Book
                            </button>
                        </div>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

</div>

<script>
    function showAddBook() {
        let form = document.getElementById('addBookForm');

        if (form.style.display === 'none') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    function showAddCategory() {
        let form = document.getElementById('addCategoryForm');

        if (form.style.display === 'none') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    function showEditForm(id) {
        let form = document.getElementById('editForm' + id);

        if (form.style.display === 'none') {
            form.style.display = 'table-row';
        } else {
            form.style.display = 'none';
        }
    }
</script>

@endsection