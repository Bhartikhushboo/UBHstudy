<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Clariva - Study smarter. Score higher.')</title>
  <meta name="description" content="Topic-wise practice papers, solved guides and worksheets for Class 9 & 10 — free, forever.">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container flex justify-between items-center" style="width: 100%; @yield('nav_style')">
      <a href="{{ route('home') }}" class="logo">Clariva.</a>
      <div class="nav-links">
        <a href="{{ route('viewer') }}" style="@yield('nav_study_style')">Study Material</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>
      </div>
      <div>
        @yield('nav_action')
      </div>
    </div>
  </nav>

  @yield('content')

  @if(!View::hasSection('hide_footer'))
  <!-- Footer -->
  <footer class="footer">
    <div class="container flex justify-between items-center" style="flex-wrap: wrap; gap: var(--spacing-md);">
      <div>
        <div class="logo" style="margin-bottom: var(--spacing-xs);">Clariva.</div>
        <p class="text-secondary" style="font-size: 14px;">Made for Indian students, CBSE Class 9 & 10</p>
      </div>
      <div class="nav-links" style="display: flex;">
        <a href="{{ route('viewer') }}">Study Material</a>
        <a href="{{ route('about') }}">About</a>
        <a href="#">Privacy</a>
        <a href="{{ route('contact') }}">Contact</a>
      </div>
    </div>
  </footer>
  @endif

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
