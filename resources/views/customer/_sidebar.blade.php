@php
    $u = auth()->user();
    $uName = $u?->name ?: 'Welcome';
    $parts = preg_split('/\s+/', trim($uName));
    $initials = strtoupper(mb_substr($parts[0] ?? 'U', 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
@endphp

<div class="col-lg-3">
    <div class="utsav-acc-sidebar">
        <div class="utsav-acc-profile">
            <div class="utsav-acc-avatar">
                @if(!empty($u?->avatar))
                    <img src="{{ $u->avatar_url }}" alt="{{ $uName }}">
                @else
                    {{ $initials }}
                @endif
            </div>
            <div class="flex-grow-1 min-width-0">
                <div class="utsav-acc-name">{{ $uName }}</div>
                <div class="utsav-acc-sub">{{ $u?->email ?: $u?->phone }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="d-lg-none ms-auto">
                @csrf
                <button type="submit" class="utsav-acc-mob-logout" title="Logout">
                    <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
                </button>
            </form>
        </div>

        <nav class="utsav-acc-nav">
            @foreach([
                ['route' => 'account.dashboard', 'match' => 'account.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard', 'short' => 'Dashboard'],
                ['route' => 'account.orders',    'match' => 'account.orders*',   'icon' => 'box-seam',     'label' => 'My Orders', 'short' => 'Orders'],
                ['route' => 'account.profile',   'match' => 'account.profile',   'icon' => 'person',       'label' => 'Profile',   'short' => 'Profile'],
                ['route' => 'account.addresses', 'match' => 'account.addresses', 'icon' => 'geo-alt',      'label' => 'Addresses', 'short' => 'Address'],
                ['route' => 'wishlist.index',    'match' => 'wishlist.index',    'icon' => 'heart',        'label' => 'Wishlist',  'short' => 'Wishlist'],
            ] as $item)
            <a href="{{ route($item['route']) }}" class="utsav-acc-link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}">
                <span class="utsav-acc-link-ico"><i class="bi bi-{{ $item['icon'] }}"></i></span>
                <span class="d-none d-lg-inline">{{ $item['label'] }}</span>
                <span class="d-lg-none utsav-acc-tab-lbl">{{ $item['short'] }}</span>
            </a>
            @endforeach

            <form method="POST" action="{{ route('logout') }}" class="d-none d-lg-block">
                @csrf
                <button class="utsav-acc-link utsav-acc-logout">
                    <span class="utsav-acc-link-ico"><i class="bi bi-box-arrow-right"></i></span>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>
</div>
