@extends('front.layouts.app')

@section('content')
<!-- Breadcrumbs -->
<section class="py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/shop') }}">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
            </ol>
        </nav>
    </div>
</section>

 
<section class="section-3 pt-5">
    <div class="container">
        <div class="section-title">
            <h2>{{ $category->name }} Subcategories</h2>
        </div>
        <div class="row pb-3">
            @forelse($category->subcategories as $subcategory)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <a href="{{ url('/subcategory/' . $category->slug . '/' . $subcategory->slug) }}" class="text-decoration-none">
                        <div class="cat-card">
                            <div class="left">
                                <img src="{{ $subcategory->image ? asset('storage/' . $subcategory->image) : asset('front-assets/images/cat-1.jpg') }}" 
                                     alt="{{ $subcategory->name }}" 
                                     class="img-fluid">
                            </div>
                            <div class="right">
                                <div class="cat-data">
                                    <h2>{{ $subcategory->name }}</h2>
                                    <p>{{ $subcategory->products->count() }} Products</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">No subcategories available.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection