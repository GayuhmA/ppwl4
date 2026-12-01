<nav class="border-bottom py-3">
    <div class="container d-flex flex-wrap gap-3">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('education') }}">Education</a>
        <a href="{{ route('portfolio.projects') }}">Projects</a>
        <a href="{{ route('contact') }}">Contact</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if (auth()->user()->email === 'admin@example.com')
                <a href="{{ route('projects.index') }}">Kelola Projects</a>
                <a href="{{ route('skills.index') }}">Skills</a>
                <a href="{{ route('experiences.index') }}">Experiences</a>
                <a href="{{ route('educations.index') }}">Educations</a>
                <a href="{{ route('contacts.index') }}">Messages</a>
            @endif

            <a href="{{ route('profile-saya') }}">Profil Saya</a>

            <span class="ms-auto">Halo, {{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="ms-auto">Login</a>
        @endauth
    </div>
</nav>
