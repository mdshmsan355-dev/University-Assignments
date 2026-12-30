<?php
require_once "auth.php";
require_once "db.php";

if (isset($_GET['logout'])) {
    logout_user();
    header("Location: users_page.php");
    exit;
}

if (is_logged_in()) {
    header("Location: " . (is_admin() ? "protcol_page.php" : "products_page.php"));
    exit;
}

$msg = "";

$mode = (
    ($_POST['action_type'] ?? $_GET['mode'] ?? 'login') === 'register'
) ? 'register' : 'login';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $msg = "يرجى إدخال اسم المستخدم وكلمة المرور.";

    } elseif (mb_strlen($username) > 100 || strlen($password) > 200) {

        $msg = "البيانات المدخلة أطول من الحد المسموح.";

    } elseif ($mode === "register") {

        // التحقق من عدم تكرار اسم المستخدم
        $check = $conn->prepare(
            "SELECT us_id FROM users WHERE us_name = ?"
        );

        $check->execute([$username]);

        if ($check->fetch()) {

            $msg = "اسم المستخدم مستخدم بالفعل، اختر اسماً آخر.";

        } else {

            // إنشاء الحساب
            $insert = $conn->prepare(
                "INSERT INTO users(us_name, us_passowrd) VALUES(?, ?)"
            );

            $insert->execute([
                $username,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            $id = (int)$conn->lastInsertId();

            session_regenerate_id(true);

            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['is_admin'] = false;

            header("Location: products_page.php");
            exit;
        }

    } else {

        // تسجيل الدخول
        $stmt = $conn->prepare(
            "SELECT us_id, us_name, us_passowrd FROM users WHERE us_name = ?"
        );

        $stmt->execute([$username]);

        $user = $stmt->fetch();

        $valid = false;

        if ($user) {

            $stored = (string)$user['us_passowrd'];

            $valid = password_verify($password, $stored);

            // التوافق مع الحسابات القديمة
            if (!$valid && hash_equals($stored, $password)) {

                $valid = true;

                $upgrade = $conn->prepare(
                    "UPDATE users SET us_passowrd = ? WHERE us_id = ?"
                );

                $upgrade->execute([
                    password_hash($password, PASSWORD_DEFAULT),
                    $user['us_id']
                ]);
            }
        }

        if ($valid) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['us_id'];
            $_SESSION['username'] = $user['us_name'];
            $_SESSION['is_admin'] = ($user['us_name'] === 'mdshamsan');

            header(
                "Location: " .
                ($_SESSION['is_admin'] ? "protcol_page.php" : "products_page.php")
            );

            exit;
        }

        $msg = "اسم المستخدم أو كلمة المرور غير صحيحة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">
     <link rel="stylesheet" href="../fontawesome-free-7/css/all.min.css">
    <title>
        <?= $mode === 'login' ? 'تسجيل الدخول' : 'إنشاء حساب' ?>
        | متجر تكليف
    </title>

    <link rel="stylesheet" href="../fontawesome-free-7/css/all.min.css">

    <link rel="stylesheet" href="assets/css/app.css">

</head>

<body>

<div class="auth-page">

    <aside class="auth-aside">

        <a class="brand" href="products_page.php">

            <span class="brand-mark">
                <i class="fa-solid fa-bag-shopping"></i>
            </span>

            <span>
                متجر تكليف
                <small>تجربة تسوق أبسط</small>
            </span>

        </a>

        <div class="auth-message">

            <span class="eyebrow">
                مرحباً بعودتك
            </span>

            <h1>
                كل ما تحتاجه،<br>
                في مكان واحد.
            </h1>

            <p>
                سجّل الدخول لمتابعة تجربة التسوق،
                أو أنشئ حساباً جديداً لتبدأ.
            </p>

        </div>

        <div class="auth-note">
            مساحة تسوق منظمة وآمنة
        </div>

    </aside>


    <main class="auth-main">

        <section class="auth-box">

            <h2>
                <?= $mode === 'login' ? 'تسجيل الدخول' : 'إنشاء حساب جديد' ?>
            </h2>

            <p>
                <?= $mode === 'login'
                    ? 'أدخل بيانات حسابك للمتابعة إلى متجرك.'
                    : 'أدخل بياناتك لإنشاء حساب جديد في متجر تكليف.'
                ?>
            </p>


            <!-- أزرار التبديل بين تسجيل الدخول وإنشاء الحساب -->

            <div class="auth-tabs">

                <a
                    href="users_page.php?mode=login"
                    class="<?= $mode === 'login' ? 'active' : '' ?>"
                >
                    تسجيل الدخول
                </a>

                <a
                    href="users_page.php?mode=register"
                    class="<?= $mode === 'register' ? 'active' : '' ?>"
                >
                    إنشاء حساب
                </a>

            </div>


            <?php if ($msg !== ""): ?>

                <div class="alert">
                    <?= e($msg) ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="users_page.php">

                <input
                    type="hidden"
                    name="action_type"
                    value="<?= e($mode) ?>"
                >


                <div class="field">

                    <label for="username">
                        اسم المستخدم
                    </label>

                    <input
                        id="username"
                        type="text"
                        name="username"
                        maxlength="100"
                        autocomplete="username"
                        placeholder="مثال: ahmed"
                        required
                        value="<?= e($_POST['username'] ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label for="password">
                        كلمة المرور
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        minlength="1"
                        autocomplete="<?= $mode === 'login' ? 'current-password' : 'new-password' ?>"
                        placeholder="أدخل كلمة المرور"
                        required
                    >

                </div>


                <button
                    class="btn btn-primary auth-submit"
                    type="submit"
                >

                    <?= $mode === 'login'
                        ? 'دخول إلى الحساب'
                        : 'إنشاء الحساب'
                    ?>

                </button>

            </form>


            <div class="switch-hint">

                <span>
                    <?= $mode === 'login'
                        ? 'ليس لديك حساب؟'
                        : 'لديك حساب بالفعل؟'
                    ?>
                                    <b style= color:red;> بغششك حساب المدير mdshmsanو كلمة المرور md123123 </b>

                </span>

                <a href="users_page.php?mode=<?= $mode === 'login' ? 'register' : 'login' ?>">

                    <?= $mode === 'login'
                        ? 'أنشئ حساباً'
                        : 'سجّل الدخول'
                    ?>

                </a>

            </div>

        </section>

    </main>

</div>
<style>
.auth-tabs {
    display: flex;
    width: 100%;
    gap: 8px;
    padding: 5px;
    margin: 20px 0;
    background: #edf2ed;
    border-radius: 8px;
    box-sizing: border-box;
}

.auth-tabs a {
    flex: 1;
    display: block;
    padding: 12px 8px;
    text-align: center;
    text-decoration: none;
    color: #555;
    border-radius: 6px;
    font-size: 15px;
}

.auth-tabs a.active {
    background: #fff;
    color: #278653;
    font-weight: bold;
    box-shadow: 0 1px 3px #00000012;
}
</style>
</body>
</html>