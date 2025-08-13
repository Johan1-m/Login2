<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Bootstrap</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilo.css">

</head>
<body>
  <section class="vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-xl-5">
          <div class="card p-4">
            <div class="text-center mb-4">
              <img src="./imagenes/logo.jpg" reference="imagenes"
                   alt="logo" class="img-fluid mb-3" style="max-height: 200px;">
              <h3 class="fw-bold">Welcome Back</h3>
              <p class="text-muted">Sign in to continue</p>
            </div>

            <div class="d-flex justify-content-center gap-2 mb-4">
              <button type="button" class="btn btn-outline-primary btn-sm"><i class="fab fa-facebook-f"></i></button>
              <button type="button" class="btn btn-outline-info btn-sm"><i class="fab fa-twitter"></i></button>
              <button type="button" class="btn btn-outline-danger btn-sm"><i class="fab fa-google"></i></button>
            </div>

            <div class="divider"><span>OR</span></div>

            <form action= "validar.php" method="POST">
              <div class="mb-3">
                <label for="usuario" class="form-label">usuario address</label>
                <input type="text" name="usuario" class="form-control" placeholder="Enter a valid usuario address">
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="clave" class="form-control" placeholder="Enter password">
              </div>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="remember">
                  <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="#" class="text-decoration-none">Forgot password?</a>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Login</button>
              </div>
            </form>

            <p class="text-center mt-4 mb-0">
              Don't have an account? <a href="#" class="text-primary fw-bold">Register</a>
            </p>
          </div>

          <div class="text-center text-white mt-4">
            <p class="mb-1">&copy; 2025. All rights reserved.</p>
            <div>
              <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
              <a href="#" class="text-white me-3"><i class="fab fa-google"></i></a>
              <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
