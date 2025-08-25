<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Hospital Management System')</title>
   <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 
</head>
<body>
  
  {{-- Include guest header --}}
  @include('partials.guest-header')

  <main class="container mt-4">
    @yield('content')
  </main>

  <footer class="bg-light text-center text-muted py-3 mt-5">
    &copy; {{ date('Y') }} Hospital Management System. All rights reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
