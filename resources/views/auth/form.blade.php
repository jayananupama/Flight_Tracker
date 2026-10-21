<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f9f6">
    <title>{{ $mode === 'register' ? 'Create your account' : 'Log in' }} — Wayfare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <header class="site-header auth-header">
        <a class="brand" href="{{ route('home') }}" aria-label="Wayfare home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none"><path d="M4 18.2 28 6l-8.1 21-4.3-8.1L4 18.2Z" fill="currentColor"/><path d="m15.6 18.9 5.2-5.4" stroke="#f8f9f6" stroke-width="1.7" stroke-linecap="round"/></svg>
            </span>
            <span>wayfare<span class="brand-period">.</span></span>
        </a>
        <div class="auth-header-actions">
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode" title="Switch to dark mode">
                <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.1 15.2A8.4 8.4 0 0 1 8.8 3.9 8.5 8.5 0 1 0 20.1 15.2Z"/></svg>
                <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
            </button>
            <a class="auth-back-link" href="{{ route('home') }}">← Back to exploring</a>
        </div>
    </header>
    <main class="auth-main">
        <section class="auth-card" aria-labelledby="auth-title">
            <div class="auth-art">
                <span class="section-kicker">A WORLD OF POSSIBILITIES</span>
                <span class="auth-art-mark" aria-hidden="true">✳</span>
                <div>
                    <p>Good trips start<br>with <em>good company.</em></p>
                    <span>Keep your plans close. Keep the world open.</span>
                </div>
            </div>
            <div class="auth-form-panel">
                <span class="section-kicker">{{ $mode === 'register' ? 'YOUR NEXT CHAPTER' : 'WELCOME BACK' }}</span>
                <h1 id="auth-title">{{ $mode === 'register' ? 'Create your account' : 'Sign in to Wayfare' }}</h1>
                <p class="auth-intro">{{ $mode === 'register' ? 'Save your plans and make every journey yours.' : 'Your next adventure is right where you left it.' }}</p>

                @if ($errors->any())
                    <div class="auth-errors" role="alert">
                        <strong>Please check the details below.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="auth-form" method="POST" action="{{ $mode === 'register' ? route('register') : route('login') }}">
                    @csrf
                    @if ($mode === 'register')
                        <label class="auth-field" for="name">
                            <span>YOUR NAME</span>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
                        </label>
                    @endif
                    <label class="auth-field" for="email">
                        <span>EMAIL ADDRESS</span>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required @if ($mode === 'login') autofocus @endif>
                    </label>
                    <label class="auth-field" for="password">
                        <span>PASSWORD</span>
                        <input id="password" name="password" type="password" autocomplete="{{ $mode === 'register' ? 'new-password' : 'current-password' }}" required @if ($mode === 'register') minlength="8" @endif>
                    </label>
                    @if ($mode === 'register')
                        <label class="auth-field" for="password_confirmation">
                            <span>CONFIRM PASSWORD</span>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                        </label>
                    @else
                        <label class="auth-remember"><input type="checkbox" name="remember" value="1"><span>Keep me signed in</span></label>
                    @endif
                    <button class="button button-accent auth-submit" type="submit">{{ $mode === 'register' ? 'Create account' : 'Log in' }} <span aria-hidden="true">↗</span></button>
                </form>

                <p class="auth-switch">
                    {{ $mode === 'register' ? 'Already have an account?' : 'New to Wayfare?' }}
                    <a href="{{ $mode === 'register' ? route('login') : route('register') }}">{{ $mode === 'register' ? 'Log in' : 'Create an account' }}</a>
                </p>
                <p class="auth-security"><span aria-hidden="true">✓</span> Your password is securely encrypted before it is saved.</p>
            </div>
        </section>
    </main>
    <footer class="auth-footer">© {{ date('Y') }} Wayfare · Made for the curious</footer>
</body>
</html>
