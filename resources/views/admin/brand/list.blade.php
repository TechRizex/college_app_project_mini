@extends('admin.layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Brands</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('brands.create') }}" class="btn btn-primary">Add New Brand</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Success Message as Alert -->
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
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="card-title">Brand List</h3>
                        </div>
                        <div class="col-md-6 text-right">
                            <input type="text" class="form-control d-inline-block w-25" placeholder="Search" id="search">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered" id="brandsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($brands as $brand)
                                <tr>
                                    <td>{{ $brand->id }}</td>
                                    <td>{{ $brand->name }}</td>
                                    <td>{{ $brand->slug }}</td>
                                    <td>
                                        @if($brand->image)
                                            <img src="{{ $brand->image }}" alt="{{ $brand->name }}" style="max-width: 50px;">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $brand->status ? 'bg-success' : 'bg-danger' }}">
                                            {{ $brand->status ? 'Active' : 'Blocked' }}
                                        </span>
                                    </td>
                                    <td>
    <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-sm btn-primary" style="margin-right: 10px;">Edit</a>
    <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" style="display: inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No brands found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $brands->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection

@section('customJs')
    <script>
        document.getElementById('search').addEventListener('keyup', function() {
            let searchValue = this.value.toLowerCase();
            let table = document.getElementById('brandsTable');
            let rows = table.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                // Skip the header row (thead)
                if (rows[i].parentNode.tagName === 'THEAD') continue;

                let id = rows[i].getElementsByTagName('td')[0]?.textContent.toLowerCase() || '';
                let name = rows[i].getElementsByTagName('td')[1]?.textContent.toLowerCase() || '';
                let slug = rows[i].getElementsByTagName('td')[2]?.textContent.toLowerCase() || '';
                let status = rows[i].getElementsByTagName('td')[4]?.textContent.toLowerCase() || '';

                if (id.includes(searchValue) || name.includes(searchValue) || slug.includes(searchValue) || status.includes(searchValue)) {
                    rows[i].style.display = '';
                } else {
                    rows[i].style.display = 'none';
                }
            }
        });
    </script>
@endsection