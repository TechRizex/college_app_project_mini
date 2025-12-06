@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Product</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <form action="{{ route('products.store') }}" method="POST" id="productForm" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <!-- Title Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug') }}" required>
                                @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Description Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Price Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="price">Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="price" id="price" class="form-control" value="{{ old('price') }}" required>
                                @error('price') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Compare Price Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="compare_price">Compare Price</label>
                                <input type="number" step="0.01" min="0" name="compare_price" id="compare_price" class="form-control" value="{{ old('compare_price') }}">
                                @error('compare_price') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Category Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category_id">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Subcategory Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sub_category_id">Subcategory</label>
                                <select name="sub_category_id" id="sub_category_id" class="form-control">
                                    <option value="">Select Subcategory</option>
                                    @foreach($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}" {{ old('sub_category_id') == $subcategory->id ? 'selected' : '' }}>{{ $subcategory->name }}</option>
                                    @endforeach
                                </select>
                                @error('sub_category_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Brand Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="brand_id">Brand</label>
                                <select name="brand_id" id="brand_id" class="form-control">
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Is Featured Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="is_featured">Is Featured <span class="text-danger">*</span></label>
                                <select name="is_featured" id="is_featured" class="form-control" required>
                                    <option value="Yes" {{ old('is_featured', 'No') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="No" {{ old('is_featured', 'No') == 'No' ? 'selected' : '' }}>No</option>
                                </select>
                                @error('is_featured') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- SKU Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sku">SKU <span class="text-danger">*</span></label>
                                <input type="text" name="sku" id="sku" class="form-control" value="{{ old('sku') }}" required>
                                @error('sku') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Barcode Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="barcode">Barcode</label>
                                <input type="text" name="barcode" id="barcode" class="form-control" value="{{ old('barcode') }}">
                                @error('barcode') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Track Quantity Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="track_qty">Track Quantity <span class="text-danger">*</span></label>
                                <select name="track_qty" id="track_qty" class="form-control" required>
                                    <option value="Yes" {{ old('track_qty', 'Yes') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="No" {{ old('track_qty') == 'No' ? 'selected' : '' }}>No</option>
                                </select>
                                @error('track_qty') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Quantity Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="qty">Quantity</label>
                                <input type="number" min="0" name="qty" id="qty" class="form-control" value="{{ old('qty') }}">
                                @error('qty') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Status Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Blocked</option>
                                </select>
                                @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Product Images Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="images">Product Images</label>
                                <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
                                @error('images.*') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('customJs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Form submission with AJAX
    $("#productForm").on("submit", function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(this);

        // Clear previous errors
        $(".text-danger").html("");
        $(".form-control").removeClass("is-invalid");

        $.ajax({
            url: form.attr("action"),
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    alert("Product created successfully!");
                    window.location.href = "{{ route('products.index') }}";
                } else {
                    // Handle validation errors
                    $.each(response.errors || {}, function(field, messages) {
                        var $input = $("#" + field);
                        $input.addClass("is-invalid");
                        $input.next(".text-danger").html(messages[0]); // Display first error message
                    });
                }
            },
            error: function(jqXHR) {
                alert("An error occurred: " + (jqXHR.responseJSON?.message || jqXHR.responseText));
            }
        });
    });

    // Slug generation from title with debounce
    let timer;
    $("#title").on("input", function() {
        clearTimeout(timer);
        let title = $(this).val().trim();
        if (title.length > 0) {
            timer = setTimeout(function() {
                $.ajax({
                    url: "{{ route('products.getSlug') }}", // Assuming you have a getSlug route for products
                    type: "POST",
                    data: {
                        title: title,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            $("#slug").val(response.slug);
                        }
                    },
                    error: function() {
                        $("#slug").val(title.toLowerCase().replace(/ /g, "-").replace(/[^\w-]+/g, ""));
                    }
                });
            }, 500);
        } else {
            $("#slug").val("");
        }
    });

    // Enable/disable quantity field based on track_qty
    $("#track_qty").on("change", function() {
        var trackQty = $(this).val();
        $("#qty").prop("disabled", trackQty === "No").val(trackQty === "No" ? "" : $("#qty").val() || 0);
    }).trigger("change"); // Trigger on page load
});
</script>
@endsection