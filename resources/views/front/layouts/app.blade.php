<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no">
    <meta name="HandheldFriendly" content="True">
    <meta name="pinterest" content="nopin">

    <!-- SEO Meta Tags (Unchanged) -->
    <title>@yield('title', 'Laravel Online Shop')</title>
    <meta name="description" content="@yield('meta_description', 'Shop online for the best products at amazing prices.')">
    <meta property="og:locale" content="en_AU">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Laravel Online Shop">
    <meta property="og:title" content="@yield('og_title', 'Laravel Online Shop')">
    <meta property="og:description" content="@yield('og_description', 'Shop online for the best products at amazing prices.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('front-assets/images/default-og-image.jpg'))">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Laravel Online Shop">
    <meta name="twitter:title" content="@yield('twitter_title', 'Laravel Online Shop')">
    <meta name="twitter:site" content="@your_twitter_handle">
    <meta name="twitter:description" content="@yield('twitter_description', 'Shop online for the best products at amazing prices.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('front-assets/images/default-og-image.jpg'))">
    <meta name="twitter:image:alt" content="Laravel Online Shop">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('front-assets/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('front-assets/images/favicon.ico') }}" />
</head>
<body>
    <!-- Custom Loader -->
    <div id="loader" class="loader">
        <div class="spinner">
            <div class="double-bounce1"></div>
            <div class="double-bounce2"></div>
        </div>
    </div>

<!-- Top Header -->
<div class="top-header fixed-top bg-gradient shadow-sm">
    <div class="container">
        <div class="row align-items-center py-2 py-lg-3 justify-content-between">
            <!-- Location Display (Sabse Pehle) -->
            <div class="col-12 col-lg-3 d-flex align-items-center">
                <div id="location-display" class="text-dark d-flex align-items-center" style="display: none;">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    <span id="location-text">Your Location</span>
                </div>
            </div>

            <!-- Logo -->
            <div class="col-6 col-lg-4 logo">
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
                    <span class="h2 text-uppercase text-primary bg-dark px-3 py-1 rounded-start animate__animated animate__pulse animate__infinite">RaoSoft</span>
                    <span class="h2 text-uppercase text-dark bg-primary px-3 py-1 rounded-end">SHOP</span>
                </a>
            </div>

            <!-- Search Bar & User Section -->
            <div class="col-6 col-lg-5 d-flex align-items-center justify-content-end gap-3">
                <!-- Search Form -->
                <form action="{{ route('search') }}" method="GET" class="flex-grow-1 d-none d-lg-block position-relative" style="max-width: 450px;">
                    <div class="input-group">
                        <input type="text" id="search-input" name="query" placeholder="Search For Products" class="form-control rounded-pill-start" aria-label="Search for products" autocomplete="off">
                        <button type="submit" class="btn btn-primary rounded-pill-end"><i class="fa fa-search"></i></button>
                    </div>
                    <ul id="suggestion-box" class="list-group position-absolute w-100 mt-1 shadow-sm bg-white d-none"></ul>
                </form>

                <!-- Mobile Search Toggle -->
                <button class="btn d-lg-none text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch"><i class="fas fa-search"></i></button>

                <!-- User Authentication Section -->
                @if(Auth::check())
                    <div class="dropdown">
                        <a href="#" class="nav-link text-dark dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle fs-5"></i> <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.orders') }}"><i class="fas fa-shopping-bag"></i> My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart"></i> My Cart</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.settings') }}"><i class="fas fa-cog"></i> Settings</a></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('user.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('user.login') }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="{{ route('user.register') }}" class="btn btn-primary btn-sm d-none d-md-inline-block"><i class="fas fa-user-plus"></i> Register</a>
                @endif
            </div>
        </div>

        <!-- Mobile Search Collapse -->
        <div class="collapse" id="mobileSearch">
            <form action="{{ route('search') }}" method="GET" class="py-2">
                <div class="input-group">
                    <input type="text" name="query" placeholder="Search For Products" class="form-control">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
  <!-- Main Header -->
    <header class="bg-dark fixed-top" style="top: 70px;">
        <div class="container">
            <nav class="navbar navbar-expand-xl" id="navbar">
                <a href="{{ url('/') }}" class="text-decoration-none mobile-logo">
                    <span class="h2 text-uppercase text-primary bg-dark">Online</span>
                    <span class="h2 text-uppercase text-white px-2">SHOP</span>
                </a>
                <button class="navbar-toggler menu-btn" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="navbar-toggler-icon fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        @php
                            $categories = getCategories();
                            if (empty($categories)) {
                                \Log::info('No categories found in getCategories()');
                            } else {
                                \Log::info('Categories found: ' . $categories->count());
                            }
                        @endphp
                        @forelse($categories as $category)
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown-{{ $category->id }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ $category->name ?? 'Unnamed Category' }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdown-{{ $category->id }}">
                                    @forelse($category->subcategories as $subcategory)
                                        <li>
                                            <a class="dropdown-item nav-link" href="{{ url('/subcategory/' . $category->slug . '/' . $subcategory->slug) }}">
                                                {{ $subcategory->name ?? 'Unnamed Subcategory' }}
                                            </a>
                                        </li>
                                    @empty
                                        <li><a class="dropdown-item nav-link" href="#">No Subcategories</a></li>
                                    @endforelse
                                </ul>
                            </li>
                        @empty
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#">No Categories Available</a>
                            </li>
                        @endforelse
                    </ul>
                </div>
                <div class="right-nav py-0 d-flex align-items-center position-relative">
                    <a href="{{ route('cart.index') }}" class="ms-3 d-flex align-items-center text-decoration-none position-relative">
                        <i class="fas fa-shopping-cart text-primary fs-4"></i>
                        <span id="cartCount" class="badge bg-primary position-absolute top-0 start-100 translate-middle rounded-pill">
                            {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                        </span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="ms-3 d-flex align-items-center text-decoration-none position-relative">
                        <i class="fas fa-heart text-danger fs-4"></i>
                        <span id="wishlistCount" class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">
                            {{ is_array(session('wishlist', [])) ? count(session('wishlist', [])) : 0 }}
                        </span>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="mt-5 pt-5">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-4 animate__animated animate__fadeInLeft">
                    <h4 class="mb-3">Get In Touch</h4>
                    <p class="text-light">
                        <i class="fas fa-map-marker-alt me-2"></i> 123 Street, New York, USA<br>
                        <i class="fas fa-envelope me-2"></i> exampl@example.com<br>
                        <i class="fas fa-phone-alt me-2"></i> 000 000 0000
                    </p>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp">
                    <h4 class="mb-3">Important Links</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ url('/about') }}" class="text-light hover-effect"><i class="fas fa-info-circle me-2"></i> About</a></li>
                        <li class="mb-2"><a href="{{ url('/contact') }}" class="text-light hover-effect"><i class="fas fa-address-book me-2"></i> Contact Us</a></li>
                        <li class="mb-2"><a href="{{ url('/privacy') }}" class="text-light hover-effect"><i class="fas fa-shield-alt me-2"></i> Privacy</a></li>
                    </ul>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInRight">
                    <h4 class="mb-3">My Account</h4>
                    <ul class="list-unstyled">
                        @auth
                            <li class="mb-2"><a href="{{ route('user.orders') }}" class="text-light hover-effect"><i class="fas fa-shopping-bag me-2"></i> My Orders</a></li>
                        @else
                            <li class="mb-2"><a href="{{ route('user.login') }}" class="text-light hover-effect"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
                            <li class="mb-2"><a href="{{ route('user.register') }}" class="text-light hover-effect"><i class="fas fa-user-plus me-2"></i> Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
        <div class="bg-secondary py-3 text-center">
            <p class="mb-0 text-light animate__animated animate__fadeIn">© Copyright 2025 Laravel Online Shop. All Rights Reserved</p>
        </div>
    </footer>

    <!-- Custom Styles -->
    <style>
        /* Loader */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease;
        }
        .loader.active {
            opacity: 1;
            visibility: visible;
        }
        .spinner {
            width: 50px;
            height: 50px;
            position: relative;
        }
        .double-bounce1, .double-bounce2 {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: #007bff;
            opacity: 0.6;
            position: absolute;
            top: 0;
            left: 0;
            animation: bounce 2s infinite ease-in-out;
        }
        .double-bounce2 {
            animation-delay: -1s;
        }
        @keyframes bounce {
            0%, 100% { transform: scale(0); }
            50% { transform: scale(1); }
        }

        /* Top Header */
        .top-header {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            transition: all 0.3s ease;
        }
        .logo span {
            transition: transform 0.3s ease;
        }
        .logo:hover span {
            transform: scale(1.05);
        }

        /* Navbar */
        .navbar {
            transition: all 0.3s ease;
        }
        .navbar-nav .nav-link {
            padding: 10px 20px;
            transition: background 0.3s ease, color 0.3s ease;
        }
        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Footer */
        .hover-effect {
            transition: color 0.3s ease, transform 0.3s ease;
        }
        .hover-effect:hover {
            color: #007bff !important;
            transform: translateX(5px);
        }

        /* Responsive Adjustments */
        @media (max-width: 991px) {
            .top-header {
                padding: 10px 0;
            }
            .navbar {
                background: #212529;
            }
            .navbar-collapse {
                padding: 15px;
                background: #212529;
                border-radius: 10px;
            }
        }
        #location-display {
    background: #fff;
    padding: 5px 15px;
    border-radius: 20px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    font-size: 14px;
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 991px) {
    #location-display {
        font-size: 12px;
        max-width: 150px;
    }
}
    </style>



    <!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Geolocation Function
function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    // Display location on frontend
                    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${latitude}&lon=${longitude}&format=json`)
                        .then(response => response.json())
                        .then(data => {
                            const locationName = data.display_name || "Unknown Location";
                            document.getElementById('location-text').textContent = locationName.split(',')[0];
                            document.getElementById('location-display').style.display = 'flex';

                            @if(Auth::check())
    sendLocationToServer(latitude, longitude);
     
@endif

                        })
                        .catch(err => {
                            console.error("Error fetching location name: ", err);
                            document.getElementById('location-text').textContent = "Location Unavailable";
                            document.getElementById('location-display').style.display = 'flex';
                        });
                },
                (error) => {
                    console.error("Geolocation error: ", error);
                    document.getElementById('location-text').textContent = "Location Denied";
                    document.getElementById('location-display').style.display = 'flex';
                }
            );
        } else {
            document.getElementById('location-text').textContent = "Geolocation Not Supported";
            document.getElementById('location-display').style.display = 'flex';
        }
    }

    // Function to send location to server via AJAX
    function sendLocationToServer(latitude, longitude) {
        $.ajax({
            url: "{{ route('user.update-location') }}", // Route we'll define in Laravel
            type: "POST",
            data: {
                latitude: latitude,
                longitude: longitude,
                _token: "{{ csrf_token() }}" // CSRF token for Laravel security
            },
            success: function(response) {
                console.log("Location updated successfully: ", response);
            },
            error: function(xhr) {
                console.error("Error updating location: ", xhr.responseText);
            }
        });
    }

    

// Page Load ke baad Location request karo
window.addEventListener('load', () => {
    setTimeout(hideLoader, 500); // Existing loader hide
    getLocation(); // Location request
});

// Baaki existing script (Loader, AJAX, Search Suggestions) unchanged rahega


    // Loader Functions
    function showLoader() {
        document.getElementById('loader').classList.add('active');
    }

    function hideLoader() {
        const loader = document.getElementById('loader');
        loader.classList.remove('active');
    }

    // Page Load
    window.addEventListener('load', () => {
        setTimeout(hideLoader, 500);
    });

    // Form Submission and Link Clicks
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', showLoader);
    });

    document.querySelectorAll('a:not([href^="#"]):not([href=""]):not([onclick])').forEach(link => {
        link.addEventListener('click', (e) => {
            if (!link.closest('form') && !link.classList.contains('dropdown-toggle')) {
                showLoader();
            }
        });
    });

    // AJAX Handling
    $(document).ajaxStart(showLoader).ajaxStop(() => setTimeout(hideLoader, 500));

    // Search Suggestions Handling
    $(document).ready(function () {
        $("#search-input").on("keyup", function () {
            let query = $(this).val();

            if (query.length > 1) {
                $.ajax({
                    url: "{{ route('search.suggestions') }}",
                    type: "GET",
                    data: { query: query },
                    success: function (data) {
                        let suggestionBox = $("#suggestion-box");
                        suggestionBox.empty();

                        if (data.length > 0) {
                            data.forEach(function (product) {
                                suggestionBox.append(`
                                    <li class="list-group-item">
                                        <a href="/product/${product.slug}" class="text-dark text-decoration-none">${product.title}</a>
                                    </li>
                                `);
                            });
                            suggestionBox.removeClass("d-none");
                        } else {
                            suggestionBox.addClass("d-none");
                        }
                    },
                    error: function () {
                        // Optionally handle errors here
                        $("#suggestion-box").addClass("d-none");
                    }
                });
            } else {
                $("#suggestion-box").addClass("d-none");
            }
        });

        // Hide suggestion box when clicking outside
        $(document).on("click", function (e) {
            if (!$(e.target).closest("#search-input, #suggestion-box").length) {
                $("#suggestion-box").addClass("d-none");
            }
        });
    });
</script>

    @yield('customJs')
</body>
</html>