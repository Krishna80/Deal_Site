<!-- homepage of this website which shows all the offer offered-->
<main class="article">
	
	<p><h2>Welcome to Del's Deals</h2><h4> we specilise in end-of-line products and sales of assets of bankrupt companies.</p>
	<br>
	<p>We sell whatever we can get our hands on so keep checking and you might find a bargain! Electronics, furniture, office supplies, you name it we might sell it!</p></h4>
	<?php
	foreach ($offers as $data) {
		
		echo '<h2>' .$data['Title'].'</h2>';
		for($i = 1; $i<=1; $i++){
			echo '<a href="../images/offers/' .$i. 'img'. '.jpg"><img src="../images/offers/' .$i. 'img' . '.jpg" /></a>';
		}
		echo '<h3><p style="text-align:left;">'.$data['Description'].'</p></h3>';
	}
	?>
</main>