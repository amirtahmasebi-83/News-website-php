
<?php
include("../config.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM news WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("خبر پیدا نشد.");
}

if (isset($_POST['update'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $date = $_POST['date'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $image = $row['image'];

    if (!empty($_FILES['image']['name']) &&
        $_FILES['image']['error'] == 0 &&
        $_FILES['image']['size'] <= 5 * 1024 * 1024) {

        $info = getimagesize($_FILES['image']['tmp_name']);

        $types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if ($info !== false && isset($types[$info['mime']])) {

            $newImage = uniqid('news_') . '.' . $types[$info['mime']];

            if (move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "../images/" . $newImage
            )) {

                if (!empty($image)) {
                    $old = basename($image);
                    if (is_file("../images/" . $old)) {
                        unlink("../images/" . $old);
                    }
                }

                $image = $newImage;
            }
        }
    }

    $image = mysqli_real_escape_string($conn, $image);

    $sql = "UPDATE news SET
    title='$title',
    content='$content',
    news_date='$date',
    category='$category',
    image='$image'
    WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ویرایش خبر</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h1>ویرایش خبر</h1>
</header>

<div class="container">

    <form method="post" enctype="multipart/form-data">

        <label>عنوان خبر:</label>
        <input type="text" name="title"
        value="<?php echo htmlspecialchars($row['title']); ?>" required>

        <label>متن خبر:</label>
        <textarea name="content" required><?php echo htmlspecialchars($row['content']); ?></textarea>

        <label>تاریخ:</label>
        <input type="date" name="date"
        value="<?php echo htmlspecialchars($row['news_date']); ?>" required>

        <label>دسته‌بندی:</label>
        <select name="category">
            <?php
            $categories = ['عمومی', 'سیاسی', 'ورزشی', 'اقتصادی', 'فناوری', 'فرهنگی'];

            foreach ($categories as $cat) {
                $selected = ($row['category'] == $cat) ? 'selected' : '';
                echo "<option value='$cat' $selected>$cat</option>";
            }
            ?>
        </select>

        <br><br>

        <label>عکس فعلی:</label>

        <?php if (!empty($row['image'])) { ?>
            <img class="news-image"
            src="../images/<?php echo htmlspecialchars(basename($row['image'])); ?>"
            alt="عکس فعلی">
        <?php } else { ?>
            <p>برای این خبر عکسی ثبت نشده است.</p>
        <?php } ?>

        <label>انتخاب عکس جدید:</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

        <br><br>

        <button type="submit" name="update">ذخیره تغییرات</button>

    </form>

    <br>
    <a href="index.php">بازگشت به مدیریت</a>

</div>

</body>
</html>
