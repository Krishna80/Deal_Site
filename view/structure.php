<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?></title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Your custom styles -->
  <link rel="stylesheet" href="../styles.css">
</head>

<body>
  <!-- HEADER -->
  <header class="bg-warning py-3 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <img src="../images/logo.png" alt="Deal Site Logo" class="img-fluid rounded me-3" style="height:80px;">
        <h1 class="h3 m-0 fw-bold">Syauli Bazar</h1>
      </div>
      <p class="m-0 fw-semibold text-dark">All the best deals on the internet!</p>
    </div>
  </header>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="home">Home</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="deals">Our Deals</a></li>
          <li class="nav-item"><a class="nav-link" href="about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="enquiries">Make an Enquiry</a></li>
          <li class="nav-item"><a class="nav-link" href="faq">FAQs</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="../admin/public-html">Admin Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  

  <!-- MAIN CONTENT -->
  <main class="container my-5">
    <?php echo $item; ?>
  </main>

  <!-- FOOTER -->
  <footer class="bg-warning text-dark text-center py-3 mt-5">
    &copy; Syauli Bazar <?php echo date("Y"); ?>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
