@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-5">
    <div class="container">
        <h2 class="mb-4 text-center">Your Wishlist</h2>
        <div class="row justify-content-center">
            @forelse($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card product-card h-100 shadow-sm">
                        <a href="{{ url('product/' . $product->slug) }}" class="text-decoration-none">
                            <img src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image) : asset('front-assets/images/product-1.jpg') }}" 
                                 class="card-img-top img-fluid" alt="{{ $product->title }}" 
                                 style="object-fit: contain; height: 200px;">
                        </a>
                        <div class="card-body d-flex flex-column text-center">
                            <h5 class="card-title text-truncate">{{ $product->title }}</h5>
                            <p class="card-text text-success"><strong>${{ $product->price }}</strong></p>
                            
                            <!-- ⭐ Star Rating using avg_rating -->
                            @php 
                                $averageRating = $product->avg_rating ?? 0; 
                                $fullStars = floor($averageRating);
                                $halfStar = ($averageRating - $fullStars) >= 0.5 ? 1 : 0;
                                $emptyStars = 5 - ($fullStars + $halfStar);
                            @endphp
                            <div class="rating mb-2">
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                                @if ($halfStar)
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                @endif
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <i class="far fa-star text-warning"></i>
                                @endfor
                                <span class="small">({{ number_format($averageRating, 1) }}/5, {{ $product->rating_count }} ratings)</span>
                            </div>

                            <button class="btn btn-danger btn-sm mt-auto remove-from-wishlist" 
                                    data-product-id="{{ $product->id }}">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">Your wishlist is empty.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).on('click', '.remove-from-wishlist', function(e) {
    e.preventDefault();

    let productId = $(this).data('product-id');
    let url = "{{ route('wishlist.remove', '') }}/" + productId;

    console.log("Removing product ID:", productId);
    console.log("URL:", url);

    $.ajax({
        url: url,
        type: "DELETE",  
        data: {
            _token: "{{ csrf_token() }}"
        },
        dataType: "json",
        success: function(response) {
            console.log("Success:", response);
            if (response.success) {
                alert(response.message);
                $("#wishlistCount").text(response.wishlistCount);
                location.reload(); // Refresh UI
            } else {
                alert(response.message || "Failed to remove item");
            }
        },
        error: function(xhr) {
            console.error("AJAX Error:", xhr.status, xhr.responseText);
            alert("An error occurred. Please try again.");
        }
    });
});
</script>
@endsection
