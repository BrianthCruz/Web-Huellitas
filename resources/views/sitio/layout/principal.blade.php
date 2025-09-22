<!DOCTYPE html>
<html lang="en">
<head>
    @include('sitio.includes.head')
    @yield('custom_css')
</head>
<body id="page-top">
<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    @include('sitio.includes.menu')
</nav>
<!-- Masthead-->
@yield('contenido')
<!-- Services-->
<!-- Footer-->
<footer class="footer py-4">
    @include('sitio.includes.footer')
</footer>
@include('sitio.includes.script')
</body>
</html>

