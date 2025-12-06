@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('categories.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form action="{{ route('categories.update', $category->id) }}" method="post" id="categoryForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-body">								
                    <div class="row">
                        <!-- Name Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" value="{{ old('name', $category->name) }}" required>
                                <p class="text-danger error-message" id="nameError"></p>
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $category->slug) }}">
                                <p class="text-danger error-message" id="slugError"></p>
                            </div>
                        </div>	

                        <!-- Status Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>Block</option>
                                </select>
                                <p class="text-danger error-message" id="statusError"></p>
                            </div>
                        </div>

                        <!-- Show on Home Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="showHome">Show on Home</label>
                                <select name="showHome" id="showHome" class="form-control">
                                    <option value="Yes" {{ old('showHome', $category->showHome) == 'Yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="No" {{ old('showHome', $category->showHome) == 'No' ? 'selected' : '' }}>No</option>
                                </select>
                                <p class="text-danger error-message" id="showHomeError"></p>
                            </div>
                        </div>

                        <!-- Image Upload with File Input -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="image">Category Image</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                <p class="text-danger error-message" id="imageError"></p>
                            </div>
                        </div>

                        <!-- Current Image Preview -->
                        @if($category->image)
                            <div class="col-md-12 mt-2">
                                <label>Current Image:</label>
                                <div>
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="Current Category Image" class="img-thumbnail" style="max-width: 150px;">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>								
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('categories.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Form submission with AJAX
    $("#categoryForm").submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(this); // Use FormData for file upload

        // Clear previous errors
        $(".error-message").html("");
        $(".form-control").removeClass("is-invalid");

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false, // Important for file upload
            contentType: false, // Important for file upload
            success: function(response) {
                if (!response.status) {
                    var errors = response.errors || {};
                    $.each(errors, function(field, message) {
                        $("#" + field).addClass("is-invalid");
                        $("#" + field + "Error").addClass("invalid-feedback").html(message);
                    });
                } else {
                    alert(response.message);
                    window.location.href = "{{ route('categories.list') }}";
                }
            },
            error: function(jqXHR) {
                alert("Something went wrong: " + (jqXHR.responseJSON?.message || jqXHR.responseText));
            }
        });
    });

    // Slug generation from name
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
                    }
                });
            }, 500);
        } else {
            $("#slug").val("");
        }
    });

    // Optional: Preview selected image before upload
    $("#image").on("change", function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                // You can add a preview if desired
                console.log("Image selected: ", e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection