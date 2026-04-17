<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header>
  <nav class="navbar navbar-expand-lg bg-body-tertiary py-1">
    <div class="container flex-grow-1 gap-lg-3">
      <a class="navbar-brand fw-bold logo" href="./home.php">
        <img class="img-fluid" src="./assets/images/svg/logo.svg" alt="logo" />
      </a>

      <ul class="navbar-nav d-none d-lg-flex flex-row gap-lg-3">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'home.php' ? 'active' : '' ?>" href="./home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="./about.php">About</a>
        </li>
      </ul>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#exampleModalLogOut">Logout</button>
        <button
          class="navbar-toggler shadow-none border-0"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#offcanvasInnerNavbar"
          aria-controls="offcanvasInnerNavbar"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
    </div>
  </nav>
</header>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasInnerNavbar" aria-labelledby="offcanvasInnerNavbarLabel">
  <div class="offcanvas-header border-bottom">
    <a class="nav-link navbar-brand fw-bold logo" href="./home.php" data-bs-dismiss="offcanvas">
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
        <a class="nav-link <?= $currentPage === 'home.php' ? 'active' : '' ?>" href="./home.php" data-bs-dismiss="offcanvas">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="./about.php" data-bs-dismiss="offcanvas">About</a>
      </li>
    </ul>
  </div>
</div>

<div class="modal fade" id="exampleModalLogOut" tabindex="-1" aria-labelledby="exampleModalLogOutLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLogOutLabel">Logout</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-center mt-3 mb-0">Are you sure you want to logout?</p>
        <a href="./index.php" class="btn btn-primary w-100 mt-3">Logout</a>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const offcanvasElement = document.getElementById("offcanvasInnerNavbar");
    if (!offcanvasElement || typeof bootstrap === "undefined" || !bootstrap.Offcanvas) {
      return;
    }

    const offcanvasLinks = offcanvasElement.querySelectorAll(".nav-link");
    offcanvasLinks.forEach(function (link) {
      link.addEventListener("click", function (event) {
        const targetHref = link.getAttribute("href");
        if (!targetHref || targetHref === "#") {
          return;
        }

        event.preventDefault();
        const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(offcanvasElement);
        const handleHidden = function () {
          offcanvasElement.removeEventListener("hidden.bs.offcanvas", handleHidden);
          window.location.href = targetHref;
        };

        offcanvasElement.addEventListener("hidden.bs.offcanvas", handleHidden);
        offcanvasInstance.hide();
      });
    });
  });
</script>
