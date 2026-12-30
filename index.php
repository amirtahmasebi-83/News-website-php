

<?php
include("config.php");

$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$category = mysqli_real_escape_string($conn, $_GET['category'] ?? '');

$limit = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$where = " WHERE 1=1 ";

if ($search != "") {
    $where .= " AND (title LIKE '%$search%' OR content LIKE '%$search%')";
}

if ($category != "") {
    $where .= " AND category='$category'";
}

$count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM news $where");
$total = mysqli_fetch_assoc($count)['total'];

$pages = ceil($total / $limit);
$page = min($page, max(1, $pages));
$start = ($page - 1) * $limit;

$sql = "SELECT * FROM news $where ORDER BY id DESC LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سایت خبری من</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>سایت خبری من</h1>
    <p>آخرین اخبار روز</p>
</header>

<nav>
    <a href="index.php">صفحه اصلی</a>
    <a href="admin/index.php">مدیریت سایت</a>
</nav>

<div class="container">

    <h2>جستجو و دسته‌بندی اخبار</h2>

    <form method="get">

        <input type="text" name="search"
        placeholder="جستجوی خبر..."
        value="<?php echo htmlspecialchars($search); ?>">

        <br><br>

        <select name="category">
            <option value="">همه دسته‌بندی‌ها</option>

            <?php
            $categories = ['سیاسی', 'ورزشی', 'اقتصادی', 'فناوری', 'فرهنگی', 'عمومی'];

            foreach ($categories as $cat) {
                $selected = ($category == $cat) ? 'selected' : '';
                echo "<option value='$cat' $selected>$cat</option>";
            }
            ?>

        </select>

        <br><br>

        <button type="submit">جستجو</button>
        <a href="index.php">نمایش همه اخبار</a>

    </form>

    <hr>

    <h2>آخرین اخبار</h2>

    <p>تعداد کل اخبار: <?php echo $total; ?></p>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) {

            $image = basename(str_replace('\\', '/', $row['image']));
        ?>

            <div class="news">

                <?php if (!empty($image)) { ?>

                    <img class="news-image"
                    src="images/<?php echo htmlspecialchars($image); ?>"
                    alt="<?php echo htmlspecialchars($row['title']); ?>">

                <?php } ?>

                <h3>
                    <a href="fullNews.php?id=<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['title']); ?>
                    </a>
                </h3>

                <p><?php echo htmlspecialchars($row['content']); ?></p>

                <small>
                    تاریخ: <?php echo htmlspecialchars($row['news_date']); ?>
                    |
                    دسته‌بندی: <?php echo htmlspecialchars($row['category']); ?>
                </small>

                <br><br>

                <a href="fullNews.php?id=<?php echo $row['id']; ?>">
                    ادامه خبر
                </a>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>خبری پیدا نشد.</p>

    <?php } ?>

    <div class="pagination">

        <?php if ($page > 1) { ?>
            <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">
                صفحه قبل
            </a>
        <?php } ?>

        <strong>
            صفحه <?php echo $page; ?> از <?php echo max(1, $pages); ?>
        </strong>

        <?php if ($page < $pages) { ?>
            <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">
                صفحه بعد
            </a>
        <?php } ?>

    </div>

</div>

<footer>
    <p>تمامی حقوق این سایت محفوظ است.</p>
</footer>

</body>
</html>
