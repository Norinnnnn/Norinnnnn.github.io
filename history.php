<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];
$search = $_GET['search'] ?? '';

if($search!=""){
$stmt=$conn->prepare("SELECT * FROM tasks WHERE user_id=? AND status='done' AND title LIKE CONCAT('%',?,'%') ORDER BY id DESC");
$stmt->bind_param("is",$user_id,$search);
$stmt->execute();
$tasks=$stmt->get_result();
}else{
$tasks=$conn->query("SELECT * FROM tasks WHERE user_id=$user_id AND status='done' ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Task History</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins
}

/* animated gradient background */

body{
display:flex;
min-height:100vh;
background:linear-gradient(270deg,#667eea,#764ba2,#6a11cb,#2575fc);
background-size:800% 800%;
animation:bgMove 15s ease infinite;
color:white;
}

@keyframes bgMove{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

/* sidebar */

.sidebar{
width:230px;
background:rgba(0,0,0,.25);
backdrop-filter:blur(20px);
padding:30px;
display:flex;
flex-direction:column;
gap:20px;
animation:slideIn .7s;
}

.logo{
font-size:22px;
font-weight:700;
margin-bottom:20px;
}

.sidebar a{
color:white;
text-decoration:none;
padding:12px;
border-radius:10px;
transition:.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,.2);
transform:translateX(6px);
}

.bottom{
margin-top:auto;
display:flex;
flex-direction:column;
gap:15px;
}

/* container */

.container{
flex:1;
padding:40px;
animation:fade .6s;
}

/* title */

.title{
font-size:30px;
font-weight:700;
margin-bottom:25px;
}

/* search */

.search-box{
margin-bottom:25px;
display:flex;
gap:10px;
}

.search-box input{
flex:1;
padding:14px 18px;
border-radius:12px;
border:none;
outline:none;
font-size:14px;
}

.search-box button{
padding:12px 22px;
border:none;
border-radius:12px;
background:#764ba2;
color:white;
font-weight:600;
cursor:pointer;
transition:.3s;
}

.search-box button:hover{
transform:scale(1.05);
box-shadow:0 10px 20px rgba(0,0,0,.25);
}

/* task card */

.task{
background:rgba(255,255,255,.15);
backdrop-filter:blur(15px);
border-radius:20px;
padding:20px 25px;
margin-bottom:18px;
display:flex;
justify-content:space-between;
align-items:center;
transition:.35s;
animation:slideUp .4s ease;
}

.task:hover{
transform:translateY(-5px) scale(1.02);
box-shadow:0 15px 30px rgba(0,0,0,.35);
}

/* left */

.task-left strong{
font-size:18px;
}

.meta{
font-size:13px;
opacity:.9;
margin-top:5px;
}

/* badge */

.badge{
padding:4px 10px;
border-radius:20px;
font-size:12px;
margin-left:10px;
font-weight:600;
}

.high{background:#ff4b5c}
.medium{background:#ffc107;color:black}
.low{background:#28a745}

/* done badge */

.done{
background:#28a745;
padding:6px 14px;
border-radius:20px;
font-size:12px;
}

/* empty */

.empty{
text-align:center;
opacity:.7;
margin-top:40px;
font-size:18px;
}

/* animations */

@keyframes slideUp{
from{opacity:0;transform:translateY(20px)}
to{opacity:1;transform:translateY(0)}
}

@keyframes fade{
from{opacity:0}
to{opacity:1}
}

@keyframes slideIn{
from{transform:translateX(-40px);opacity:0}
to{transform:translateX(0);opacity:1}
}

</style>
</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">🚀 ToDo</div>

<a href="dashboard.php">📋 Dashboard</a>
<a href="summary.php">📊 Summary 7 Days</a>
<a href="history.php">📜 History</a>

<div class="bottom">
<a href="logout.php">Logout</a>
</div>

</div>

<!-- CONTENT -->

<div class="container">

<div class="title">📜 Task History</div>

<form class="search-box" method="GET">
<input type="text" name="search" placeholder="🔎 Search completed tasks..." value="<?=htmlspecialchars($search)?>">
<button>Search</button>
</form>

<?php if($tasks->num_rows==0): ?>
<div class="empty">
No completed tasks yet 😢
</div>
<?php endif; ?>

<?php while($row=$tasks->fetch_assoc()): ?>

<div class="task">

<div class="task-left">

<strong><?=htmlspecialchars($row['title'])?></strong>

<div class="meta">
📂 <?=$row['category']?>
<span class="badge <?=strtolower($row['priority'])?>">
<?=$row['priority']?>
</span>
</div>

<div class="meta">
📅 Created : <?=date("d M Y H:i",strtotime($row['created_at']))?>
</div>

</div>

<div>
<span class="done">✓ Completed</span>
</div>

</div>

<?php endwhile; ?>

</div>

</body>
</html>