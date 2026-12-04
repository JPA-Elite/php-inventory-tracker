@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4">Stock products</h1>

    <div id="flash-message" class="alert d-none" role="alert"></div>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5 card-title mb-3">Add a product</h2>

            <form id="product-form" action="{{ route('products.store') }}" method="post" novalidate>
                @csrf

                <div class="row g-3 align-items-start">
                    <div class="col-md-4">
                        <label for="name" class="form-label">Product name</label>
                        <input type="text" class="form-control" id="name" name="name" maxlength="255" required>
                        <div class="invalid-feedback" data-error="name"></div>
                    </div>

                    <div class="col-md-3">
                        <label for="quantity" class="form-label">Quantity in stock</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1" required>
                        <div class="invalid-feedback" data-error="quantity"></div>
                    </div>

                    <div class="col-md-3">
                        <label for="price" class="form-label">Price per item</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
                        <div class="invalid-feedback" data-error="price"></div>
                    </div>

                    <div class="col-md-2 d-grid">
                        <label class="form-label d-none d-md-block">&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Add product</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Product name</th>
                        <th scope="col" class="text-nowrap">Quantity in stock</th>
                        <th scope="col" class="text-nowrap">Price per item</th>
                        <th scope="col" class="text-nowrap">Datetime submitted</th>
                        <th scope="col" class="text-end text-nowrap">Total value number</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="products-rows" data-update-url="{{ url('products') }}">
                    @include('products._rows', ['products' => $products])
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/products.js') }}"></script>
@endpush
