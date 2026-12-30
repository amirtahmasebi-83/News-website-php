<?php
include("config.php");

$id = $_GET['id'];

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "UPDATE news SET title='$title',
    content='$content' WHERE id=$id";

    mysqli_query($conn, $sql);

    echo "خبر با موفقیت ویرایش شد!";
}

$sql = "SELECT * FROM news WHERE id = $id";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>ویرایش خبر</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>ویرایش خبر</h1>
</header>

<div class="container">

    <?php if ($row) { ?>

        <form method="post">

            <label>عنوان خبر:</label>
            <input type="text" name="title"
            value="<?php echo $row['title']; ?>">

            <br><br>

            <label>متن خبر:</label>
            <textarea name="content"><?php echo $row['content']; ?></textarea>

            <br><br>

            <button type="submit" name="update">
                ذخیره تغییرات
            </button>

        </form>

    <?php } else { ?>

        <h2>خبر مورد نظر پیدا نشد!</h2>

    <?php } ?>

    <br>
    <a href="index.php">بازگشت به صفحه اصلی</a>

</div>

</body>
</html>