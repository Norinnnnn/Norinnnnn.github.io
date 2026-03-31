<?php
require 'config.php';

/* =========================
   SECURITY SETTINGS
========================= */

// ป้องกัน Session Fixation
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// ถ้า login แล้ว ไม่ต้องกลับมาหน้านี้
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// สร้าง CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Login attempt limit
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}
if (!isset($_SESSION['last_attempt'])) {
    $_SESSION['last_attempt'] = time();
}

$error = "";

/* =========================
   LOGIN PROCESS
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF validation failed");
    }

    if ($_SESSION['login_attempts'] >= 5 &&
        (time() - $_SESSION['last_attempt']) < 60) {

        $error = "คุณพยายามเข้าสู่ระบบผิดหลายครั้ง กรุณารอ 1 นาที";

    } else {

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $error = "กรุณากรอก Username และ Password";
        } else {

            $stmt = mysqli_prepare($conn,
                "SELECT id, username, password FROM users WHERE username = ?"
            );

            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {

                mysqli_stmt_bind_result($stmt, $id, $db_username, $db_password);
                mysqli_stmt_fetch($stmt);

                if (password_verify($password, $db_password)) {

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $id;
                    $_SESSION['username'] = $db_username;

                    $_SESSION['login_attempts'] = 0;

                    header("Location: dashboard.php");
                    exit();

                } else {
                    $error = "รหัสผ่านไม่ถูกต้อง";
                }

            } else {
                $error = "ไม่พบ Username นี้ในระบบ";
            }

            mysqli_stmt_close($stmt);
        }

        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt'] = time();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Secure Login - ToDoList</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    background:linear-gradient(-45deg,#667eea,#764ba2,#6a11cb,#2575fc);
    background-size:400% 400%;
    animation:gradientBG 10s ease infinite;
}

@keyframes gradientBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

body::before, body::after{
    content:"";
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.1);
    border-radius:50%;
    filter:blur(80px);
    animation:float 8s ease-in-out infinite alternate;
}

body::before{ top:-50px; left:-50px; }
body::after{ bottom:-50px; right:-50px; animation-delay:2s; }

@keyframes float{
    from{ transform:translateY(0); }
    to{ transform:translateY(40px); }
}

.card{
    width:420px;
    padding:40px;
    border-radius:25px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(25px);
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
    color:#fff;
    animation:fadeIn 1s ease;
    transition:0.4s;
}

.card:hover{
    box-shadow:0 20px 50px rgba(0,0,0,0.4);
    transform:translateY(-5px);
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

.title{text-align:center;margin-bottom:10px;font-size:26px;font-weight:700;}
.subtitle{text-align:center;font-size:13px;opacity:0.8;margin-bottom:25px;}

.input-group{margin-bottom:20px;}

.input-group input{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    outline:none;
    font-size:14px;
    transition:0.3s;
}

.input-group input:focus{
    box-shadow:0 0 10px rgba(255,255,255,0.6);
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    background:linear-gradient(45deg,#ffffff,#e0e0ff);
    color:#764ba2;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 0 15px rgba(255,255,255,0.7);
}

.link{
    text-align:center;
    margin-top:20px;
    font-size:14px;
}

.link a{
    color:#fff;
    font-weight:600;
    text-decoration:none;
}

.link a:hover{ text-decoration:underline; }
</style>
</head>
<body>

<div class="card">
    <div class="title">🔐 Secure Login</div>
    <div class="subtitle">Welcome back to ToDoList Web App</div>

    <form method="POST" autocomplete="off">

        <input type="hidden"
               name="csrf_token"
               value="<?php echo $_SESSION['csrf_token']; ?>">

        <div class="input-group">
            <input type="text"
                   name="username"
                   placeholder="👤 Username"
                   autocomplete="new-password"
                   required>
        </div>

        <div class="input-group">
            <input type="password"
                   name="password"
                   placeholder="🔒 Password"
                   autocomplete="new-password"
                   required>
        </div>

        <button type="submit">✨ Login Now</button>
    </form>

    <div class="link">
        ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
    </div>
</div>

<?php if (!empty($error)) : ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'เกิดข้อผิดพลาด',
    text: '<?php echo $error; ?>'
});
</script>
<?php endif; ?>

</body>
</html>