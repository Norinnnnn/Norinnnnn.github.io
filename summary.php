<?php
require 'config.php';

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user=$_SESSION['user_id'];

/* chart data */

$data=$conn->query("
SELECT DATE(created_at) d, COUNT(*) c
FROM tasks
WHERE user_id=$user
AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY d
ORDER BY d ASC
");

$days=[];
$count=[];

while($r=$data->fetch_assoc()){
$days[]=$r['d'];
$count[]=$r['c'];
}

/* stats */

$total=$conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user")->fetch_assoc()['c'];
$done=$conn->query("SELECT COUNT(*) c FROM tasks WHERE user_id=$user AND status='done'")->fetch_assoc()['c'];
$pending=$total-$done;

$rate = $total>0 ? round(($done/$total)*100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Summary</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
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

/* stats */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:30px;
}

.stat-card{
background:rgba(255,255,255,.15);
padding:25px;
border-radius:20px;
backdrop-filter:blur(15px);
text-align:center;
transition:.35s;
}

.stat-card:hover{
transform:translateY(-6px) scale(1.05);
box-shadow:0 15px 35px rgba(0,0,0,.35);
}

.stat-card h3{
font-size:15px;
opacity:.9;
}

.stat-card h1{
font-size:32px;
margin-top:8px;
}

/* glass card */

.card{
background:rgba(255,255,255,.15);
padding:30px;
border-radius:25px;
backdrop-filter:blur(15px);
box-shadow:0 10px 35px rgba(0,0,0,.25);
transition:.4s;
margin-bottom:30px;
}

.card:hover{
transform:translateY(-6px) scale(1.02);
box-shadow:0 15px 45px rgba(0,0,0,.35);
}

/* charts */

.chartBox{
height:380px;
}

/* animations */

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

<?php include "sidebar.php"; ?>

<div class="container">

<h2>📊 Productivity Summary</h2>

<div class="stats">

<div class="stat-card">
<h3>Total Tasks</h3>
<h1><?=$total?></h1>
</div>

<div class="stat-card">
<h3>Completed</h3>
<h1><?=$done?></h1>
</div>

<div class="stat-card">
<h3>Pending</h3>
<h1><?=$pending?></h1>
</div>

<div class="stat-card">
<h3>Success Rate</h3>
<h1><?=$rate?>%</h1>
</div>

</div>

<div class="card">

<h3 style="margin-bottom:15px;">Tasks Created (Last 7 Days)</h3>

<div class="chartBox">
<canvas id="chart"></canvas>
</div>

</div>

<div class="card">

<h3 style="margin-bottom:15px;">Task Status</h3>

<div class="chartBox">
<canvas id="pie"></canvas>
</div>

</div>

</div>

<script>

/* line chart */

const ctx=document.getElementById("chart");

new Chart(ctx,{
type:"line",
data:{
labels:<?=json_encode($days)?>,
datasets:[{
label:"Tasks Created",
data:<?=json_encode($count)?>,
borderWidth:4,
tension:0.4,
fill:true,
pointRadius:6
}]
},
options:{
plugins:{
legend:{labels:{color:"white"}}
},
scales:{
x:{ticks:{color:"white"},grid:{color:"rgba(255,255,255,.1)"}},
y:{ticks:{color:"white"},grid:{color:"rgba(255,255,255,.1)"}}
}
}
});

/* pie chart */

const pie=document.getElementById("pie");

new Chart(pie,{
type:"doughnut",
data:{
labels:["Completed","Pending"],
datasets:[{
data:[<?=$done?>,<?=$pending?>]
}]
},
options:{
plugins:{
legend:{labels:{color:"white"}}
}
}
});

</script>

</body>
</html>