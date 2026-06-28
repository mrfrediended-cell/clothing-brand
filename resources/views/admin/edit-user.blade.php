@extends('admin.layout')

@section('title', 'Edit User: ' . $user->name)

@section('content')
<div class="admin-card">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h2>Edit User Details</h2>
        <a href="{{ route('admin.users') }}" style="color: var(--color-text-muted); text-decoration: none;">&larr; Back to Users</a>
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

    <form method="POST" action="{{ route('admin.users.update', $user) }}" style="max-width: 500px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="role" style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Role</label>
            <select id="role" name="role" required style="width: 100%; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body); appearance: none;">
                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit" style="background-color: var(--color-gold); color: #000; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; font-family: var(--font-body); font-weight: 600; cursor: pointer;">Update User</button>
    </form>
</div>
@endsection
