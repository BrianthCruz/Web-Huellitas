<div class="container">
    <a class="navbar-brand" href="#page-top"><img src="{{asset('assets/img/Logos/logo.png')}}"alt="..." /></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars ms-1"></i>
    </button>
    <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
            <li class="nav-item"><a class="nav-link" href="{{route('sitio.inicio')}}">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('sitio.acerca')}}">Acerca de</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('sitio.producto')}}">Productos</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('sitio.servicios')}}">Servicios</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('sitio.promociones')}}">Promociones</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('sitio.contacto')}}">Contacto</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('login')}}">Ingresar</a></li>
        </ul>
    </div>
</div>
