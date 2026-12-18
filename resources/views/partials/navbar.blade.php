<header class="site-header">
    <nav class="container site-nav" aria-label="Navigasi utama">
        <a class="site-brand" href="{{ route('home') }}">Portfolio<span>.</span></a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="Buka navigasi">
            <span class="nav-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
            <span>Menu</span>
        </button>
        <div class="site-nav-links" id="site-navigation">
            <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif>Tentang</a>
            <a href="{{ route('education') }}" @class(['is-active' => request()->routeIs('education')]) @if(request()->routeIs('education')) aria-current="page" @endif>Pendidikan</a>
            <a href="{{ route('portfolio.projects') }}" @class(['is-active' => request()->routeIs('portfolio.projects*')]) @if(request()->routeIs('portfolio.projects*')) aria-current="page" @endif>Project</a>
            <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact*')]) @if(request()->routeIs('contact*')) aria-current="page" @endif>Kontak</a>

            @auth
                <a href="{{ route('dashboard') }}" @class(['is-active' => request()->routeIs('dashboard')])>Dashboard</a>
                @if (auth()->user()->role === 'admin')
                    <details class="admin-menu" @if(request()->routeIs('projects.*', 'categories.*', 'technologies.*', 'skills.*', 'experiences.*', 'educations.*', 'contacts.*')) open @endif>
                        <summary @class(['is-active' => request()->routeIs('projects.*', 'categories.*', 'technologies.*', 'skills.*', 'experiences.*', 'educations.*', 'contacts.*')])>Kelola</summary>
                        <div class="admin-menu-links">
                            <a href="{{ route('projects.index') }}">Project</a>
                            <a href="{{ route('categories.index') }}">Kategori</a>
                            <a href="{{ route('technologies.index') }}">Teknologi</a>
                            <a href="{{ route('skills.index') }}">Skill</a>
                            <a href="{{ route('experiences.index') }}">Pengalaman</a>
                            <a href="{{ route('educations.index') }}">Pendidikan</a>
                            <a href="{{ route('contacts.index') }}">Pesan</a>
                        </div>
                    </details>
                @endif
                <a href="{{ route('profile-saya') }}" @class(['is-active' => request()->routeIs('profile*', 'profile-saya')])>Profil</a>
                <span class="nav-user">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-login">Masuk</a>
            @endauth
        </div>
    </nav>
</header>
