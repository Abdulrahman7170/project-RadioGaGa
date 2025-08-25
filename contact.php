<?php 
// Controleer of het bestand functions.php bestaat en voeg het in
if (file_exists("functions.php")) {
    include("functions.php");
}

// HTML-kop opmaken
HTMLhead("Contact");

// Navigatiebalk weergeven
displaynav();
?>

<!-- Inhoud -->
<div class="content">
    <h1>Contact</h1>
    <h2>Neem contact met ons op</h2>
    <p>Heb je vragen? Vul dan onderstaand formulier in en we nemen zo snel mogelijk contact met je op.</p>

    <!-- Contactformulier -->
    <form action="verwerk_contact.php" method="post">
        <!-- Voornaamveld -->
        <label for="voornaam">Voornaam (verplicht):</label><br>
        <input type="text" id="voornaam" name="voornaam" required><br><br>

        <!-- Achternaamveld -->
        <label for="achternaam">Achternaam (verplicht):</label><br>
        <input type="text" id="achternaam" name="achternaam" required><br><br>

        <!-- E-mail of Telefoonnummer veld -->
        <label for="email_telefoon">E-mail of Telefoonnummer:</label><br>
        <input type="text" id="email_telefoon" name="email_telefoon"><br><br>

        <!-- Berichttekst -->
        <label for="bericht">Bericht:</label><br>
        <textarea id="bericht" name="bericht" rows="5" required></textarea><br><br>

        <!-- Verzendknop -->
        <button type="submit">Verstuur</button>
        <!-- Resetknop -->
        <button type="reset">Reset</button>
    </form>

    <?php
    // Als het formulier is verzonden, toon een bevestigingsbericht
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $voornaam = htmlspecialchars($_POST['voornaam']);
        $achternaam = htmlspecialchars($_POST['achternaam']);
        echo "<p>Bedankt $voornaam $achternaam dat je Radio Gaga hebt gecontacteerd.</p>";
    }
    ?>
</div>

<?php
// HTML-voet opmaken
HTMLfoot();
?>
