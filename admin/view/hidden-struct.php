<?php
require 'left.php';
require 'authen.php';
?>
<section class="right col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Hidden Pacts</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <?php
            // Initialize TableGen
            $showTable = new TableGen();
            $showTable->createCol(['Deal Id', 'Title', 'Price', 'Status', 'Edit', 'Delete', 'Show']);

            while($pact = $listDeals->fetch(PDO::FETCH_ASSOC)){
                if($pact['state'] == 'cloak'){
                    $pact['title'] = $pact['title'];
                    $pact['price'] = '£'.$pact['price'];
                    $pact['state'] = $pact['state'];

                    $edit   = '<a class="btn btn-primary btn-sm" href="editdeal&id=' . $pact['id'] . '">Edit</a>';
                    $remove = '<a class="btn btn-danger btn-sm" href="delpact&id=' . $pact['id'] . '" onclick="return confirm(\'Are you sure you want to delete this pact?\');">Delete</a>';
                    $show   = '<a class="btn btn-success btn-sm" href="show&id='.$pact['id'].'">Show</a>';

                    array_push($pact, $edit, $remove, $show);

                    // Remove unnecessary fields
                    unset($pact['categoryId']);
                    unset($pact['description']);
                    unset($pact['stock']);
                    unset($pact['priceband']);

                    $showTable->getRow($pact);
                }
            }

            echo $showTable->setHTML();
            ?>
        </table>
    </div>
</section>
