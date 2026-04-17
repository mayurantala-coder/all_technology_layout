<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Modern web design template" />
  <meta name="keywords" content="web design, php, bootstrap" />
  <meta name="author" content="Mayur" />
  <link rel="icon" href="./assets/images/svg/logo.svg" />
  <title>Home Page</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/style.css" />
  <link rel="stylesheet" href="./assets/css/media.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/inner-header.php'; ?>

  <main role="main">
    <section class="hero">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h1>Welcome to My Website Home Page...!!!</h1>
            <p>This is a simple responsive layout</p>
          </div>

          <div class="col-12">
            <img src="./assets/images/phone.png" alt="phone" style="width: 100px; height: 100px;" class="mt-5" />
          </div>
        </div>
      </div>
    </section>

    <section>
      <div class="container">
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic praesentium sapiente accusantium, dolorum inventore a
          perspiciatis labore exercitationem earum dolorem laborum dolore totam vel optio quia natus ducimus aspernatur
          placeat distinctio aliquam, incidunt nemo facilis deleniti. Rem minus labore ea accusamus voluptatibus praesentium,
          saepe, asperiores quaerat ipsam porro, iure delectus. Facilis commodi vitae quidem ut eligendi hic? Odio dicta
          veritatis ad cumque esse, neque doloribus, recusandae molestiae error voluptatem ducimus sit, aliquam praesentium
          libero pariatur minus eaque voluptas voluptatibus facilis fugiat.
        </p>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
