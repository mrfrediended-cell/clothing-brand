@extends('admin.layout')

@section('title', 'Frontend Styling')

@section('content')
<div class="admin-card">
    <h2>Hero Section Configuration</h2>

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

    <form style="margin-top: 1.5rem;" method="POST" action="{{ route('admin.frontend.update') }}">
        @csrf
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Hero Title</label>
            <input type="text" name="hero_title" value="{{ \App\Models\Setting::get('hero_title', 'Redefine Your Style') }}" style="width: 100%; max-width: 500px; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Hero Subtitle</label>
            <textarea name="hero_subtitle" rows="3" style="width: 100%; max-width: 500px; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">{{ \App\Models\Setting::get('hero_subtitle', 'Experience the pinnacle of luxury fashion. Deep tones. Rich gold.') }}</textarea>
        </div>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Hero Background Image URL (relative to public)</label>
            <input type="text" name="hero_background_image" value="{{ \App\Models\Setting::get('hero_background_image', 'assets/images/hero.png') }}" style="width: 100%; max-width: 500px; padding: 0.75rem; background-color: var(--color-bg-alternate); border: 1px solid var(--color-border); color: var(--color-text-main); border-radius: 4px; font-family: var(--font-body);">
        </div>
        <button type="submit" style="background-color: var(--color-gold); color: #000; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; font-family: var(--font-body); font-weight: 600; cursor: pointer;">Save Changes</button>
    </form>
</div>

<div class="admin-card" style="animation-delay: 0.1s;">
    <h2>Theme Colors</h2>
    <p style="color: var(--color-text-muted); margin-bottom: 1rem; font-size: 0.875rem;">Note: Theme colors are currently locked to the AURA CSS variables.</p>
    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
        <div>
            <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Primary Accent</label>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 30px; height: 30px; background-color: var(--color-gold); border-radius: 4px;"></div>
                <span>#d4af37</span>
            </div>
        </div>
        <div style="margin-left: 2rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-muted);">Background Main</label>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 30px; height: 30px; background-color: #050505; border: 1px solid var(--color-border); border-radius: 4px;"></div>
                <span>#050505</span>
            </div>
        </div>
    </div>
</div>
@endsection
