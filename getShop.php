
<?php 
include ("rng_ajax.php");
                // echo BuildingDescription ($code, $Briardbc, 'Inn');
                // echo BuildingDescription ($code, $Briardbc, 'Shop');
                // echo BuildingDescription ($code, $Briardbc, 'Information');
                // echo BuildingDescription ($code, $Briardbc, 'House');
?>

<div class="">
    <h3 class="title">Shop</h3>
    <hr>
    
    <?php 
        echo BuildingDescription ($code, $Briardbc, 'Shop');
    ?>    
    <hr>
    <p class="code">Code: <?= $code ?></p>
</div>



