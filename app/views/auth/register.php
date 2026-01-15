<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="text-center text-primary mb-4">
            Registro de estudiante
          </h4>

          <form method="post" action="/auth/store">

            <div class="row">
              <div class="col-md-6 mb-3">
                <input class="form-control" name="nombres" placeholder="Nombres" required>
              </div>
              <div class="col-md-6 mb-3">
                <input class="form-control" name="apellidos" placeholder="Apellidos" required>
              </div>
            </div>

            <input class="form-control mb-3" name="rut" placeholder="RUT" required>
            <input class="form-control mb-3" name="telefono" placeholder="Teléfono">

            <hr>

            <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
            <input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>

            <button class="btn btn-primary w-100">
              Registrarme
            </button>
          </form>

          <div class="text-center mt-3">
            <a href="/auth/login">¿Ya tienes cuenta? Inicia sesión</a>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>