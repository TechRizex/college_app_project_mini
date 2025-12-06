@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('categories.create') }}" class="btn btn-primary">New Category</a>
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
                        <h3 class="card-title">Category List</h3>
                    </div>
                    <div class="col-md-6 text-right">
                        <input type="text" class="form-control d-inline-block w-25" placeholder="Search" id="search">
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped" id="categoryTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Show on Home</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr data-id="{{ $category->id }}">
                                <td>{{ $category->id }}</td>
                                <td>
                                    <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('images/default-category.png') }}" 
                                         alt="{{ $category->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"
                                         class="img-fluid">
                                </td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>
                                    @if ($category->status == 1)
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                    @else
                                        <span class="text-danger">
                                            <i class="fas fa-times-circle"></i> Blocked
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($category->showHome == 'Yes')
                                        <span class="text-success">Yes</span>
                                    @else
                                        <span class="text-muted">No</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-primary mr-2">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger delete-category" data-id="{{ $category->id }}">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Delete Category with Confirmation
    $(".delete-category").on("click", function() {
        let categoryId = $(this).data('id');
        let row = $(this).closest('tr');

        if (confirm("Are you sure you want to delete this category?")) {
            $.ajax({
                url: '{{ route("categories.destroy", ":id") }}'.replace(':id', categoryId),
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        alert(response.message);
                        row.remove();
                        if ($("#categoryTable tbody tr").length === 0) {
                            $("#categoryTable tbody").append('<tr><td colspan="7" class="text-center">No categories found.</td></tr>');
                        }
                    } else {
                        alert("Failed to delete category: " + (response.message || "Unknown error"));
                    }
                },
                error: function(jqXHR) {
                    alert("An error occurred while deleting the category: " + (jqXHR.responseJSON?.message || jqXHR.responseText));
                }
            });
        }
    });

    // Search Functionality (Client-side filtering)
    $("#search").on("keyup", function() {
        let value = $(this).val().toLowerCase();
        $("#categoryTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>
@endsection