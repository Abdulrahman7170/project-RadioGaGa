<?php
// check if there is a function file
// if there is, then include it here
if(file_exists("functions.php"))
{
    include("functions.php");
}
// print the html page start
HTMLhead("Albums");
// print the albums (images and links)
displaynav();
?>
<div class="content">
    <h1>albums</h1>  
</div>
<?php
displayAlbums();
// display one single album
displayAlbum();
// print the html page end
HTMLfoot();

?>


