@extends('admin.layout')

@section('title', 'Products Management')

@section('content')
<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Featured Collection Products</h2>
        <a href="{{ route('admin.products.create') }}" style="background-color: var(--color-gold); color: #000; text-decoration: none; padding: 0.5rem 1rem; border-radius: 4px; font-weight: 600;">+ Add Product</a>
    </div>

    @if (session('status'))
        <div style="background-color: rgba(212, 175, 55, 0.1); border-left: 4px solid var(--color-gold); padding: 1rem; margin: 1.5rem 0; color: var(--color-gold);">
            {{ session('status') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--color-border);">
                </td>
                <td>{{ $product->name }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td style="display: flex; gap: 0.5rem; align-items: center;">
                    <a href="{{ route('admin.products.edit', $product) }}" style="text-decoration: none; display: inline-block; border: 1px solid var(--color-border); color: var(--color-text-main); padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">Edit</a>
                    
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: 1px solid #ff4444; color: #ff4444; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($products->isEmpty())
            <tr>
                <td colspan="4" style="text-align: center; color: var(--color-text-muted);">No products found.</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
