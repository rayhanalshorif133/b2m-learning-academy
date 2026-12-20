<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>@yield('title', 'Admin') · B2M Learning Academy</title>
  <link rel="icon" type="image/png" href="{{ asset('branding/logo.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@600;700;800&family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --green-900: #0A3517;
      --green-800: #0F4A20;
      --green-700: #14532D;
      --green-500: #2FA84F;
      --ink: #10231A;
      --muted: #5B6B62;
      --line: #DCE6DF;
      --bg: #F4F8F5;
      --danger: #B42318;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Hind Siliguri', 'Inter', sans-serif;
      color: var(--ink);
      background: var(--bg);
      min-height: 100vh;
      -webkit-font-smoothing: antialiased;
    }
    h1, h2, h3 { font-family: 'Anek Bangla', 'Inter', sans-serif; line-height: 1.2; }
    a { color: var(--green-700); }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
      border: 0; border-radius: 10px; cursor: pointer;
      font: 600 1rem 'Hind Siliguri', 'Inter', sans-serif;
      padding: .8rem 1.25rem; text-decoration: none;
      transition: background .15s ease;
    }
    .btn-primary { background: var(--green-700); color: #fff; }
    .btn-primary:hover { background: var(--green-800); }
    .btn-ghost { background: transparent; color: var(--green-700); border: 1px solid var(--line); }
    .btn-ghost:hover { background: #E9F2EC; }
    :focus-visible { outline: 3px solid var(--green-500); outline-offset: 2px; }
  </style>
  @stack('styles')
</head>
<body>
  @yield('body')
  @stack('scripts')
</body>
</html>
