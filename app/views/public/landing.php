<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Match Laboral | Prácticas Profesionales</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --primary: #2563EB;
      --secondary: #F97316;
      --light: #FFFFFF;
      --gray: #E5E7EB;
    }

    body {
      background-color: var(--light);
    }

    .bg-gray {
      background-color: var(--gray);
    }

    .btn-primary {
      background-color: var(--primary);
      border: none;
    }

    .btn-primary:hover {
      background-color: #1E4FD8;
    }

    .btn-secondary {
      background-color: var(--secondary);
      border: none;
    }

    .btn-secondary:hover {
      background-color: #EA580C;
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="#">Match Laboral</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#estudiantes">Estudiantes</a></li>
        <li class="nav-item"><a class="nav-link" href="#empresas">Empresas</a></li>
        <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
        <li class="nav-item">
          <a class="btn btn-primary ms-lg-3" href="/auth/login">Ingresar</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="pt-5 mt-5">
  <div class="container py-5">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="fw-bold text-primary mb-3">
          El match perfecto entre talento y empresa
        </h1>
        <p class="lead mb-4">
          Contratamos practicantes evaluados y los asignamos a empresas que necesitan talento joven, listo para aportar.
        </p>
        <a href="#estudiantes" class="btn btn-primary btn-lg me-2">Soy estudiante</a>
        <a href="#empresas" class="btn btn-secondary btn-lg">Soy empresa</a>
      </div>
      <div class="col-md-6 text-center">
        <img src="/assets/img/hero.svg" class="img-fluid" alt="Match Laboral">
      </div>
    </div>
  </div>
</section>

<!-- CÓMO FUNCIONA -->
<section class="bg-gray py-5">
  <div class="container">
    <h2 class="text-center text-primary fw-bold mb-5">Cómo funciona</h2>
    <div class="row text-center">
      <div class="col-md-4">
        <h5 class="fw-bold">1. Evaluamos</h5>
        <p>Analizamos conocimientos y perfil psicolaboral de cada estudiante.</p>
      </div>
      <div class="col-md-4">
        <h5 class="fw-bold">2. Contratamos</h5>
        <p>Nosotros contratamos al practicante bajo modalidad formal.</p>
      </div>
      <div class="col-md-4">
        <h5 class="fw-bold">3. Asignamos</h5>
        <p>Lo asignamos a la empresa que mejor calce con su perfil.</p>
      </div>
    </div>
  </div>
</section>

<!-- ESTUDIANTES -->
<section id="estudiantes" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 class="text-primary fw-bold">Para estudiantes</h2>
        <ul class="list-unstyled mt-3">
          <li>✔ Evaluaciones profesionales</li>
          <li>✔ Contrato de práctica</li>
          <li>✔ Acompañamiento continuo</li>
          <li>✔ Experiencia real en empresas</li>
        </ul>
        <a href="/auth/register" class="btn btn-primary mt-3">
          Postula a tu práctica
        </a>
      </div>
      <div class="col-md-6 text-center">
        <img src="/assets/img/student.svg" class="img-fluid" alt="Estudiantes">
      </div>
    </div>
  </div>
</section>

<!-- EMPRESAS -->
<section id="empresas" class="bg-gray py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 text-center">
        <img src="/assets/img/company.svg" class="img-fluid" alt="Empresas">
      </div>
      <div class="col-md-6">
        <h2 class="text-primary fw-bold">Para empresas</h2>
        <ul class="list-unstyled mt-3">
          <li>✔ Practicantes evaluados</li>
          <li>✔ Sin vínculo laboral directo</li>
          <li>✔ Ahorro de tiempo y costos</li>
          <li>✔ Seguimiento permanente</li>
        </ul>
        <a href="#contacto" class="btn btn-secondary mt-3">
          Contáctanos
        </a>
      </div>
    </div>
  </div>
</section>

<!-- CTA FINAL -->
<section class="py-5 text-center">
  <div class="container">
    <h2 class="fw-bold text-primary mb-3">
      Conectamos talento con oportunidad
    </h2>
    <p class="mb-4">
      Match Laboral es el puente entre estudiantes preparados y empresas que buscan crecer.
    </p>
    <a href="#contacto" class="btn btn-primary btn-lg">
      Hablemos
    </a>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white py-4">
  <div class="container text-center">
    <p class="mb-1">© 2026 Match Laboral</p>
    <small>Todos los derechos reservados</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>