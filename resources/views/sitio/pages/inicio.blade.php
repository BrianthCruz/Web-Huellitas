@extends('sitio.layout.principal')

@section('contenido')
    <header class="masthead">
        <div class="container">

                    <div class="masthead-heading text-uppercase">Huellita</div>
            <div class="masthead-subheading">Una mascota saludable es una mascota feliz</div>

        </div>
    </header>
    <section class="page-section" id="about">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase" style="color: #082271;">¿Qué ofrecemos?</h2>
                <h3 class="section-subheading text-muted">Le ofrecemos servicios y productos de la mejor calidad</h3>
            </div>
            <ul class="timeline">
                <li>
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{asset('assets/img/about/consulta.jpeg')}}" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">

                            <h4 class="subheading" style="color: #082271;">Consultas médicas</h4>
                        </div>
                        <div class="timeline-body">
                            <p style="text-align: justify"class="text-muted">Consultas con veterinario especialista las 24 horas del día, la atención que su mascota merece</p></div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{asset('assets/img/about/estetica.jpeg')}}" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4 class="subheading" style="color: #082271;">Estética canina</h4>
                        </div>
                        <div class="timeline-body"><p style="text-align: justify"class="text-muted">Le ofrecemos la mejor imagen para su mascota y al mejor precio</p></div>
                    </div>
                </li>
                <li>
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{asset('assets/img/about/alimentos.jpeg')}}" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4 class="subheading" style="color: #082271;">Alimento para tu mascota</h4>
                        </div>
                        <div class="timeline-body"><p style="text-align: justify"class="text-muted">Ofrecemos alimentos de excelente calidad y con los nutrientes necesarios para tu mascota</p></div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="{{asset('assets/img/about/juguete.jpeg')}}" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4 class="subheading" style="color: #082271;">Juguetes para tu mascota</h4>
                        </div>
                        <div class="timeline-body"><p style="text-align: justify" class="text-muted">Asegura la diversión para tu mascota con los mejores juguetes</p></div>
                    </div>
                </li>
            </ul>
            <div style="text-align: center; margin-top: 3rem;color: #082271">
                <h2>
                    ¡Gracias
                    <br>
                    Por Tu
                    <br>
                    Preferencia!
                </h2>
            </div>
        </div>
    </section>


@endsection
