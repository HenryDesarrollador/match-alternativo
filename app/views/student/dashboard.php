<div class="container py-4">

  <!-- Bienvenida -->
  <div class="mb-4">
    <h3 class="text-primary">
      Bienvenido, <?= $_SESSION['user']['nombre'] ?>
    </h3>
    <p class="text-muted">
      Completa tu perfil para avanzar en el proceso de práctica profesional.
    </p>
  </div>

  <!-- Estado general -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Estado del proceso</h5>

      <span class="badge bg-warning">
        Perfil incompleto
      </span>

      <!-- Luego esto será dinámico -->
    </div>
  </div>

  <!-- Progreso -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Progreso del perfil</h5>

      <div class="progress mb-3">
        <div class="progress-bar bg-primary" style="width: 40%">
          40%
        </div>
      </div>

      <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex justify-content-between">
          Datos personales
          <span class="text-danger">Pendiente</span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          Datos académicos
          <span class="text-danger">Pendiente</span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          Evaluación técnica
          <span class="text-muted">Bloqueada</span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          Evaluación psicolaboral
          <span class="text-muted">Bloqueada</span>
        </li>
      </ul>
    </div>
  </div>

  <!-- Acciones -->
  <div class="row">

    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5>Completar perfil</h5>
          <p>Ingresa tus datos personales y académicos.</p>
          <a href="/student/profile" class="btn btn-primary">
            Completar perfil
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5>Evaluaciones</h5>
          <p>Disponibles una vez que completes tu perfil.</p>
          <button class="btn btn-secondary" disabled>
            Iniciar evaluaciones
          </button>
        </div>
      </div>
    </div>

  </div>

</div>