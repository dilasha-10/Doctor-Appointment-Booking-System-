@extends('layouts.app')

@section('title', 'Find Doctors')

@section('content')
<div style="padding: 32px 48px;">

    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 26px; font-weight: 700; margin-bottom: 4px;">Find a Doctor</h1>
        <p style="color: var(--muted); font-size: 14px;">Browse by specialty or search by name</p>
    </div>

    <form method="GET" action="/categories" style="display:flex; gap: 10px; margin-bottom: 24px;">
        <input class="input" type="text" name="search" placeholder="Search doctors..." value="{{ $search }}" style="max-width: 320px;">
        <button class="btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
    </form>

    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 32px;">
        <a href="/categories" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:99px;font-size:13px;border:1px solid {{ $selected === 'all' ? 'var(--blue)' : 'var(--border2)' }};background:{{ $selected === 'all' ? 'rgba(74,158,255,0.12)' : 'transparent' }};color:{{ $selected === 'all' ? 'var(--blue)' : 'var(--muted)' }};text-decoration:none;">
            <i class="fa fa-th"></i> All
        </a>
        @foreach($categories as $cat)
        <a href="/categories?category={{ urlencode($cat['name']) }}" style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:99px;font-size:13px;border:1px solid {{ $selected === $cat['name'] ? 'var(--blue)' : 'var(--border2)' }};background:{{ $selected === $cat['name'] ? 'rgba(74,158,255,0.12)' : 'transparent' }};color:{{ $selected === $cat['name'] ? 'var(--blue)' : 'var(--muted)' }};text-decoration:none;">
            <i class="fa {{ $cat['icon'] ?? 'fa-stethoscope' }}"></i> {{ $cat['name'] }}
        </a>
        @endforeach
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
        @forelse($doctors as $doctor)
        <div class="card" style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;align-items:center;gap:14px;">
                <div class="avatar-circle" style="width:48px;height:48px;font-size:14px;flex-shrink:0;">
                    {{ strtoupper(substr($doctor['name'], 4, 2)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:15px;">{{ $doctor['name'] }}</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">{{ $doctor['category'] }}</div>
                </div>
                <span class="badge {{ $doctor['available'] ? 'badge-confirmed' : 'badge-cancelled' }}">
                    {{ $doctor['available'] ? 'Available' : 'Unavailable' }}
                </span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;padding-top:10px;border-top:1px solid var(--border);">
                <div style="display:flex;gap:16px;">
                    <span style="font-size:13px;color:var(--muted);"><i class="fa fa-star" style="color:var(--yellow);"></i> {{ $doctor['rating'] }}</span>
                    <span style="font-size:13px;color:var(--muted);">RM {{ $doctor['fee'] }}</span>
                </div>
                @if($doctor['available'])
                    <a href="/booking/confirm" class="btn-primary" style="padding:7px 18px;font-size:13px;">Book</a>
                @else
                    <button class="btn-secondary" disabled style="padding:7px 18px;font-size:13px;opacity:0.4;cursor:not-allowed;">Unavailable</button>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state" style="grid-column:1/-1;">
            <i class="fa fa-user-doctor"></i>
            <p>No doctors found.</p>
            <a href="/categories" class="btn-primary">Clear filters</a>
        </div>
        @endforelse
    </div>
</div>
@endsection