@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item">Settings</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-11">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-3">
                <!-- Sidebar if needed -->
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <!-- Personal Information Display Card -->
                        @if($user->name && $user->email)
                            <div class="card mb-4" id="personal-info-card">
                                <div class="card-body">
                                    <h5 class="card-title">Your Personal Information</h5>
                                    @if($user->image)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $user->image) }}" alt="Profile Image" class="img-fluid rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                    @endif
                                    <p><strong>Name:</strong> {{ $user->name }}</p>
                                    <p><strong>Email:</strong> {{ $user->email }}</p>
                                    @if($user->phone)
                                        <p><strong>Phone:</strong> {{ $user->phone }}</p>
                                    @endif
                                    @if($user->country)
                                        <p><strong>Country:</strong> {{ $user->country == 'IN' ? 'India' : 'United Kingdom' }}</p>
                                    @endif
                                    @if($user->address)
                                        <p><strong>Address:</strong> {{ $user->address }}</p>
                                    @endif
                                    <button type="button" class="btn btn-primary btn-sm" id="edit-personal-info">Edit</button>
                                </div>
                            </div>
                        @endif

                        <!-- Personal Information Form -->
                        <div id="personal-info-form-container" @if($user->name && $user->email) style="display: none;" @endif>
                            <form action="{{ route('user.settings.update') }}" method="POST" id="personal-info-form" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" id="name" placeholder="Enter Your Name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" id="email" placeholder="Enter Your Email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone" id="phone" placeholder="Enter Your Phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="country">Country</label>
                                        <select name="country" id="country" class="form-control" required>
                                            <option value="">Select Country</option>
                                            <option value="IN" {{ old('country', $user->country) == 'IN' ? 'selected' : '' }}>India</option>
                                            <option value="UK" {{ old('country', $user->country) == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                                        </select>
                                        @error('country') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="image">Profile Image</label>
                                        <input type="file" name="image" id="image" class="form-control">
                                        @if($user->image)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $user->image) }}" alt="Current Image" class="img-fluid rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                            </div>
                                        @endif
                                        @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="address">Address</label>
                                        <textarea name="address" id="address" class="form-control" cols="30" rows="5" placeholder="Enter Your Address">{{ old('address', $user->address) }}</textarea>
                                        @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-dark">Update</button>
                            </form>
                        </div>

                        <!-- Shipping Address Section -->
                        <div class="mt-5">
                            <h3 class="h5 mb-3">Shipping Addresses</h3>
                            @if($user->shippingAddresses->count() > 0)
                                @foreach($user->shippingAddresses as $address)
                                    <div class="card mb-3" id="shipping-card-{{ $address->id }}">
                                        <div class="card-body">
                                            <p>{{ $address->first_name }} {{ $address->last_name }}</p>
                                            <p>{{ $address->address }}, {{ $address->city }}, {{ $address->state }} {{ $address->zip }}</p>
                                            <p>{{ $address->country }} | {{ $address->mobile }}</p>
                                            @if($address->is_default)
                                                <span class="badge bg-success">Default</span>
                                            @endif
                                            <button type="button" class="btn btn-primary btn-sm edit-shipping-address" data-id="{{ $address->id }}" data-bs-toggle="collapse" data-bs-target="#editAddressForm-{{ $address->id }}">Edit</button>
                                        </div>
                                    </div>
                                    <!-- Edit Shipping Address Form -->
                                    <div class="collapse mt-3" id="editAddressForm-{{ $address->id }}">
                                        <form action="{{ route('shipping.update', $address->id) }}" method="POST" class="shipping-edit-form" data-id="{{ $address->id }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" name="first_name" class="form-control" placeholder="First Name" value="{{ $address->first_name }}" required>
                                                    @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" name="last_name" class="form-control" placeholder="Last Name" value="{{ $address->last_name }}" required>
                                                    @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ $address->email }}" required>
                                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <select name="country" class="form-control" required>
                                                        <option value="">Select Country</option>
                                                        <option value="IN" {{ $address->country == 'IN' ? 'selected' : '' }}>India</option>
                                                        <option value="UK" {{ $address->country == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                                                    </select>
                                                    @error('country') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <textarea name="address" class="form-control" rows="3" placeholder="Address" required>{{ $address->address }}</textarea>
                                                    @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" name="apartment" class="form-control" placeholder="Apartment (optional)" value="{{ $address->apartment }}">
                                                    @error('apartment') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" name="city" class="form-control" placeholder="City" value="{{ $address->city }}" required>
                                                    @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" name="state" class="form-control" placeholder="State" value="{{ $address->state }}" required>
                                                    @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <input type="text" name="zip" class="form-control" placeholder="Zip" value="{{ $address->zip }}" required>
                                                    @error('zip') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <input type="tel" name="mobile" class="form-control" placeholder="Mobile" value="{{ $address->mobile }}" required>
                                                    @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <input type="checkbox" name="save_address" value="1" checked hidden>
                                                    <button type="submit" class="btn btn-dark">Update Address</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endforeach
                            @else
                                <p>No shipping addresses saved yet.</p>
                            @endif

                            <!-- Add New Address Form -->
                            <button class="btn btn-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#addAddressForm">Add New Shipping Address</button>
                            <div class="collapse mt-3" id="addAddressForm">
                                <form action="{{ route('shipping.save') }}" method="POST" id="shipping-address-form">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="first_name" id="shipping_first_name" class="form-control" placeholder="First Name" required>
                                            @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="last_name" id="shipping_last_name" class="form-control" placeholder="Last Name" required>
                                            @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="email" name="email" id="shipping_email" class="form-control" placeholder="Email" required>
                                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select name="country" id="shipping_country" class="form-control" required>
                                                <option value="">Select Country</option>
                                                <option value="IN">India</option>
                                                <option value="UK">United Kingdom</option>
                                            </select>
                                            @error('country') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <textarea name="address" id="shipping_address" class="form-control" rows="3" placeholder="Address" required></textarea>
                                            @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="apartment" id="shipping_apartment" class="form-control" placeholder="Apartment (optional)">
                                            @error('apartment') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="city" id="shipping_city" class="form-control" placeholder="City" required>
                                            @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="state" id="shipping_state" class="form-control" placeholder="State" required>
                                            @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="zip" id="shipping_zip" class="form-control" placeholder="Zip" required>
                                            @error('zip') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <input type="tel" name="mobile" id="shipping_mobile" class="form-control" placeholder="Mobile" required>
                                            @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <input type="checkbox" name="save_address" value="1" checked hidden>
                                            <button type="submit" class="btn btn-dark">Save Address</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function() {
    // Personal Information Form Validation
    $('#personal-info-form').on('submit', function(e) {
        let isValid = true;
        
        // Name validation
        const name = $('#name').val().trim();
        if (!name || name.length < 2) {
            e.preventDefault();
            isValid = false;
            $('#name').next('.text-danger').remove();
            $('#name').after('<span class="text-danger">Please enter a valid name (minimum 2 characters)</span>');
        }

        // Email validation
        const email = $('#email').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            e.preventDefault();
            isValid = false;
            $('#email').next('.text-danger').remove();
            $('#email').after('<span class="text-danger">Please enter a valid email address</span>');
        }

        // Phone validation (optional, but if provided, should be 10-15 digits)
        const phone = $('#phone').val().trim();
        if (phone && !/^\d{10,15}$/.test(phone)) {
            e.preventDefault();
            isValid = false;
            $('#phone').next('.text-danger').remove();
            $('#phone').after('<span class="text-danger">Phone must be 10-15 digits if provided</span>');
        }

        // Country validation (compulsory)
        const country = $('#country').val();
        if (!country) {
            e.preventDefault();
            isValid = false;
            $('#country').next('.text-danger').remove();
            $('#country').after('<span class="text-danger">Please select a country</span>');
        }

        // Image validation (optional, but if provided, should be an image)
        const image = $('#image')[0].files[0];
        if (image) {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            const maxSize = 2 * 1024 * 1024; // 2MB in bytes
            if (!allowedTypes.includes(image.type)) {
                e.preventDefault();
                isValid = false;
                $('#image').next('.text-danger').remove();
                $('#image').after('<span class="text-danger">Please upload a valid image (JPEG, PNG, JPG, GIF)</span>');
            }
            if (image.size > maxSize) {
                e.preventDefault();
                isValid = false;
                $('#image').next('.text-danger').remove();
                $('#image').after('<span class="text-danger">Image size must be less than 2MB</span>');
            }
        }

        if (isValid) {
            $('#personal-info-card').show();
            $('#personal-info-form-container').hide();
        }

        return isValid;
    });

    // Edit Personal Info Button
    $('#edit-personal-info').on('click', function() {
        $('#personal-info-card').hide();
        $('#personal-info-form-container').show();
    });

    // Shipping Address Form Validation (Add New)
    $('#shipping-address-form').on('submit', function(e) {
        let isValid = true;

        const firstName = $('#shipping_first_name').val().trim();
        if (!firstName || firstName.length < 2) {
            e.preventDefault();
            isValid = false;
            $('#shipping_first_name').next('.text-danger').remove();
            $('#shipping_first_name').after('<span class="text-danger">Please enter a valid first name</span>');
        }

        const lastName = $('#shipping_last_name').val().trim();
        if (!lastName || lastName.length < 2) {
            e.preventDefault();
            isValid = false;
            $('#shipping_last_name').next('.text-danger').remove();
            $('#shipping_last_name').after('<span class="text-danger">Please enter a valid last name</span>');
        }

        const email = $('#shipping_email').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            e.preventDefault();
            isValid = false;
            $('#shipping_email').next('.text-danger').remove();
            $('#shipping_email').after('<span class="text-danger">Please enter a valid email</span>');
        }

        const country = $('#shipping_country').val();
        if (!country) {
            e.preventDefault();
            isValid = false;
            $('#shipping_country').next('.text-danger').remove();
            $('#shipping_country').after('<span class="text-danger">Please select a country</span>');
        }

        const address = $('#shipping_address').val().trim();
        if (!address || address.length < 5) {
            e.preventDefault();
            isValid = false;
            $('#shipping_address').next('.text-danger').remove();
            $('#shipping_address').after('<span class="text-danger">Please enter a valid address (minimum 5 characters)</span>');
        }

        const city = $('#shipping_city').val().trim();
        if (!city || city.length < 2) {
            e.preventDefault();
            isValid = false;
            $('#shipping_city').next('.text-danger').remove();
            $('#shipping_city').after('<span class="text-danger">Please enter a valid city</span>');
        }

        const state = $('#shipping_state').val().trim();
        if (!state || state.length < 2) {
            e.preventDefault();
            isValid = false;
            $('#shipping_state').next('.text-danger').remove();
            $('#shipping_state').after('<span class="text-danger">Please enter a valid state</span>');
        }

        const zip = $('#shipping_zip').val().trim();
        if (!zip || !/^\d{5,10}$/.test(zip)) {
            e.preventDefault();
            isValid = false;
            $('#shipping_zip').next('.text-danger').remove();
            $('#shipping_zip').after('<span class="text-danger">Please enter a valid zip code (5-10 digits)</span>');
        }

        const mobile = $('#shipping_mobile').val().trim();
        if (!mobile || !/^\d{10,15}$/.test(mobile)) {
            e.preventDefault();
            isValid = false;
            $('#shipping_mobile').next('.text-danger').remove();
            $('#shipping_mobile').after('<span class="text-danger">Please enter a valid mobile number (10-15 digits)</span>');
        }

        return isValid;
    });

    // Edit Shipping Address Form Validation
    $('.shipping-edit-form').on('submit', function(e) {
        let isValid = true;
        const form = $(this);

        const firstName = form.find('input[name="first_name"]').val().trim();
        if (!firstName || firstName.length < 2) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="first_name"]').next('.text-danger').remove();
            form.find('input[name="first_name"]').after('<span class="text-danger">Please enter a valid first name</span>');
        }

        const lastName = form.find('input[name="last_name"]').val().trim();
        if (!lastName || lastName.length < 2) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="last_name"]').next('.text-danger').remove();
            form.find('input[name="last_name"]').after('<span class="text-danger">Please enter a valid last name</span>');
        }

        const email = form.find('input[name="email"]').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="email"]').next('.text-danger').remove();
            form.find('input[name="email"]').after('<span class="text-danger">Please enter a valid email</span>');
        }

        const country = form.find('select[name="country"]').val();
        if (!country) {
            e.preventDefault();
            isValid = false;
            form.find('select[name="country"]').next('.text-danger').remove();
            form.find('select[name="country"]').after('<span class="text-danger">Please select a country</span>');
        }

        const address = form.find('textarea[name="address"]').val().trim();
        if (!address || address.length < 5) {
            e.preventDefault();
            isValid = false;
            form.find('textarea[name="address"]').next('.text-danger').remove();
            form.find('textarea[name="address"]').after('<span class="text-danger">Please enter a valid address (minimum 5 characters)</span>');
        }

        const city = form.find('input[name="city"]').val().trim();
        if (!city || city.length < 2) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="city"]').next('.text-danger').remove();
            form.find('input[name="city"]').after('<span class="text-danger">Please enter a valid city</span>');
        }

        const state = form.find('input[name="state"]').val().trim();
        if (!state || state.length < 2) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="state"]').next('.text-danger').remove();
            form.find('input[name="state"]').after('<span class="text-danger">Please enter a valid state</span>');
        }

        const zip = form.find('input[name="zip"]').val().trim();
        if (!zip || !/^\d{5,10}$/.test(zip)) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="zip"]').next('.text-danger').remove();
            form.find('input[name="zip"]').after('<span class="text-danger">Please enter a valid zip code (5-10 digits)</span>');
        }

        const mobile = form.find('input[name="mobile"]').val().trim();
        if (!mobile || !/^\d{10,15}$/.test(mobile)) {
            e.preventDefault();
            isValid = false;
            form.find('input[name="mobile"]').next('.text-danger').remove();
            form.find('input[name="mobile"]').after('<span class="text-danger">Please enter a valid mobile number (10-15 digits)</span>');
        }

        return isValid;
    });

    // Clear custom error messages when user starts typing
    $('input, select, textarea').on('input change', function() {
        $(this).next('.text-danger').remove();
    });
});
</script>
@endsection