<nav class="mobile-bottom-nav" aria-label="Navigation principale">
    <a class="mobile-nav-item @if(request()->routeIs('dashboard')) is-active @endif" href="{{ route('dashboard') }}">
        <span class="mobile-nav-emoji">🏠</span>
        <span class="mobile-nav-label">Dashboard</span>
    </a>
    <a class="mobile-nav-item @if(request()->routeIs('tontines.*')) is-active @endif" href="{{ route('tontines.index') }}">
        <span class="mobile-nav-emoji">👥</span>
        <span class="mobile-nav-label">Tontines</span>
    </a>
    <a class="mobile-nav-item @if(request()->routeIs('payments.*')) is-active @endif" href="{{ route('payments.index') }}">
        <span class="mobile-nav-emoji">💳</span>
        <span class="mobile-nav-label">Paiements</span>
    </a>
    <a class="mobile-nav-item @if(request()->routeIs('profile')) is-active @endif" href="{{ route('profile') }}">
        <span class="mobile-nav-emoji">👤</span>
        <span class="mobile-nav-label">Profil</span>
    </a>
</nav>

