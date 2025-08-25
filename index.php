
<?php 
    if(file_exists("functions.php")){
        include("functions.php");
    }

    HTMLhead("Home");
    

    displaynav();
?>
<!-- Inhoud -->
<div class="content">
    <h1>Home</h1>
    <h2>Welkom bij  RadioGaGa </h2>
    <p>Dit is een simpele albumwebsite. Je kunt hier foto's en albums bekijken.</p>
</div>
<?php
HTMLfoot();