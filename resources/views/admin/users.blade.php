@extends('admin.layout')

@section('title', 'Users Management')

@section('content')
<div class="admin-card ">
    <h2>Registered Users</h2>

    @if (session('status'))
        <div style="background-color: rgba(212, 175, 55, 0.1); border-left: 4px solid var(--color-gold); padding: 1rem; margin: 1.5rem 0; color: var(--color-gold);">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background-color: rgba(255, 68, 68, 0.1); border-left: 4px solid #ff4444; padding: 1rem; margin: 1.5rem 0; color: #ff4444;">
            {{ $errors->first() }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\User::all() as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->role === 'admin' ? 'admin' : 'user' }}">{{ $user->role }}</span>
                </td>
                <td>
                    @if($user->is_banned)
                        <span class="badge" style="background-color: rgba(255, 68, 68, 0.2); color: #ff4444;">Banned</span>
                    @else
                        <span class="badge" style="background-color: rgba(0, 200, 81, 0.2); color: #00C851;">Active</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('M d, Y') }}</td>
                <td style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('admin.users.edit', $user) }}" style="text-decoration: none; display: inline-block; border: 1px solid var(--color-border); color: var(--color-text-main); padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">Edit</a>
                    
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.toggle-ban', $user) }}" style="margin: 0;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" style="background: none; border: 1px solid {{ $user->is_banned ? 'var(--color-border)' : '#ff4444' }}; color: {{ $user->is_banned ? 'var(--color-text-main)' : '#ff4444' }}; padding: 0.25rem 0.5rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
                            {{ $user->is_banned ? 'Unban' : 'Ban' }}
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
