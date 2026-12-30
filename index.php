
<?php
include("../config.php");

$message = "";

if (isset($_POST['add'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $date = $_POST['date'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $file = $_FILES['image'];

        if ($file['error'] == 0 && $file['size'] <= 5 * 1024 * 1024) {

            $info = getimagesize($file['tmp_name']);

            if ($info !== false) {

                $types = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $mime = $info['mime'];

                if (isset($types[$mime])) {

                    $image = uniqid('news_') . '.' . $types[$mime];

                    move_uploaded_file(
                        $file['tmp_name'],
                        "../images/" . $image
                    );
                }
            }
        }
    }

    $sql = "INSERT INTO news
    (title, content, news_date, category, image)
    VALUES ('$title', '$content', '$date', '$category', '$image')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>مدیریت سایت خبری</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h1>پنل مدیریت سایت خبری</h1>
    <p>مدیریت و انتشار اخبار</p>
</header>

<nav>
    <a href="../index.php">صفحه اصلی</a>
    <a href="../about.php">درباره ما</a>
    <a href="../contact.php">تماس با ما</a>
</nav>

<div class="container">

    <h2>افزودن خبر جدید</h2>

    <form method="post" enctype="multipart/form-data">

        <label>عنوان خبر:</label>
        <input type="text" name="title" required>

        <label>متن خبر:</label>
        <textarea name="content" required></textarea>

        <label>تاریخ خبر:</label>
        <input type="date" name="date" required>

        <label>دسته‌بندی:</label>
        <select name="category" required>
            <option value="عمومی">عمومی</option>
            <option value="سیاسی">سیاسی</option>
            <option value="ورزشی">ورزشی</option>
            <option value="اقتصادی">اقتصادی</option>
            <option value="فناوری">فناوری</option>
            <option value="فرهنگی">فرهنگی</option>
        </select>

        <label>تصویر خبر:</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

        <small>فرمت مجاز JPG، PNG و WEBP؛ حداکثر ۵ مگابایت</small>

        <br><br>

        <button type="submit" name="add">ثبت خبر</button>

    </form>

    <hr>

    <h2>خبرهای ثبت شده</h2>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <div class="news">

            <?php if (!empty($row['image'])) { ?>
                <img class="news-image"
                src="../images/<?php echo htmlspecialchars(basename($row['image'])); ?>"
                alt="تصویر خبر">
            <?php } ?>

            <h3><?php echo htmlspecialchars($row['title']); ?></h3>

            <p><?php echo htmlspecialchars($row['content']); ?></p>

            <small>
                تاریخ: <?php echo htmlspecialchars($row['news_date']); ?>
                |
                دسته‌بندی: <?php echo htmlspecialchars($row['category']); ?>
            </small>

            <br><br>

            <a href="edit.php?id=<?php echo $row['id']; ?>">
                <button type="button">ویرایش</button>
            </a>

            <a href="delete.php?id=<?php echo $row['id']; ?>"
            onclick="return confirm('از حذف این خبر مطمئن هستید؟')">
                <button type="button">حذف</button>
            </a>

        </div>

    <?php } ?>

    <a href="../index.php">بازگشت به سایت</a>

</div>

<footer>
    <p>پنل مدیریت سایت خبری من</p>
</footer>

</body>
</html>

