<header>
  <nav class="navbar navbar-expand-lg bg-body-tertiary py-1">
    <div class="container flex-grow-1 gap-lg-3">
      <a class="navbar-brand fw-bold logo" href="#home" data-scroll-top="true">
        <img class="img-fluid" src="./assets/images/svg/logo.svg" alt="logo" />
      </a>
      <ul class="navbar-nav d-none d-lg-flex flex-row gap-lg-3">
        <li class="nav-item">
          <a class="nav-link" href="#contact" data-scroll-target="contact">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#gallery" data-scroll-target="gallery">Gallery</a>
        </li>
      </ul>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalLogin">Login</button>
        <button
          class="navbar-toggler shadow-none border-0"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#offcanvasNavbar"
          aria-controls="offcanvasNavbar"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
    </div>
  </nav>
</header>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
  <div class="offcanvas-header border-bottom">
    <a class="navbar-brand fw-bold logo" href="#home" data-offcanvas-scroll-target="home">
      <img class="img-fluid" src="./assets/images/svg/logo.svg" alt="logo" />
    </a>

    <button
      type="button"
      class="btn-close shadow-none"
      data-bs-dismiss="offcanvas"
      aria-label="Close"
    ></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav justify-content-center flex-grow-1 gap-lg-3">
      <li class="nav-item">
        <a class="nav-link" href="#contact" data-offcanvas-scroll-target="contact">Contact</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#gallery" data-offcanvas-scroll-target="gallery">Gallery</a>
      </li>
    </ul>
  </div>
</div>

<div class="modal fade" id="exampleModalLogin" tabindex="-1" aria-labelledby="exampleModalLoginLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLoginLabel">Login</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label for="loginEmail" class="form-label">Email address</label>
            <input type="email" class="form-control" id="loginEmail" />
          </div>
          <div class="mb-3">
            <label for="loginPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="loginPassword" />
          </div>
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="rememberMe" />
            <label class="form-check-label" for="rememberMe">Remember me</label>
          </div>
          <a href="./home.php" class="btn btn-primary w-100 mt-3">Login</a>
        </form>
        <p class="text-center mt-3 mb-0">
          Don't have an account?
          <button
            type="button"
            class="btn btn-link p-0 align-baseline"
            data-bs-toggle="modal"
            data-bs-target="#exampleModalRegister"
            data-bs-dismiss="modal"
          >
            Register
          </button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModalRegister" tabindex="-1" aria-labelledby="exampleModalRegisterLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalRegisterLabel">Register</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label for="registerName" class="form-label">Name</label>
            <input type="text" class="form-control" id="registerName" />
          </div>
          <div class="mb-3">
            <label for="registerEmail" class="form-label">Email address</label>
            <input type="email" class="form-control" id="registerEmail" />
          </div>
          <div class="mb-3">
            <label for="registerPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="registerPassword" />
          </div>
          <div class="mb-3">
            <label for="registerConfirmPassword" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="registerConfirmPassword" />
          </div>
          <button
            type="button"
            class="btn btn-primary w-100 mt-3"
            data-bs-toggle="modal"
            data-bs-target="#exampleModalLogin"
            data-bs-dismiss="modal"
          >
            Register
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
