
<?php
include("../config.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT image FROM news WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if ($row) {

    if (!empty($row['image'])) {
        $image = basename($row['image']);

        if (is_file("../images/" . $image)) {
            unlink("../images/" . $image);
        }
    }

    mysqli_query($conn, "DELETE FROM news WHERE id=$id");
}

header("Location: index.php");
exit;
?>
