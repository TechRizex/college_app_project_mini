@extends('admin.layouts.app')

@section('customCss')
<style>
    .content {
        padding-bottom: 60px; /* Ensure space for the main footer */
    }
    .card {
        margin-bottom: 20px; /* Add extra space below the card */
    }
    .pagination-info {
        padding-top: 8px;
    }
</style>
@endsection

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Sub Categories</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('sub-categories.create') }}" class="btn btn-primary">New Sub Category</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="card-title">Sub Category List</h3>
                    </div>
                    <div class="col-md-6 text-right">
                        <form method="GET" action="{{ route('sub-categories.index') }}" id="searchForm">
                            <input type="text" name="search" class="form-control d-inline-block w-25" 
                                   placeholder="Search" id="searchInput" 
                                   value="{{ request()->query('search') }}">
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover" id="subCategoryTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Show on Home</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subCategories as $subCategory)
                            <tr>
                                <td>{{ $subCategory->id }}</td>
                                <td>
                                    @if($subCategory->image)
                                        <img src="{{ asset('storage/' . $subCategory->image) }}" 
                                             alt="{{ $subCategory->name }}" 
                                             style="max-width: 50px; height: auto;" 
                                             onerror="this.onerror=null; this.src='{{ asset('images/placeholder.jpg') }}';">
                                    @else
                                        <span>No Image</span>
                                    @endif
                                </td>
                                <td>{{ $subCategory->category->name ?? 'N/A' }}</td>
                                <td>{{ $subCategory->name }}</td>
                                <td>{{ $subCategory->slug }}</td>
                                <td>
                                    <span class="badge {{ $subCategory->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $subCategory->status ? 'Active' : 'Blocked' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $subCategory->showHome == 'Yes' ? 'bg-info' : 'bg-secondary' }}">
                                        {{ $subCategory->showHome }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('sub-categories.edit', $subCategory->id) }}" 
                                       class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('sub-categories.destroy', $subCategory->id) }}" 
                                          method="POST" class="d-inline ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger delete-btn" 
                                                data-name="{{ $subCategory->name }}">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No sub categories found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="pagination-info">
                            Showing {{ $subCategories->firstItem() }} to {{ $subCategories->lastItem() }} 
                            of {{ $subCategories->total() }} entries
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="float-right">
                            {{ $subCategories->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
    // Server-side search with debounce
    let timer;
    $("#searchInput").on("keyup", function() {
        clearTimeout(timer);
        timer = setTimeout(function() {
            $("#searchForm").submit();
        }, 500);
    });

    // Confirm deletion
    $(".delete-btn").on("click", function(e) {
        e.preventDefault();
        let subCategoryName = $(this).data('name');
        if (confirm(`Are you sure you want to delete "${subCategoryName}"?`)) {
            $(this).closest('form').submit();
        }
    });
});
</script>
@endsection