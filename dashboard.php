<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
header("Location: login.php");
exit();
}

$user_id = intval($_SESSION['user_id']);

/* ADD TASK */
if (isset($_POST['add_task'])) {

$title = $_POST['title'];
$category = $_POST['category'];
$due_date = $_POST['due_date'];
$priority = $_POST['priority'];

$stmt=$conn->prepare("INSERT INTO tasks (user_id,title,category,due_date,priority,status,created_at)
VALUES (?,?,?,?,?,'pending',NOW())");

$stmt->bind_param("issss",$user_id,$title,$category,$due_date,$priority);
$stmt->execute();

header("Location: dashboard.php");
exit();
}

/* DONE */
if (isset($_GET['done'])) {

$id=intval($_GET['done']);

$conn->query("UPDATE tasks SET status='done' WHERE id=$id");

header("Location: dashboard.php");
exit();
}

/* DELETE */
if (isset($_GET['delete'])) {

$id=intval($_GET['delete']);

$conn->query("DELETE FROM tasks WHERE id=$id");

header("Location: dashboard.php");
exit();
}

/* FETCH */
$tasks=$conn->query("SELECT * FROM tasks WHERE user_id=$user_id AND status='pending' ORDER BY id DESC");

$total=$conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user_id")->fetch_assoc()['c'];
$done=$conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user_id AND status='done'")->fetch_assoc()['c'];
$pending=$total-$done;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins
}

/* Animated Background */

body{
display:flex;
min-height:100vh;
background:linear-gradient(270deg,#667eea,#764ba2,#6a11cb,#2575fc);
background-size:800% 800%;
animation:bgMove 15s ease infinite;
color:white;
transition:.4s;
}

@keyframes bgMove{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

/* DARK MODE */

.dark{
background:#0f172a;
color:white;
}

/* Sidebar */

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

.logo{
font-size:22px;
font-weight:700;
margin-bottom:20px;
}

.bottom{
margin-top:auto;
display:flex;
flex-direction:column;
gap:15px;
}

.logout{
background:#ff4b5c;
text-align:center;
}

/* Container */

.container{
flex:1;
padding:40px;
animation:fade .7s;
}

/* Dark Toggle */

.darkToggle{
position:fixed;
top:20px;
right:20px;
background:white;
color:#333;
padding:10px 16px;
border-radius:30px;
cursor:pointer;
font-size:14px;
box-shadow:0 5px 15px rgba(0,0,0,.3);
transition:.3s;
}

.darkToggle:hover{
transform:scale(1.08);
}

/* Stats */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:30px;
}

.card{
background:rgba(255,255,255,.2);
padding:25px;
border-radius:20px;
backdrop-filter:blur(10px);
transition:.3s;
}

.card:hover{
transform:translateY(-8px) scale(1.03);
box-shadow:0 10px 25px rgba(0,0,0,.3);
}

/* Tasks */

.tasks{
background:rgba(255,255,255,.15);
padding:25px;
border-radius:20px;
backdrop-filter:blur(10px);
}

.task{
background:rgba(255,255,255,.25);
padding:16px;
border-radius:15px;
margin-bottom:12px;
display:flex;
justify-content:space-between;
align-items:center;
transition:.3s;
animation:slideTask .5s;
}

.task:hover{
transform:scale(1.03);
}

.task-info{
display:flex;
flex-direction:column;
gap:4px;
}

.task-title{
font-weight:600;
font-size:16px;
}

.task-meta{
font-size:13px;
opacity:.9;
display:flex;
gap:10px;
align-items:center;
flex-wrap:wrap;
}

.badge{
padding:4px 10px;
border-radius:20px;
font-size:11px;
}

.high{background:#ff4b5c}
.medium{background:#ffc107;color:black}
.low{background:#28a745}

/* Buttons */

button{
border:none;
padding:6px 10px;
border-radius:8px;
cursor:pointer;
}

.done{background:#28a745;color:white}
.del{background:#ff4b5c;color:white}

/* Floating Button */

.fab{
position:fixed;
bottom:30px;
right:30px;
background:white;
color:#764ba2;
width:65px;
height:65px;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
font-size:30px;
cursor:pointer;
box-shadow:0 10px 25px rgba(0,0,0,.3);
transition:.3s;
}

.fab:hover{
transform:scale(1.1) rotate(90deg);
}

/* Modal */

.modal{
display:none;
position:fixed;
inset:0;
background:rgba(0,0,0,.6);
justify-content:center;
align-items:center;
}

.modal-content{
background:white;
color:black;
padding:30px;
border-radius:20px;
width:350px;
animation:pop .35s;
}

/* Form */

input,select{
width:100%;
padding:10px;
margin-top:10px;
border-radius:10px;
border:1px solid #ddd;
}

.modal button{
margin-top:15px;
width:100%;
padding:10px;
background:#667eea;
color:white;
font-weight:600;
}

/* Animations */

@keyframes pop{
from{transform:scale(.6);opacity:0}
to{transform:scale(1)}
}

@keyframes fade{
from{opacity:0}
to{opacity:1}
}

@keyframes slideTask{
from{transform:translateY(10px);opacity:0}
to{transform:translateY(0);opacity:1}
}

@keyframes slideIn{
from{transform:translateX(-40px);opacity:0}
to{transform:translateX(0);opacity:1}
}

</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="darkToggle" onclick="toggleDark()">🌙 Dark</div>

<div class="container">

<h2>📋 Dashboard</h2>

<div class="stats">
<div class="card">Total<br><h2><?=$total?></h2></div>
<div class="card">Pending<br><h2><?=$pending?></h2></div>
<div class="card">Done<br><h2><?=$done?></h2></div>
</div>

<div class="tasks">

<h3>📌 Tasks</h3>

<div id="taskList">

<?php while($row=$tasks->fetch_assoc()): ?>

<div class="task">

<div class="task-info">

<div class="task-title"><?=$row['title']?></div>

<div class="task-meta">

<span><?=$row['category']?></span>

<span>📅 <?=date("d M Y H:i",strtotime($row['due_date']))?></span>

<span class="badge <?=strtolower($row['priority'])?>">
<?=$row['priority']?>
</span>

</div>

</div>

<div>

<a href="?done=<?=$row['id']?>"><button class="done">✓</button></a>

<a href="?delete=<?=$row['id']?>"><button class="del">🗑</button></a>

</div>

</div>

<?php endwhile; ?>

</div>

</div>

</div>

<div class="fab" onclick="openModal()">+</div>

<div class="modal" id="modal">

<div class="modal-content">

<form method="POST">

<h3>Add Task</h3>

<input name="title" placeholder="Task name" required>

<select name="category">

<option>📚 การบ้าน</option>
<option>🏃‍♂️ ออกกำลังกาย</option>
<option>💼 งาน</option>
<option>🧠 เรียน</option>
<option>🛒 ซื้อของ</option>
<option>🎮 ส่วนตัว</option>

</select>

<input type="datetime-local" name="due_date" required>

<select name="priority">
<option>Low</option>
<option selected>Medium</option>
<option>High</option>
</select>

<button name="add_task">Add</button>

</form>

</div>

</div>

<script>

function openModal(){
modal.style.display="flex";
}

window.onclick=e=>{
if(e.target==modal) modal.style.display="none"
}

/* DARK MODE */

function toggleDark(){
document.body.classList.toggle("dark");
}

</script>

</body>
</html>