@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        .masthead{
            padding-top: 15rem!important;
            padding-bottom: 15rem!important;
            background-image: linear-gradient(rgba(67, 80, 147, 0.65), rgba(0, 0, 0, .65)), url(../assets/img/banneracerca.jpg)!important;
        }
    </style>
@endsection
@section('contenido')
    <header class="masthead">
        <div class="container">

            <div class="masthead-heading text-uppercase">Acerca de</div>

        </div>
    </header>

    <section class="page-section" id="services">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase" style="color: #082271;">Nuestra historia</h2>
                <p style="text-align: justify;">
                 En el año 1995, en la ciudad de Cuitláhuac, Veracruz, se fundó una tienda veterinaria bajo el nombre de "Huellitas" por su propietario, José Luis Pérez, Jose Luis, un apasionante amante de los animales, decidió iniciar en esta tienda con el objetivo de brindar atención de calidad y servicios veterinarios a la comunidad local.
                La tienda veterinaria se estableció en una ubicación conveniente y accesible, con instalaciones diseñadas para atender las necesidades de las mascotas y sus dueños. José Luis Pérez se esforzó por crear un ambiente acogedor
                y amigable, donde los clientes pudieran sentirse cómodos al traer a sus mascotas.

            </div>
            <div class="row text-center">
                <div class="col-md-4">
                        <span class="fa-stack fa-4x"
                         <div><img style="height: 100%" class="rounded-circle img-fluid" src="{{asset('assets/img/about/ante.jpeg')}}" alt="...">
                        </span>
                    <h4 class="my-3" style="color: #082271;">Antecedentes</h4>
                    <p style="text-align: justify;" class="text-muted">Brindar atención veterinaria de calidad: Nuestro equipo de profesionales altamente capacitados se esfuerza por ofrecer servicios veterinarios de excelencia, manteniéndonos actualizados en los avances médicos y las mejores prácticas en el cuidado de animales. Nos aseguramos de utilizar equipos modernos y técnicas avanzadas para garantizar diagnósticos precisos y tratamientos efectivos.</p>
                </div>
                <div class="col-md-4">
                        <span class="fa-stack fa-4x"
                       <div><img style="height: 100%" class="rounded-circle img-fluid" src="{{asset('assets/img/about/mision.png')}}" alt="...">
                        </span>
                    <h4 class="my-3" style="color: #082271;">Misión</h4>
                    <p style="text-align: justify;" class="text-muted">Nuestra misión a 10 años es ser reconocidos como líderes en el cuidado de la salud y el bienestar animal, brindando servicios veterinarios de calidad excepcional y estableciendo relaciones de confianza duraderas con nuestros clientes y sus mascotas. Nos esforzamos por promover una cultura de amor, respeto y compromiso hacia los animales, trabajando en estrecha colaboración con las comunidades locales para crear conciencia sobre la importancia de un cuidado responsable de las mascotas.</p>
                </div>
                <div class="col-md-4">
                        <span class="fa-stack fa-4x"
                     <div><img style="height: 100%" class="rounded-circle img-fluid" src="{{asset('assets/img/about/mision.jpeg')}}" alt="...">
                        </span>
                    <h4 class="my-3" style="color: #082271;">Visión</h4>
                    <p style="text-align: justify;" class="text-muted">En 10 años, nos visualizamos como una clínica veterinaria de renombre en nuestra área, reconocida por nuestra excelencia en el cuidado animal y nuestro compromiso con la innovación y la mejora continua. Buscamos expandir nuestras instalaciones y servicios para atender a una mayor cantidad de mascotas y ofrecer una gama completa de servicios veterinarios integrales.</p>
                </div>
            </div>
        </div>
    </section>


@endsection
