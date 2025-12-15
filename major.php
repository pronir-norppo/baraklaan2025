<?php
// PAGEANT TABULATION SYSTEM
// 7 Contestants | 3 Judges | Total = 100

$judges = ["Judge 1", "Judge 2", "Judge 3"];
$contestants = [
    "Contestant 1",
    "Contestant 2",
    "Contestant 3",
    "Contestant 4",
    "Contestant 5",
    "Contestant 6",
    "Contestant 7"
];

$criteria = [
    "Beauty Glow up level (Before and after)" => 25,
    "Ramp Swag" => 20,
    "Fabulousness" => 20,
    "Wit & Humor" => 25,
    "Audience Impact" => 10
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Miss Baraklaan 2025 – Tabulation</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
body{font-family:'Roboto',Arial,sans-serif;background:#fdfdfd;color:#333;margin:0;padding:20px}
header{text-align:center;margin-bottom:20px}
header img{max-width:120px}
header h1{margin:10px 0;font-size:28px;color:#8b0000}
header h2{margin:0;font-size:20px;color:#555}
table{border-collapse:collapse;width:100%;margin-bottom:20px;box-shadow:0 2px 8px rgba(0,0,0,0.1)}
th,td{border:1px solid #ccc;padding:10px;text-align:center}
th{background:#f5f5f5;font-weight:700}
input{width:60px;padding:4px}
.total{font-weight:bold}
.rank-1{background:#ffd700;font-weight:bold}
.rank-2{background:#c0c0c0;font-weight:bold}
.rank-3{background:#cd7f32;font-weight:bold}
.rank-4,.rank-5,.rank-6,.rank-7{background:#eef}
button{padding:10px 15px;margin:5px;background:#8b0000;color:#fff;border:none;border-radius:5px;cursor:pointer;transition:0.3s}
button:hover{background:#a00000}
.signature-section{margin-top:40px;display:flex;justify-content:space-around}
.signature{border-top:1px solid #333;padding-top:5px;width:30%;text-align:center}
</style>
</head>
<body>

<header>
<img src="logo.png" alt="Pageant Logo">
<h1>Official Results - Miss Baraklaan 2025</h1>
<h2>Official Tabulation Sheet</h2>
</header>

<div style="text-align:center;margin-bottom:20px">
<button onclick="lockInputs()">🔒 Lock Scores</button>
<button onclick="unlockInputs()">🔓 Unlock Scores</button>
<button onclick="exportPDF()">📄 Export Final Result to PDF</button>
</div>

<table id="scoreTable">
<tr>
<th>Contestant</th>
<th>Judge</th>
<?php foreach($criteria as $c=>$m): ?>
<th><?= $c ?><br>(<?= $m ?>)</th>
<?php endforeach; ?>
<th>Total</th>
</tr>
<?php foreach($contestants as $ci=>$contestant): ?>
<?php foreach($judges as $ji=>$judge): ?>
<tr>
<?php if($ji==0): ?><td rowspan="<?= count($judges) ?>"><b><?= $contestant ?></b></td><?php endif; ?>
<td><?= $judge ?></td>
<?php foreach($criteria as $m): ?><td><input type="number" min="0" max="<?= $m ?>" class="score" oninput="computeTotals()"></td><?php endforeach; ?>
<td class="judge-total">0</td>
</tr>
<?php endforeach; ?>
<?php endforeach; ?>
</table>

<h3 style="text-align:center">Final Results & Ranking</h3>
<table id="finalTable">
<tr><th>Rank</th><th>Contestant</th><th>Final Score</th><th>Title</th></tr>
</table>

<div class="signature-section">
<div class="signature">Judge 1</div>
<div class="signature">Judge 2</div>
<div class="signature">Judge 3</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
const titles=[
"Miss Baraklaan 2025",
"1st Runner Up",
"2nd Runner Up",
"3rd Runner Up",
"4th Runner Up",
"5th Runner Up",
"6th Runner Up"
];

function computeTotals(){
let rows=document.querySelectorAll('#scoreTable tr');
let totals=[];let c=-1;
rows.forEach(r=>{
let ins=r.querySelectorAll('input');
if(ins.length){let s=0;ins.forEach(i=>s+=Number(i.value||0));
r.querySelector('.judge-total').innerText=s;
c++;let idx=Math.floor(c/3);
if(!totals[idx])totals[idx]=[];totals[idx].push(s);}
});

let results=[];
document.querySelectorAll('#scoreTable td[rowspan]').forEach((td,i)=>{
let avg=totals[i].reduce((a,b)=>a+b)/totals[i].length;
results.push({name:td.innerText,score:avg});
});

// Tie-breaker logic: higher Beauty Glow up breaks tie
results.sort((a,b)=>{
if(b.score!==a.score)return b.score-a.score;
// Tie-breaker placeholder: can use criteria[0] (Beauty Glow up)
return 0;
});

let ft=document.getElementById('finalTable');
ft.innerHTML='<tr><th>Rank</th><th>Contestant</th><th>Final Score</th><th>Title</th></tr>';
results.forEach((r,i)=>{
let row=ft.insertRow();
row.className='rank-'+(i+1);
row.insertCell(0).innerText=i+1;
row.insertCell(1).innerText=r.name;
row.insertCell(2).innerText=r.score.toFixed(2);
row.insertCell(3).innerText=titles[i];
});
}

function lockInputs(){document.querySelectorAll('input').forEach(i=>i.disabled=true)}
function unlockInputs(){document.querySelectorAll('input').forEach(i=>i.disabled=false)}

function exportPDF(){
const el=document.body;
html2pdf().from(el).set({
margin:0.5,
filename:'Miss_Baraklaan_2025_Final_Results.pdf',
html2canvas:{scale:2},
jsPDF:{orientation:'portrait'}
}).save();
}
</script>

</body>
</html>