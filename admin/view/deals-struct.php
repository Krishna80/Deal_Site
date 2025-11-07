<?php
require 'left.php';
require 'authen.php';
?>
<section class="right col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Deals</h2>
        <a class="btn btn-success" href="adddeal">Add New Deal</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <?php
            // Initialize TableGen
            $showTable = new TableGen();
            $showTable->createCol(['Deal Id', 'Title', 'Price', 'State', 'Edit', 'Delete', 'Hide']);

            while($deal = $listDeals->fetch(PDO::FETCH_ASSOC)){
                if($deal['state'] == 'view'){
                    $deal['title'] = $deal['title'];
                    $deal['price'] = '£'.$deal['price'];
                    $deal['state'] = $deal['state'];

                    $edit   = '<a class="btn btn-primary btn-sm" href="editdeal&id=' . $deal['id'] . '">Edit</a>';
                    $remove = '<a class="btn btn-danger btn-sm" href="deldeal&id=' . $deal['id'] . '" onclick="return confirm(\'Are you sure you want to delete this deal?\');">Delete</a>';
                    $hide   = '<a class="btn btn-warning btn-sm" href="hide&id='.$deal['id'].'">Hide</a>';

                    array_push($deal, $edit, $remove, $hide);

                    // Remove unnecessary fields
                    unset($deal['categoryId']);
                    unset($deal['description']);
                    unset($deal['stock']);
                    unset($deal['priceband']);
                    unset($deal['imgCounter']);

                    $showTable->getRow($deal);
                }
            }

            echo $showTable->setHTML();
            ?>
        </table>
    </div>
</section>
