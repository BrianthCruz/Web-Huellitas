<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="http://127.0.0.1:8000/home" class="brand-link">
        <img src="{{asset('assets/img/Logos/logo.png')}}" alt="Huellitas logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Huellitas</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image" style="padding-left: 1.4rem">
                <i class="nav-icon fa fa-user"></i>
            </div>
            <div class="info" style="padding: 0px 5px 5px 10px;">
                <a href="http://127.0.0.1:8000/home" class="d-block">Hola {{ Auth::user()->name }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @canany(['Administrador','Trabajador'])
                <li class="nav-header">Menu administrador</li>
                @endcanany

                @can('Trabajador')
                    <li class="nav-item">
                        <a href="{{route('user.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-address-book"></i>
                            <p>
                                Usuarios
                            </p>
                        </a>
                    </li>
                @endcan

                @can('Trabajador')
                    <li class="nav-item">
                        <a href="{{route('cliente.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-users"></i>
                            <p>
                                Clientes
                            </p>
                        </a>
                    </li>
                @endcan

                @can('Trabajador')
                    <li class="nav-item">
                        <a href="" class="nav-link">
                            <i class="nav-icon fa fa-fax"></i>
                            <p>
                                Proveedores
                            </p>
                        </a>
                    </li>
                @endcan

                @can('Trabajador')
                    <li class="nav-item">
                        <a href="{{route('categoria.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-server"></i>
                            <p>
                                Categorias
                            </p>
                        </a>
                    </li>
                @endcan


                @can('Trabajador')
                    <li class="nav-item">
                        <a href="{{route('marca.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Marca
                            </p>
                        </a>
                    </li>
                @endcan

                @canany(['Administrador','Trabajador'])
                    <li class="nav-item">
                        <a href="{{route('producto.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-shopping-bag"></i>
                            <p>
                                Productos
                            </p>
                        </a>
                    </li>
                @endcanany

                @canany(['Administrador','Trabajador'])
                    <li class="nav-item">
                        <a href="{{route('mns.index')}}" class="nav-link">
                            <i class="nav-icon far fa-envelope"></i>
                            <p>
                                Mensajes
                            </p>
                        </a>
                    </li>
                @endcanany

                @can('Cliente')
                    <li class="nav-header">Menu cliente</li>
                @endcan

                @can('Cliente')
                    <li class="nav-item">
                        <a href="{{route('carrito.index')}}" class="nav-link">
                            <i class="nav-icon fa fa-shopping-bag"></i>
                            <p>
                                Productos
                            </p>
                        </a>
                    </li>
                @endcan


                @can('Cliente')
                    <li class="nav-item">
                        <a href="{{route('carrito.showdata')}}" class="nav-link">
                            <i class="nav-icon fa fa-shopping-cart"></i>
                            <p>
                                Carrito
                            </p>
                        </a>
                    </li>
                @endcan


                @can('Cliente')
                    <li class="nav-item">
                        <a href="{{route('carrito.historial')}}" class="nav-link">
                            <i class="nav-icon fa fa-history"></i>
                            <p>
                                Historial de compra
                            </p>
                        </a>
                    </li>
                @endcan

                @can('Cliente')
                    <li class="nav-item">
                        <a href="{{route('cliente.configuracion')}}" class="nav-link">
                            <i class="nav-icon fa fa-shopping-bag"></i>
                            <p>
                                Configuración
                            </p>
                        </a>
                    </li>
                @endcan

                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link"
                       onclick="event.preventDefault();
                       document.getElementById('logout-form').submit();" class="dropdown-item">
                        <!-- Message Start -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            {{ csrf_field() }}
                        </form>
                        <i class="nav-icon fas fa-door-open"></i>
                        <p>Cerrar sesión</p>
                        <!-- Message End -->
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
