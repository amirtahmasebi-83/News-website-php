
<?php
include("config.php");

$message = "";

if (isset($_POST['send'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $sql = "INSERT INTO messages (name, email, content)
    VALUES ('$name', '$email', '$content')";

    if (mysqli_query($conn, $sql)) {
        $message = "پیام شما با موفقیت ثبت شد.";
    } else {
        $message = "خطا در ثبت پیام.";
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تماس با ما</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>تماس با ما</h1>
    <p>نظرات و پیشنهادات خود را ارسال کنید</p>
</header>

<nav>
    <a href="index.php">صفحه اصلی</a>
    <a href="about.php">درباره ما</a>
    <a href="contact.php">تماس با ما</a>
</nav>

<div class="container">

    <h2>فرم ارتباط با ما</h2>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="post">

        <label>نام:</label>
        <input type="text" name="name" required>

        <label>ایمیل:</label>
        <input type="email" name="email" required>

        <label>پیام:</label>
        <textarea name="content" required></textarea>

        <br><br>

        <button type="submit" name="send">ارسال پیام</button>

    </form>

</div>

<footer>
    <p>تمامی حقوق این سایت محفوظ است.</p>
</footer>

</body>
</html>
