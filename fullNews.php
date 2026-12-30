
<?php
include("config.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM news WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("خبر مورد نظر پیدا نشد.");
}

$image = basename(str_replace('\\', '/', $row['image']));
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['title']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>سایت خبری من</h1>
    <p>جزئیات خبر</p>
</header>

<div class="container">

    <div class="full-news">

        <h2><?php echo htmlspecialchars($row['title']); ?></h2>

        <?php if (!empty($image)) { ?>
            <img class="full-news-image"
            src="images/<?php echo htmlspecialchars($image); ?>"
            alt="<?php echo htmlspecialchars($row['title']); ?>">
        <?php } ?>

        <p class="full-news-content">
            <?php echo nl2br(htmlspecialchars($row['content'])); ?>
        </p>

        <div class="news-info">
            تاریخ انتشار: <?php echo htmlspecialchars($row['news_date']); ?>
            <br>
            دسته‌بندی: <?php echo htmlspecialchars($row['category']); ?>
        </div>

        <br>

        <a href="index.php">
            <button type="button">بازگشت به صفحه اصلی</button>
        </a>

    </div>

</div>

<footer>
    <p>تمامی حقوق این سایت محفوظ است.</p>
</footer>

</body>
</html>
