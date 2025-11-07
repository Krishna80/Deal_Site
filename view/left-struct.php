<section class="left mb-4">
    <?php require '../js/alert.js'; ?>
    <?php require '../connect/connect.php'; ?>

    <div class="dropdown">
        <button class="btn btn-dark dropdown-toggle w-100" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            Select Category
        </button>
        <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
			<!-- View All -->
            <li><a class="dropdown-item" href="deals?category=all">View All</a></li>
            <?php
            // Fetch categories
            $listDealM = new MySql($pdo, 'categories');
            $print = $listDealM->lookAll();

            foreach ($print as $line) {
                $name = $line['name'];
                $filename = '../controller/' . $line['name'] . '.php';

                if (file_exists($filename)) {
                    echo '<li><a class="dropdown-item" href="'.$name.'">'.$name.'</a></li>';
                } else {
                    echo '<li><a class="dropdown-item text-muted" href="javascript:AlertMsg();">'.$name.'</a></li>';
                }
            }
            ?>
        </ul>
    </div>
</section>
