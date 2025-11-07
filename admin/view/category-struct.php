<?php
require 'left.php';
require 'authen.php';
?>
<section class="right col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Categories</h2>
        <a class="btn btn-success" href="addcategory">Add New Category</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <?php
            // Initialize TableGen
            $showTable = new TableGen();
            $showTable->createCol(['Category Id', 'Name', 'Edit', 'Delete']);

            while($category = $listCategories->fetch(PDO::FETCH_ASSOC)){
                $category['name'] = $category['name'];

                $edit = '<a class="btn btn-primary btn-sm" href="editcategory&id=' . $category['id'] . '">Edit</a>';
                $remove = '<form method="post" action="deletecat" style="display:inline-block;">
                                <input type="hidden" name="id" value="' . $category['id'] . '" />
                                <input type="submit" class="btn btn-danger btn-sm" name="submit" value="Delete" onclick="return confirm(\'Are you sure you want to delete this category?\');" />
                            </form>';

                array_push($category, $edit, $remove);

                // Remove unwanted fields
                unset($category['categoryId']);
                unset($category['description']);
                unset($category['stock']);
                unset($category['priceband']);

                $showTable->getRow($category);
            }

            echo $showTable->setHTML();
            ?>
        </table>
    </div>
</section>
