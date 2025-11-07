<!-- admin panel main template -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../../styles.css"/>
    <
</head>
<body>
    <!-- Header -->
    <header class="bg-warning py-3 mb-3 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <img src="../../images/logo.png" alt="Logo" class="rounded" style="height:80px;">
            <aside>
                <p class="m-0 fw-bold">All the best Deals on the internet!</p>
            </aside>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-dark mb-4">
        <div class="container">
            <ul class="nav nav-pills flex-column flex-sm-row">
                <li class="nav-item"><a class="nav-link text-white" href="admin">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="deals">Our Deals</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="about">About Us</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="enquiries">Customer Enquiries</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="faq">FAQs</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="addstaff">Add Account</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="adoffer">Add Offer</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="logout">Log Out</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container admin mb-5">
        <div class="row">
            <div class="col-12">
                <?php echo $item; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-warning text-center py-3 fixed-bottom">
        &copy; Del's Deals <?php echo date("Y"); ?>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>