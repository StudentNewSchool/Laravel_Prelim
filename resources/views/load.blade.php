<!DOCTYPE html>
<html>
<head>
    <title>Load</title>
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">Prelim</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/load">Load</a></li>
        <li class="nav-item"><a class="nav-link" href="/record">Record</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h1>Load Page</h1>
  <p>This page uses locally installed Bootstrap.</p>
</div>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>