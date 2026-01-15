<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">

      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="text-center text-primary mb-4">Ingreso</h4>

          <form method="post" action="/auth/authenticate">
            <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
            <input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>

            <button class="btn btn-primary w-100">Ingresar</button>
          </form>

          <div class="text-center mt-3">
            <a href="/auth/register">Crear cuenta</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>