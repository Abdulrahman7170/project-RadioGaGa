<?php
// Controleer of het formulier is ingediend
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verkrijg de gegevens van het formulier en maak ze veilig
    $voornaam = htmlspecialchars($_POST['voornaam']);
    $achternaam = htmlspecialchars($_POST['achternaam']);
    $email_telefoon = htmlspecialchars($_POST['email_telefoon']);
    $bericht = htmlspecialchars($_POST['bericht']);

    // Hier kun je de gegevens opslaan in de database of een e-mail sturen
    // Voor nu geven we alleen een bevestiging

    echo "<h2>Bedankt voor je bericht!</h2>";
    echo "<p>Je bericht is ontvangen en we zullen zo snel mogelijk reageren.</p>";
    echo "<p><strong>Voornaam:</strong> $voornaam</p>";
    echo "<p><strong>Achternaam:</strong> $achternaam</p>";
    echo "<p><strong>E-mail of Telefoonnummer:</strong> $email_telefoon</p>";
    echo "<p><strong>Bericht:</strong> $bericht</p>";
} else {
    // Als het formulier niet is ingediend, geef dan een foutmelding
    echo "<p>Er is iets mis gegaan. Probeer het opnieuw.</p>";
}
?>
<?php
// Als het formulier is verzonden, toon een bevestigingsbericht
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voornaam = htmlspecialchars($_POST['voornaam']);
    $achternaam = htmlspecialchars($_POST['achternaam']);
    echo "<p>Bedankt $voornaam $achternaam dat je Radio Gaga hebt gecontacteerd.</p>";

    // Terug-knop toevoegen
    echo '<button onclick="window.location.href=\'contact.php\'">Terug naar Contactformulier</button>';
}
?>
