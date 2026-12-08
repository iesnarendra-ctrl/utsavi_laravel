{{-- Admin login (/utpanel/login). 2026-12-08: own page in the Uthsavi brand colours (public/css/admin-login.css)
     instead of the Breeze/Tailwind layout; same form fields, route, CSRF token and error messages as before. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Admin Login | Uthsavi</title>
<link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('css/admin-login.css') }}?v=1">
</head>
<body>
<main class="ut-login">
  <section class="ut-brand" aria-hidden="true">
    <div class="ut-brand-logo"><img src="{{ asset('images/flogo.png') }}" alt=""></div>
    <div class="ut-brand-copy">
      <span class="ut-eyebrow">Admin Panel</span>
      <h1>Handcrafted in Jaipur,<br>managed from here.</h1>
      <p>Products, collections, blogs and enquiries for the Uthsavi website.</p>
    </div>
    <div class="ut-brand-foot">&copy; {{ date('Y') }} Uthsavi</div>
  </section>

  <section class="ut-form-side">
    <div class="ut-card">
      <h2>Welcome back</h2>
      <p class="ut-sub">Sign in to the Uthsavi admin panel.</p>

      @if (session('status'))
        <p class="ut-status" role="status">{{ session('status') }}</p>
      @endif

      <form method="POST" action="{{ route('admin.login') }}" novalidate>
        @csrf

        <div class="ut-field">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
            @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
          @foreach ($errors->get('email') as $message)
            <p class="ut-error" id="email-error">{{ $message }}</p>
          @endforeach
        </div>

        <div class="ut-field">
          <label for="password">Password</label>
          <div class="ut-input-wrap">
            <input id="password" type="password" name="password" required autocomplete="current-password"
              @if($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif>
            <button type="button" class="ut-toggle" id="toggle-password" aria-controls="password" aria-pressed="false">Show</button>
          </div>
          @foreach ($errors->get('password') as $message)
            <p class="ut-error" id="password-error">{{ $message }}</p>
          @endforeach
        </div>

        <button type="submit" class="ut-btn">Log in</button>
      </form>

      <p class="ut-card-foot"><a href="{{ url('/') }}">&larr; Back to website</a></p>
    </div>
  </section>
</main>

<script>
(function () {
  var btn = document.getElementById('toggle-password');
  var input = document.getElementById('password');
  btn.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? 'Hide' : 'Show';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
})();
</script>
</body>
</html>
