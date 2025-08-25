<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'HMS')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>
  @include('partials.header')

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-2 p-0">
        {{-- @include('partials.sidebar') --}}
      </div>
      <div class="col-md-10 p-4">
        @include('partials.breadcrumbs')
        @include('partials.alerts')
        @yield('content')
      </div>
    </div>
  </div>

  @include('partials.footer')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
