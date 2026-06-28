@extends('admin.layout')

@section('title', 'Add Product')

@section('content')
<div class="admin-card">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h2>Create New Product</h2>
        <a href="{{ route('admin.products.index') }}" style="color: var(--color-text-muted); text-decoration: none;">&larr; Back to Products</a>
    </div>

    @if ($errors->any())
        <div style="background-color: rgba(255, 68, 68, 0.1); border-left: 4px solid #ff4444; padding: 1rem; margin-bottom: 2rem; color: #ff4444;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" style="max-width: 500px;">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Product Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="price" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Price (USD)</label>
            <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required style="width: 100%; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="image" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Product Image</label>
            <input id="image" type="file" name="image" accept="image/*" required style="width: 100%; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>

        <button type="submit" style="background-color: var(--color-gold); color: #000; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; font-family: var(--font-body); font-weight: 600; cursor: pointer;">Save Product</button>
    </form>
</div>
@endsection
