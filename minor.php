<?php
/*
 NOrPPO MISS BARAKLAAN 2025
 Judges: 3
 Contestants: 7
 Categories: 4
*/

$judges = ["Judge 1", "Judge 2", "Judge 3"];
$contestants = [
  "PCpl Winne Sadagnot (1)", "PCpl Kent Baldomar (2)", "PCpl Louel Jay Ba-at (3)",
  "PCpl Renato Velano (4)", "PMSg John Erick Remetelio (5)", "Pat Earl Randolph Manogura (6)", "PCpl Green Archer Zerna (7)"
];

$categories = [
  "Best in Production Number",
  "Best in Holiday Costume",
  "Best in Gown",
  "Best in Interview",
  "Best in Sportswear Attire"
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Minor Awards - Miss Baraklaan 2025</title>
<style>
  body { font-family: Arial, sans-serif; background:#f4f6f8; padding:20px; }
  table { border-collapse: collapse; width: 100%; background:#fff; }
  th, td { border:1px solid #ccc; padding:8px; text-align:center; }
  th { background:#2c3e50; color:#fff; }
  h2 { margin-top:40px; }
  input { width:60px; padding:4px; }
  .btn1 { padding:10px 20px; background:#807b6f; color:#fff; border:none; cursor:pointer; }
  .btn1:hover { background:#4a4740; }
  .btn2 { padding:10px 20px; background:#24aaf2; color:#fff; border:none; cursor:pointer; }
  .btn2:hover { background:;#1173a8 }
  .btn3 { padding:10px 20px; background:#27ae60; color:#fff; border:none; cursor:pointer; }
  .btn3:hover { background:#219150; }
  .btn4 { padding:10px 20px; background:#f52e20; color:#fff; border:none; cursor:pointer; }
  .btn4:hover { background:#ab1b11; }

/* Rank color coding */
.rank-gold {
  background-color: #ffd700;
  font-weight: bold;
}

.rank-silver {
  background-color: #c0c0c0;
  font-weight: bold;
}

.rank-bronze {
  background-color: #cd7f32;
  font-weight: bold;
}

.rank-blue {
  background-color: #4a90e2;
  color: #fff;
  font-weight: bold;
}
/* Category rank color coding */
.cat-gold {
  background-color: #ffd700;
  font-weight: bold;
}
</style>
</head>
<body>
<img src="logo.png" alt="Pageant Logo">
<h1>MISS BARAKLAAN 2025 -  MINOR AWARDS</h1>

<form id="tabulationForm">
<?php foreach ($categories as $cIndex => $category): ?>
  <h2><?= $category ?></h2>
  <table>
    <tr>
      <th>Contestant</th>
      <?php foreach ($judges as $judge): ?>
        <th><?= $judge ?></th>
      <?php endforeach; ?>
      <th>Total</th>
	  <th>Rank</th>
    </tr>

    <?php foreach ($contestants as $ctIndex => $contestant): ?>
    <tr>
      <td><?= $contestant ?></td>
      <?php foreach ($judges as $jIndex => $judge): ?>
        <td>
          <input type="number" min="0" max="10"
            name="score[<?= $cIndex ?>][<?= $ctIndex ?>][<?= $jIndex ?>]"
            oninput="computeCategoryTotal(<?= $cIndex ?>, <?= $ctIndex ?>)">
        </td>
      <?php endforeach; ?>
      <td id="catTotal_<?= $cIndex ?>_<?= $ctIndex ?>">0</td>
      <td class="catRank" id="catRank_<?= $cIndex ?>_<?= $ctIndex ?>"></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <button type="button" class="btn3"
  onclick="exportCategoryPDF(<?= $cIndex ?>, '<?= $category ?>')">
  Export <?= $category ?> to PDF
</button>
<?php endforeach; ?>

</form>

<br/>
<button type="button" class="btn1" onclick="lockScores()">Lock Scores</button>
<button type="button" class="btn2" onclick="unlockScores()">Edit Scores</button>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

<script>

// Category priority for tie-breaking (higher index = higher priority)
const tieBreakerPriority = [
  "Best in Interview",
  "Best in Gown",
  "Best in Sportswear Attire",
  "Best in Holiday Costume",
  "Best in Production Number"
];

// Convert category names to indexes
const tieBreakerIndexes = tieBreakerPriority.map(
  name => <?= json_encode($categories) ?>.indexOf(name)
);


const categories = <?= count($categories) ?>;
const judges = <?= count($judges) ?>;
const contestants = <?= count($contestants) ?>;

function computeCategoryTotal(cIndex, ctIndex) {
  let total = 0;

  for (let j = 0; j < judges; j++) {
    const input = document.querySelector(
      `input[name='score[${cIndex}][${ctIndex}][${j}]']`
    );
    let val = Number(input.value || 0);
if (val > 10) val = 10;
if (val < 0) val = 0;
input.value = val;
total += val;
  }

  document.getElementById(`catTotal_${cIndex}_${ctIndex}`).innerText = total;
  computeCategoryRanking(cIndex);
}

function computeCategoryRanking(cIndex) {
  let results = [];

  for (let ct = 0; ct < contestants; ct++) {
    const total = Number(
      document.getElementById(`catTotal_${cIndex}_${ct}`).innerText
    );
    results.push({ index: ct, score: total });
  }

  // Sort descending by score
  results.sort((a, b) => {
  if (b.score !== a.score) return b.score - a.score;

  // Apply tie-breaker
  for (let idx of tieBreakerIndexes) {
    const aScore = Number(document.getElementById(`catTotal_${idx}_${a.index}`).innerText);
    const bScore = Number(document.getElementById(`catTotal_${idx}_${b.index}`).innerText);
    if (bScore !== aScore) return bScore - aScore;
  }

  return 0; // Still tied = co-winner
});

  // Clear previous ranks & colors
  results.forEach(res => {
    const cell = document.getElementById(`catRank_${cIndex}_${res.index}`);
    cell.className = "catRank";
    cell.innerText = "";
  });

  let currentRank = 0;
  let lastScore = null;

  results.forEach((res, i) => {
    if (res.score !== lastScore) {
      currentRank++;
      lastScore = res.score;
    }

    const rankCell = document.getElementById(
      `catRank_${cIndex}_${res.index}`
    );

    if (currentRank === 1) {
      rankCell.innerText = "Winner";
      rankCell.classList.add("cat-gold");
    } else if (currentRank === 2) {
      rankCell.innerText = "2";
      rankCell.classList.add("cat-silver");
    } else if (currentRank === 3) {
      rankCell.innerText = "3";
      rankCell.classList.add("cat-bronze");
    } else {
      rankCell.innerText = currentRank;
    }
  });
}


function computeOverall() {
  let results = [];

  document.querySelectorAll("#overallTable tr[data-ct]").forEach(row => {
    const cell = row.querySelector('.rank');
    cell.className = 'rank';
    cell.innerText = '';
  });

  for (let ct = 0; ct < contestants; ct++) {
    let overall = 0;

    for (let c = 0; c < categories; c++) {
      overall += Number(
        document.getElementById(`catTotal_${c}_${ct}`).innerText
      );
    }

    document.getElementById(`overall_${ct}`).innerText = overall;
    results.push({ index: ct, score: overall });
  }

  results.sort((a, b) => b.score - a.score);

  let currentRank = 0;
  let lastScore = null;

  results.forEach(res => {
    if (res.score !== lastScore) {
      currentRank++;
      lastScore = res.score;
    }

    const row = document.querySelector(`tr[data-ct='${res.index}']`);
    const rankCell = row.querySelector('.rank');

    if (currentRank === 1) {
      rankCell.innerText = "Miss Baraklaan 2025";
      rankCell.classList.add("rank-gold");
    } else if (currentRank === 2) {
      rankCell.innerText = "1st Runner-Up";
      rankCell.classList.add("rank-silver");
    } else if (currentRank === 3) {
      rankCell.innerText = "2nd Runner-Up";
      rankCell.classList.add("rank-bronze");
    } else if (currentRank === 4) {
      rankCell.innerText = "3rd Runner-Up";
      rankCell.classList.add("rank-blue");
    } else {
      rankCell.innerText = `${currentRank}th Runner-Up`;
    }
  });
}

function lockScores() {
  document.querySelectorAll("input[type='number']").forEach(input => {
    input.disabled = true;
  });
  alert("Scores are now LOCKED!");
}

function unlockScores() {
  document.querySelectorAll("input[type='number']").forEach(input => {
    input.disabled = false;
  });
  alert("You can now edit the scores!");
}

function exportCategoryPDF(cIndex, categoryName) {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  doc.setFontSize(16);
  doc.text("MISS BARAKLAAN 2025", 14, 15);
  doc.setFontSize(13);
  doc.text(categoryName + " - Results", 14, 25);

  let tableData = [];

  document.querySelectorAll(`#tabulationForm table`)[cIndex]
    .querySelectorAll("tr")
    .forEach((row, rIndex) => {
      if (rIndex === 0) return; // skip header

      const cells = row.querySelectorAll("td");
      if (!cells.length) return;

      let rowData = [];
      rowData.push(cells[0].innerText); // Contestant

      // Judge scores
      for (let i = 1; i <= judges; i++) {
        rowData.push(
          cells[i].querySelector("input")
            ? cells[i].querySelector("input").value || "0"
            : cells[i].innerText
        );
      }

      rowData.push(cells[judges + 1].innerText); // Total
      rowData.push(cells[judges + 2].innerText); // Rank

      tableData.push(rowData);
    });

  let headers = ["Contestant"];
  for (let i = 1; i <= judges; i++) headers.push("Judge " + i);
  headers.push("Total", "Rank");

  doc.autoTable({
    head: [headers],
    body: tableData,
    startY: 35,
    styles: { fontSize: 9 },
    headStyles: { fillColor: [44, 62, 80] }
  });

  doc.save(categoryName.replace(/\s+/g, "_") + "_Results.pdf");
}

function exportOverallPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  doc.setFontSize(16);
  doc.text("MISS BARAKLAAN 2025", 14, 15);
  doc.setFontSize(13);
  doc.text("OVERALL RESULTS", 14, 25);

  let tableData = [];

  document.querySelectorAll("#overallTable tr[data-ct]").forEach(row => {
    const cells = row.querySelectorAll("td");
    if (!cells.length) return;

    tableData.push([
      cells[0].innerText, // Contestant
      cells[1].innerText, // Total Score
      cells[2].innerText  // Rank
    ]);
  });

  doc.autoTable({
    head: [["Contestant", "Total Score", "Rank"]],
    body: tableData,
    startY: 35,
    styles: { fontSize: 10 },
    headStyles: { fillColor: [44, 62, 80] }
  });

  doc.save("Miss_Baraklaan_2025_Overall_Results.pdf");
}

</script>


</body>
</html>
