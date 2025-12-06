@extends('admin.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Product Gallery - {{ $product->title }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Back to Products</a>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary ml-2">Edit Product</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Images</h3>
                </div>
                <div class="card-body">
                    <!-- Image Upload Form -->
                    <form action="{{ route('products.gallery.add', $product->id) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="image">Add New Image</label>
                                    <input type="file" name="image" id="image" class="form-control">
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary mt-4">Upload Image</button>
                            </div>
                        </div>
                    </form>

                    <!-- Image List -->
                    @if($product->images->isNotEmpty())
                        <div class="row" id="image-gallery">
                            @foreach($product->images as $image)
                                <div class="col-md-3 mb-4 image-item" data-id="{{ $image->id }}" data-sort-order="{{ $image->sort_order }}">
                                    <div class="card">
                                        <img src="{{ asset('storage/' . $image->image) }}" class="card-img-top" style="max-height: 150px; object-fit: cover;">
                                        <div class="card-body text-center">
                                            <p class="card-text">Sort Order: <span class="sort-order">{{ $image->sort_order }}</span></p>
                                            <form action="{{ route('products.gallery.delete', [$product->id, $image->id]) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p>No images found for this product.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('customJs')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        // Make images sortable
        $("#image-gallery").sortable({
            update: function(event, ui) {
                let sortedImages = [];
                $(".image-item").each(function(index) {
                    let imageId = $(this).data('id');
                    let sortOrder = index + 1;
                    sortedImages.push({ id: imageId, sort_order: sortOrder });
                    $(this).find('.sort-order').text(sortOrder);
                });

                // Send updated sort order to server
                $.ajax({
                    url: "{{ route('products.gallery.sort', $product->id) }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        images: sortedImages
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Sort order updated successfully!');
                        }
                    },
                    error: function() {
                        alert('Failed to update sort order.');
                    }
                });
            }
        });
    </script>
@endsection