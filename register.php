<?php
require 'config.php';

$success = false;   // แก้ปัญหา undefined
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    if (empty($username) || empty($password) || empty($confirm)) {
        $error = "กรุณากรอกข้อมูลให้ครบ";
    } elseif ($password !== $confirm) {
        $error = "รหัสผ่านไม่ตรงกัน";
    } else {

        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username นี้มีคนใช้แล้ว";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->bind_param("ss", $username, $hash);

            if ($insert->execute()) {
                $success = true;
            } else {
                $error = "สมัครสมาชิกไม่สำเร็จ";
            }

            $insert->close();
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Create Account - ToDoList</title>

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

.error{
    background:rgba(255,0,0,0.25);
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
    animation:shake 0.4s;
}

@keyframes shake{
    0%{transform:translateX(0);}
    25%{transform:translateX(-5px);}
    50%{transform:translateX(5px);}
    75%{transform:translateX(-5px);}
    100%{transform:translateX(0);}
}

.login-link{
    text-align:center;
    margin-top:20px;
    font-size:14px;
}

.login-link a{
    color:#fff;
    font-weight:600;
    text-decoration:none;
}

.login-link a:hover{ text-decoration:underline; }
</style>
</head>
<body>

<div class="card">
    <div class="title">🚀 Create Account</div>
    <div class="subtitle">Join ToDoList Web App and boost your productivity</div>

    <?php if (!empty($error)) : ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="input-group">
            <input type="text" name="username" placeholder="👤 Username" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="🔒 Password" required>
        </div>

        <div class="input-group">
            <input type="password" name="confirm_password" placeholder="🔐 Confirm Password" required>
        </div>

        <button type="submit">✨ Register Now</button>
    </form>

    <div class="login-link">
        มีบัญชีแล้ว? <a href="login.php">Login</a>
    </div>
</div>

<?php if ($success): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'สมัครสมาชิกสำเร็จ!',
    text: 'กำลังพาไปหน้า Login...',
    timer: 2000,
    showConfirmButton: false
}).then(() => {
    window.location.href = "login.php";
});
</script>
<?php endif; ?>

</body>
</html>