@forelse ($products as $product)
    <tr data-id="{{ $product['id'] }}">
        <td>
            <span class="view-name">{{ $product['name'] }}</span>
            <input type="text" class="form-control form-control-sm edit-field edit-name d-none" value="{{ $product['name'] }}">
        </td>
        <td>
            <span class="view-quantity">{{ $product['quantity'] }}</span>
            <input type="number" min="0" step="1" class="form-control form-control-sm edit-field edit-quantity d-none" value="{{ $product['quantity'] }}">
        </td>
        <td>
            <span class="view-price">{{ number_format($product['price'], 2) }}</span>
            <input type="number" min="0" step="0.01" class="form-control form-control-sm edit-field edit-price d-none" value="{{ $product['price'] }}">
        </td>
        <td class="text-nowrap">{{ $product['created_at'] }}</td>
        <td class="text-end">{{ number_format($product['quantity'] * $product['price'], 2) }}</td>
        <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-secondary btn-edit">Edit</button>
            <button type="button" class="btn btn-sm btn-success btn-save d-none">Save</button>
            <button type="button" class="btn btn-sm btn-link text-secondary btn-cancel d-none">Cancel</button>
        </td>
    </tr>
@empty
    <tr class="empty-row">
        <td colspan="6" class="text-center text-muted py-4">No products have been submitted yet.</td>
    </tr>
@endforelse

<tr class="table-secondary fw-bold total-row">
    <td colspan="4" class="text-end">Sum total</td>
    <td class="text-end">{{ number_format($products->sum(function ($product) {
        return $product['quantity'] * $product['price'];
    }), 2) }}</td>
    <td></td>
</tr>
