@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Brand</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('brands.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <form action="{{ route('brands.store') }}" method="POST" id="brandForm" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <!-- Name Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Enter Brand Name" required>
                                <p class="text-danger error-message" id="nameError"></p>
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug') }}" placeholder="brand-slug" required>
                                <p class="text-danger error-message" id="slugError"></p>
                                @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Image Upload Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image_file">Brand Image (Upload)</label>
                                <input type="file" name="image_file" id="image_file" class="form-control" accept="image/*">
                                <p class="text-danger error-message" id="image_fileError"></p>
                                @error('image_file') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Image URL Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image_url">Brand Image (URL)</label>
                                <input type="url" name="image_url" id="image_url" class="form-control" value="{{ old('image_url') }}" placeholder="https://example.com/image.jpg">
                                <p class="text-danger error-message" id="image_urlError"></p>
                                @error('image_url') <span class="text-danger">{{ $message }}</span> @enderror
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
                    </div>

                    <!-- Image Preview (Optional) -->
                    <div class="row" id="imagePreview" style="display: none;">
                        <div class="col-md-12 mt-2">
                            <label>Image Preview:</label>
                            <img src="" alt="Brand Image Preview" class="img-thumbnail" style="max-width: 150px;">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('brands.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
    $("#brandForm").on("submit", function(e) {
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
                    window.location.href = "{{ route('brands.index') }}";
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
                    url: "{{ route('getSlug') }}", // Reuse existing getSlug route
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

    // Image file preview
    $("#image_file").on("change", function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $("#imagePreview img").attr("src", e.target.result);
                $("#imagePreview").show();
                $("#image_url").val(""); // Clear URL field if file is selected
            };
            reader.readAsDataURL(file);
        } else {
            $("#imagePreview").hide();
        }
    });

    // Image URL preview
    $("#image_url").on("input", function() {
        var url = $(this).val().trim();
        if (url) {
            $("#imagePreview img").attr("src", url);
            $("#imagePreview").show();
            $("#image_file").val(""); // Clear file input if URL is provided
        } else if (!$("#image_file").val()) {
            $("#imagePreview").hide();
        }
    });
});
</script>
@endsection