<div class="row g-4">
<?php
foreach ($accords as $deal) {
    $cat = $listDealM->look('id', $deal['categoryId']);
    $category = $cat->fetch();

    if ($deal['state'] == 'view') {
        echo '<div class="col-sm-6 col-md-4 col-lg-3">';
        echo '<div class="card h-100 shadow-sm">';

        // Carousel for deal images
        echo '<div id="carousel'.$deal['id'].'" class="carousel slide" data-bs-ride="carousel">';
        echo '<div class="carousel-inner">';
        for ($i = 1; $i < 5; $i++) {
            $imgSrc = "../images/deals/{$i}img{$deal['title']}.jpg";
            if (file_exists($imgSrc)) {
                echo '<div class="carousel-item '.($i==1 ? 'active' : '').'">';
                echo '<img src="'.$imgSrc.'" class="d-block w-100 deal-img" alt="'.$deal['title'].'">';
                echo '</div>';
            }
        }
        echo '</div>';
        echo '<button class="carousel-control-prev" type="button" data-bs-target="#carousel'.$deal['id'].'" data-bs-slide="prev">';
        echo '<span class="carousel-control-prev-icon"></span></button>';
        echo '<button class="carousel-control-next" type="button" data-bs-target="#carousel'.$deal['id'].'" data-bs-slide="next">';
        echo '<span class="carousel-control-next-icon"></span></button>';
        echo '</div>'; // carousel

        // Card body
        echo '<div class="card-body">';
        echo '<h5 class="card-title">'.$deal['title'].'</h5>';
        echo '<p class="card-text">'.$deal['description'].'</p>';
        echo '<p class="mb-1"><strong>Type:</strong> '.$category['name'].'</p>';
        echo '<p class="mb-1"><strong>Price:</strong> £'.$deal['price'].'</p>';
        echo '<p class="mb-0"><strong>Stock Level:</strong> '.$deal['stock'].'</p>';
        echo '<p class="mb-0"><strong>Price Band:</strong> '.$deal['priceband'].'</p>';
        echo '</div>'; // card-body

        echo '</div>'; // card
        echo '</div>'; // col
    }
}
?>
</div>
