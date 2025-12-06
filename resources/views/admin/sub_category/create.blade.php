@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Sub Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('sub-categories.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <form action="{{ route('sub-categories.store') }}" method="POST" id="subCategoryForm" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <!-- Category Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="category_id">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @if(!empty($categories) && $categories->count() > 0)
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="">No categories available</option>
                                    @endif
                                </select>
                                <p class="text-danger error-message" id="category_idError"></p>
                                @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Name Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Enter Name" required>
                                <p class="text-danger error-message" id="nameError"></p>
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug') }}" placeholder="Enter Slug" required>
                                <p class="text-danger error-message" id="slugError"></p>
                                @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Image Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image">Image</label>
                                <input type="file" name="image" id="image" class="form-control">
                                <p class="text-danger error-message" id="imageError"></p>
                                @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Status Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Blocked</option>
                                </select>
                                <p class="text-danger error-message" id="statusError"></p>
                                @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Show on Home Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="showHome">Show on Home <span class="text-danger">*</span></label>
                                <select name="showHome" id="showHome" class="form-control" required>
                                    <option value="Yes" {{ old('showHome', 'No') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="No" {{ old('showHome', 'No') == 'No' ? 'selected' : '' }}>No</option>
                                </select>
                                <p class="text-danger error-message" id="showHomeError"></p>
                                @error('showHome') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('sub-categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Form submission with AJAX
    $("#subCategoryForm").on("submit", function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(this);

        // Clear previous errors
        $(".error-message").html("");
        $(".form-control").removeClass("is-invalid");

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(response) {
                if (!response.status) {
                    var errors = response.errors || {};
                    $.each(errors, function(field, message) {
                        $("#" + field).addClass("is-invalid");
                        $("#" + field + "Error").addClass("invalid-feedback").html(Array.isArray(message) ? message[0] : message);
                    });
                } else {
                    alert(response.message);
                    window.location.href = "{{ route('sub-categories.index') }}";
                }
            },
            error: function(jqXHR) {
                alert("Something went wrong: " + (jqXHR.responseJSON?.message || jqXHR.responseText));
            }
        });
    });

    // Slug generation from name with debounce
    let timer;
    $("#name").on("keyup", function(){
        clearTimeout(timer);
        let nameValue = $(this).val().trim();
        if (nameValue.length > 0) {
            timer = setTimeout(function(){
                $.ajax({
                    url: "{{ route('getSlug') }}",
                    type: "POST",
                    data: {
                        title: nameValue,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            $("#slug").val(response.slug);
                            $("#slugError").html("");
                        }
                    },
                    error: function() {
                        $("#slugError").html("Error generating slug");
                        // Fallback to client-side slug generation
                        $("#slug").val(nameValue.toLowerCase().replace(/ /g, "-").replace(/[^\w-]+/g, ""));
                    }
                });
            }, 500);
        } else {
            $("#slug").val("");
        }
    });
});
</script>
@endsection