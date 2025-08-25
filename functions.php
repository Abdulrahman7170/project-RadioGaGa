<?php
/**
 * function to add the thml head section to the page
 * @return void
 */
function HTMLhead($pageTitle = "Radio Gaga")
{
    ?>
       <!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Abdulrahman Saee"> <!-- Auteur Meta-tag -->
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="style.css"> <!-- Link naar CSS-bestand -->
</head>

<body>
    <!-- Header -->
    <header>
        <a href="index.php"> <!-- Link naar de homepage -->
            <img src="img/logo.index.jpeg" alt="Logo"> <!-- Je logo-afbeelding -->
        </a>
        <h1><?php echo $pageTitle; ?></h1> <!-- Dynamische titel van de pagina -->
    </header>
       
    <?php
}

function HTMLfoot()
{       
         ?>
         </div>
            <footer> Abdulrahman Saee.© </footer>
            </body>
            </html>
        <?php
}


/**
 * Function to connect to the database
 * @return obj $conn
 */
function db_connect() {
    $servername = "localhost"; // location of the database server
    $username = "root";       // username to login to server
    $password = "";           // password to login to server
    $dbname = "radiogaga";    // name of the database to connect to

    // create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // return the database object, it will be used by other functions
    return $conn;
}

function dd()
{

}

function getArtist()
{
  // Verbinding maken met de database
  $conn = db_connect();
    
  // De SQL-query voor het ophalen van artiesten
  $sql = "SELECT * FROM artist";
  
  // Voer de query uit op de database
  $resource = $conn->query($sql) or die($conn->error);
  
  // Haal de gegevens op als een geassocieerde array
  $artists = $resource->fetch_all(MYSQLI_ASSOC);
  
  // Retourneer de artiestenarray
  return $artists;
}
function displayArtists()
{
    // Haal de artiesten op
    $artists = getArtist();
    
    // Begin de HTML voor de artiestenlijst
    echo "<div class='artists'>";
    
    // Loop door elke artiest en toon hun gegevens
    foreach ($artists as $artist) {
        ?>
        <div class="artist">
            <h2><?php echo htmlspecialchars(isset($artist['artistName']) ? $artist['artistName'] : 'Onbekende artiest'); ?></h2>
            <p><?php echo htmlspecialchars(isset($artist['artistDetails']) ? $artist['artistDetails'] : 'Geen details beschikbaar'); ?></p>
            <?php//<img src="img/<?php echo htmlspecialchars(isset($artist['artistImage']))//? $artist['All-Eyez-on-Me.jpeg'] : 'default.jpg'); ?>" alt="Afbeelding van <?php echo htmlspecialchars(isset($artist['artistName']) ? $artist['artistName'] : 'Onbekende artiest'); ?>" style="width:200px;">
            <img src="img/<?=$artist['artistImage'];?>">
            <!-- Lijst van de top 3 nummers van de artiest -->
            <ul>
                <?php echo isset($artist['op_3_nummers']) ? $artist['op_3_nummers'] : '<li>Geen nummers beschikbaar</li>'; ?>
            </ul>
        </div>
        <?php
    }
    
    // Eindig de HTML voor de artiestenlijst
    echo "</div>";

// Eindig de HTML voor de artiestenlijst
echo "</div>";
}
function displayArtist()
{

}

/**
 * Function to fetch albums from the database
 * @return array $albums
 */
function getAlbums() {
    // connect to database
    $conn = db_connect();
    
    // define the SQL statement
    $sql = "SELECT * FROM album";
    
    // run query on database
    $resource = $conn->query($sql) or die($conn->error);
    
    // fetch the data as an associated array
    $albums = $resource->fetch_all(MYSQLI_ASSOC);
    
    // return the array albums
    return $albums;
}


function displayAlbums() {
    // Haal alle albums op
    $albums = getAlbums();
    
    // Controleer of er een specifiek album is geselecteerd via de URL
    $selectedAlbumId = isset($_GET['albumId']) ? $_GET['albumId'] : null;

    // Start het HTML voor de albums
    echo "<div class='albums'>";

    foreach ($albums as $album) {
        // Als een specifiek album is geselecteerd, toon alleen dat album
        if ($selectedAlbumId && $album['albumId'] != $selectedAlbumId) {
            continue; // Sla dit album over als het niet is geselecteerd
        }

        // Toon het album (afbeelding en titel)
        ?>
        <div class="album">
            <div class="title"><h3 class="album-title"><?php echo $album['albumTitle']; ?></h3>
            <a href="?albumId=<?php echo $album['albumId']; ?>">
                <img src="img/<?php echo $album['albumImage']; ?>" alt="Album Image" />
            </a>
            </div>
            <!-- Als het geselecteerde album is aangeklikt, toon dan de extra informatie -->
            <?php if ($selectedAlbumId && $album['albumId'] == $selectedAlbumId): ?>
    <div class="album-details">
        <div class="album-video">
            <video controls>
                <source src="<?php echo htmlspecialchars($album['albumVideo']); ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
            <p><?php echo htmlspecialchars($album['albumDetails']); ?></p>
            <!-- Display tracks for this album -->
            <?php displayTracks($album['albumId']); ?>
        </div>
<?php endif; ?>


        </div>
        <?php
    }

    echo "</div>";

    // Toon een knop om terug te keren naar alle albums
    if ($selectedAlbumId) {
        echo '<a href="album.php">Terug naar alle albums</a>';
    }
}


function displayAlbum()
{

}
function getTracks($albumId) {
    $conn = db_connect();
    
    // define the SQL statement
    $sql = "SELECT * FROM track WHERE albumId = $albumId";
    
    // run query on database
    $resource = $conn->query($sql) or die($conn->error);
    
    // fetch the data as an associated array
    $tracks = $resource->fetch_all(MYSQLI_ASSOC);
    
    // return the array of tracks
    return $tracks;
}
function getTrack()
{

}
function displayTracks($albumId) {
    // Get the tracks for the selected album
    $tracks = getTracks($albumId);
    
    echo "<div class='tracks'>";
    
    // Loop through each track and display the audio player
    foreach ($tracks as $track) {
        ?>
        <div class="track">
            <h4><?php echo htmlspecialchars($track['trackTitle']); ?></h4>
            <audio controls>
                <source src="<?php echo htmlspecialchars($track['trackFile']); ?>" type="audio/mp3">
                Your browser does not support the audio element.
            </audio>
        </div>
        <?php
    }
    
    echo "</div>";
}
function displayTrack()
{
    
}
function getNavbar()
{
        // connect to database
        $conn = db_connect();
    
        // define the SQL statement
        $sql = "SELECT * FROM navigation";
        
        // run query on database
        $resource = $conn->query($sql) or die($conn->error);
        
        // fetch the data as an associated array
        $albums = $resource->fetch_all(MYSQLI_ASSOC);
        
        // return the array albums
        return $albums;
}

function displaynav()
{
    $navs = getNavbar();
    ?>

    <ul class="navbar">
        <?php 
        foreach($navs as $nav){
            ?>
            <li><a href="<?php echo $nav['url']; ?>"><?php echo $nav['name']; ?></a></li>
            <?php
        }
        ?>
    </ul>
    
    <?php
}

function getPopularArtists() {
    $db = db_connect();
    $sql = "SELECT * FROM `popular_artists`";
    $resource = $db->query($sql) or die($db->error);
    return $resource->fetch_all(MYSQLI_ASSOC);
}
function displayPopularArtistsTable() {
    $artists = getPopularArtists();
    echo '<table class="zebra-table">';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Artist Name</th>';
    echo '<th>Genre</th>';
    echo '<th>Debut Year</th>';
    echo '<th>Country</th>';
    echo '<th>Notable Work</th>';
    echo '<th>Youtube Link</th>';
    echo '</tr>';
    foreach ($artists as $index => $artist) {
        $rowClass = $index % 2 == 0 ? 'even' : 'odd';
        echo "<tr class='$rowClass'>";
        echo "<td>{$artist['artist_id']}</td>";
        echo "<td><a href='{$artist['wikipedia_link']}' target='_blank'>{$artist['artist_name']}</a></td>";
        echo "<td>{$artist['genre']}</td>";
        echo "<td>{$artist['debut_year']}</td>";
        echo "<td>{$artist['country']}</td>";
        echo "<td>{$artist['notable_work']}</td>";
        echo "<td><a href='{$artist['youtube_link']}' target='_blank'><img src='img/youtube.png' alt='Youtube'></a></td>";
        echo '</tr>';
    }
    echo '</table>';
}  


?>