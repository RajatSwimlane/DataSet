<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Query Builder – Candidates</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 24px 20px; }

    h1 { text-align:center; color:#1a1a2e; font-size:24px; margin-bottom:4px; }
    .subtitle { text-align:center; color:#888; font-size:13px; margin-bottom:20px; }

    /* Nav */
    nav { text-align:center; margin-bottom:22px; }
    nav a { display:inline-block; margin:0 4px; padding:8px 16px; border-radius:6px; text-decoration:none; font-size:13px; font-weight:600; }
    .nav-active { background:#4361ee; color:white; }
    .nav-link   { background:white; color:#4361ee; border:2px solid #4361ee; }
    .nav-link:hover { background:#eef1ff; }

    /* Panel */
    .panel {
      background:white; border-radius:12px;
      box-shadow:0 2px 12px rgba(0,0,0,0.08);
      padding:22px 24px; margin-bottom:20px;
    }
    .panel-title { font-size:14px; font-weight:700; color:#1a1a2e; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
    .panel-title span { background:#4361ee; color:white; border-radius:50%; width:22px; height:22px; display:inline-flex; align-items:center; justify-content:center; font-size:11px; }

    /* Column checkboxes */
    .col-grid { display:flex; flex-wrap:wrap; gap:10px; }
    .col-check { display:flex; align-items:center; gap:6px; background:#f8f9ff; border:2px solid #e0e0e0; border-radius:8px; padding:7px 14px; cursor:pointer; font-size:13px; color:#333; transition:all 0.15s; user-select:none; }
    .col-check:hover { border-color:#4361ee; background:#eef1ff; }
    .col-check input { width:15px; height:15px; accent-color:#4361ee; cursor:pointer; }
    .col-check.checked { border-color:#4361ee; background:#eef1ff; color:#4361ee; font-weight:600; }

    /* Filter rows */
    .filter-rows { display:flex; flex-direction:column; gap:10px; }
    .filter-row { display:flex; gap:8px; align-items:center; flex-wrap:wrap; background:#f8f9ff; border:2px solid #e8eaf6; border-radius:10px; padding:10px 14px; }
    .filter-row select, .filter-row input[type="text"], .filter-row input[type="number"] {
      padding:8px 12px; border:2px solid #ddd; border-radius:7px;
      font-size:13px; color:#333; outline:none; background:white;
      transition:border 0.15s;
    }
    .filter-row select:focus,
    .filter-row input:focus { border-color:#4361ee; }
    .filter-row .col-select  { min-width:180px; }
    .filter-row .op-select   { min-width:160px; }
    .filter-row .val-input   { flex:1; min-width:140px; }
    .remove-btn {
      background:#fee2e2; color:#dc2626; border:none; border-radius:6px;
      width:30px; height:30px; font-size:18px; cursor:pointer; flex-shrink:0;
      display:flex; align-items:center; justify-content:center;
      transition:background 0.15s;
    }
    .remove-btn:hover { background:#fca5a5; }

    .add-btn {
      display:inline-flex; align-items:center; gap:6px;
      padding:9px 18px; background:#f0f9ff; color:#0284c7;
      border:2px dashed #7dd3fc; border-radius:8px;
      font-size:13px; font-weight:600; cursor:pointer;
      transition:all 0.15s; margin-top:6px;
    }
    .add-btn:hover { background:#e0f2fe; border-color:#0284c7; }

    /* Buttons */
    .btn-row { display:flex; gap:10px; margin-top:18px; }
    .btn-search { padding:11px 32px; background:#4361ee; color:white; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; }
    .btn-search:hover { background:#3a0ca3; }
    .btn-reset { padding:11px 20px; background:#f5f5f5; color:#555; border:2px solid #ddd; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; }
    .btn-reset:hover { background:#e5e5e5; }

    /* Active filter tags */
    .tags { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px; }
    .tag { background:#eef1ff; color:#4361ee; border:1px solid #c5cff9; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }

    /* Results */
    .result-info { font-size:13px; color:#555; margin-bottom:12px; }
    .result-info b { color:#4361ee; }

    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.07); }
    thead tr { background:#4361ee; color:white; }
    th { padding:11px 14px; text-align:left; font-size:12px; font-weight:600; white-space:nowrap; }
    td { padding:10px 14px; font-size:12px; color:#333; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
    tr:last-child td { border-bottom:none; }
    tr:nth-child(even) td { background:#f8f9ff; }
    tr:hover td { background:#eef1ff !important; }

    .badge-yes { background:#d4edda; color:#155724; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-no  { background:#f8d7da; color:#721c24; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-imm { background:#fff3cd; color:#856404; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .link-btn  { background:#4361ee; color:white; padding:3px 9px; border-radius:4px; font-size:11px; text-decoration:none; }
    .link-btn:hover { background:#3a0ca3; }
    .no-results { text-align:center; padding:40px; color:#888; font-size:15px; background:white; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.07); }
  </style>
</head>
<body>

<h1>Query Builder</h1>
<p class="subtitle">Choose your columns, pick any filter, get results — no operators needed</p>

<nav>
  <a href="index.php"    class="nav-link">Search</a>
  <a href="filter.php"   class="nav-link">Smart Filter</a>
  <a href="builder.php"  class="nav-active">Query Builder</a>
  <a href="dashboard.php" class="nav-link">Dashboard</a>
  <a href="report.php"   class="nav-link">PDF Report</a>
</nav>

<?php
$pdo = new PDO("pgsql:host=db;dbname=candidates", "admin", "secret");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// All available columns with friendly labels
$allColumns = [
  'full_name'           => 'Full Name',
  'phone_number'        => 'Phone Number',
  'email'               => 'Email',
  'years_experience'    => 'Experience (yrs)',
  'current_location'    => 'Location / City',
  'current_ctc_lpa'     => 'Current CTC (LPA)',
  'expected_ctc_lpa'    => 'Expected CTC (LPA)',
  'willing_to_relocate' => 'Willing to Relocate',
  'notice_period_days'  => 'Notice Period (days)',
  'linkedin_url'        => 'LinkedIn',
  'resume_url'          => 'Resume',
  'submitted_at'        => 'Applied On',
];

// Operators with friendly labels
$operators = [
  'contains'     => 'Contains',
  'not_contains' => 'Does not contain',
  'equals'       => 'Is exactly',
  'not_equals'   => 'Is not',
  'starts_with'  => 'Starts with',
  'ends_with'    => 'Ends with',
  'greater'      => 'Greater than',
  'less'         => 'Less than',
  'gte'          => 'Greater than or equal',
  'lte'          => 'Less than or equal',
  'is_empty'     => 'Is empty / not filled',
  'not_empty'    => 'Is filled',
];

// Get selected display columns (default: show all)
$selectedCols = $_GET['cols'] ?? array_keys($allColumns);
if (!is_array($selectedCols)) $selectedCols = array_keys($allColumns);

// Get filter conditions
$filterCols = $_GET['fc']  ?? [];
$filterOps  = $_GET['fo']  ?? [];
$filterVals = $_GET['fv']  ?? [];
$searched   = isset($_GET['search']);
?>

<form method="GET" action="">

<!-- ── Step 1: Choose columns to display ── -->
<div class="panel">
  <div class="panel-title"><span>1</span> Choose columns to display in results</div>
  <div class="col-grid">
    <?php foreach ($allColumns as $col => $label): ?>
      <label class="col-check <?= in_array($col, $selectedCols) ? 'checked' : '' ?>"
             onclick="this.classList.toggle('checked')">
        <input type="checkbox" name="cols[]" value="<?= $col ?>"
               <?= in_array($col, $selectedCols) ? 'checked' : '' ?>>
        <?= $label ?>
      </label>
    <?php endforeach; ?>
  </div>
</div>

<!-- ── Step 2: Add filters ── -->
<div class="panel">
  <div class="panel-title"><span>2</span> Add filters (optional — leave empty to show all)</div>

  <div class="filter-rows" id="filterRows">
    <?php
    $rowCount = max(1, count($filterCols));
    for ($i = 0; $i < $rowCount; $i++):
      $fc = $filterCols[$i] ?? '';
      $fo = $filterOps[$i]  ?? 'contains';
      $fv = $filterVals[$i] ?? '';
    ?>
    <div class="filter-row" id="row_<?= $i ?>">
      <!-- Column picker -->
      <select class="col-select" name="fc[]" onchange="updateOpList(this)">
        <option value="">-- Choose a column --</option>
        <?php foreach ($allColumns as $col => $label): ?>
          <option value="<?= $col ?>" <?= $fc === $col ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>

      <!-- Operator picker -->
      <select class="op-select" name="fo[]">
        <?php foreach ($operators as $opKey => $opLabel): ?>
          <option value="<?= $opKey ?>" <?= $fo === $opKey ? 'selected' : '' ?>><?= $opLabel ?></option>
        <?php endforeach; ?>
      </select>

      <!-- Value input -->
      <input type="text" class="val-input" name="fv[]"
             placeholder="Type value here..."
             value="<?= htmlspecialchars($fv) ?>"/>

      <!-- Remove button (keep at least 1 row) -->
      <button type="button" class="remove-btn" onclick="removeRow('row_<?= $i ?>')">×</button>
    </div>
    <?php endfor; ?>
  </div>

  <div style="margin-top:10px;">
    <button type="button" class="add-btn" onclick="addRow()">+ Add another filter</button>
  </div>
</div>

<!-- ── Buttons ── -->
<div class="btn-row">
  <button type="submit" name="search" value="1" class="btn-search">Run Query</button>
  <a href="builder.php" class="btn-reset">Reset Everything</a>
</div>

</form>

<?php if ($searched):

  // Build WHERE clause
  $conditions = [];
  $params     = [];
  $activeTags = [];

  foreach ($filterCols as $i => $col) {
    if (empty($col)) continue;
    $op  = $filterOps[$i]  ?? 'contains';
    $val = $filterVals[$i] ?? '';
    $ph  = ":p$i";

    $colLabel = $allColumns[$col] ?? $col;
    $opLabel  = $operators[$op]   ?? $op;

    switch ($op) {
      case 'contains':
        $conditions[] = "CAST($col AS TEXT) ILIKE $ph";
        $params[$ph]  = "%$val%";
        $activeTags[] = "$colLabel contains \"$val\"";
        break;
      case 'not_contains':
        $conditions[] = "CAST($col AS TEXT) NOT ILIKE $ph";
        $params[$ph]  = "%$val%";
        $activeTags[] = "$colLabel does not contain \"$val\"";
        break;
      case 'equals':
        $conditions[] = "CAST($col AS TEXT) ILIKE $ph";
        $params[$ph]  = $val;
        $activeTags[] = "$colLabel = \"$val\"";
        break;
      case 'not_equals':
        $conditions[] = "CAST($col AS TEXT) NOT ILIKE $ph";
        $params[$ph]  = $val;
        $activeTags[] = "$colLabel ≠ \"$val\"";
        break;
      case 'starts_with':
        $conditions[] = "CAST($col AS TEXT) ILIKE $ph";
        $params[$ph]  = "$val%";
        $activeTags[] = "$colLabel starts with \"$val\"";
        break;
      case 'ends_with':
        $conditions[] = "CAST($col AS TEXT) ILIKE $ph";
        $params[$ph]  = "%$val";
        $activeTags[] = "$colLabel ends with \"$val\"";
        break;
      case 'greater':
        $conditions[] = "$col > $ph";
        $params[$ph]  = $val;
        $activeTags[] = "$colLabel > $val";
        break;
      case 'less':
        $conditions[] = "$col < $ph";
        $params[$ph]  = $val;
        $activeTags[] = "$colLabel < $val";
        break;
      case 'gte':
        $conditions[] = "$col >= $ph";
        $params[$ph]  = $val;
        $activeTags[] = "$colLabel ≥ $val";
        break;
      case 'lte':
        $conditions[] = "$col <= $ph";
        $params[$ph]  = $val;
        $activeTags[] = "$colLabel ≤ $val";
        break;
      case 'is_empty':
        $conditions[] = "($col IS NULL OR CAST($col AS TEXT) = '')";
        $activeTags[] = "$colLabel is empty";
        break;
      case 'not_empty':
        $conditions[] = "($col IS NOT NULL AND CAST($col AS TEXT) != '')";
        $activeTags[] = "$colLabel is filled";
        break;
    }
  }

  $where = count($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

  // Build SELECT columns
  $safeCols = array_intersect($selectedCols, array_keys($allColumns));
  if (empty($safeCols)) $safeCols = array_keys($allColumns);

  // Always include id for row numbering (hidden)
  $selectList = implode(', ', array_map(fn($c) => '"'.$c.'"', $safeCols));

  $sql  = "SELECT $selectList FROM candidates $where ORDER BY years_experience DESC NULLS LAST";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $rows  = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $count = count($rows);
?>

<div style="margin-top:28px;">

  <?php if (!empty($activeTags)): ?>
  <div class="tags">
    <?php foreach ($activeTags as $t): ?>
      <span class="tag"><?= htmlspecialchars($t) ?></span>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <p class="result-info">Found <b><?= $count ?></b> candidate(s)</p>

  <?php if ($count === 0): ?>
    <div class="no-results">No candidates match your filters. Try different conditions.</div>
  <?php else: ?>
  <div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <?php foreach ($safeCols as $col): ?>
          <th><?= $allColumns[$col] ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <?php foreach ($safeCols as $col):
        $val = $r[$col] ?? null;
      ?>
      <td>
        <?php
        if ($val === null || $val === '') { echo '—'; }
        elseif ($col === 'willing_to_relocate') {
          echo $val ? '<span class="badge-yes">Yes</span>' : '<span class="badge-no">No</span>';
        } elseif ($col === 'notice_period_days') {
          echo $val == 0 ? '<span class="badge-imm">Immediate</span>' : "$val days";
        } elseif ($col === 'linkedin_url') {
          echo '<a href="'.htmlspecialchars($val).'" target="_blank" class="link-btn">View</a>';
        } elseif ($col === 'resume_url') {
          echo '<a href="'.htmlspecialchars($val).'" target="_blank" class="link-btn">Open</a>';
        } elseif (in_array($col, ['current_ctc_lpa','expected_ctc_lpa'])) {
          echo $val . ' LPA';
        } elseif ($col === 'years_experience') {
          echo $val . ' yrs';
        } else {
          echo htmlspecialchars($val);
        }
        ?>
      </td>
      <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<script>
let rowCounter = <?= $rowCount ?>;

const allColumns = <?= json_encode($allColumns) ?>;
const operators  = <?= json_encode($operators) ?>;

function addRow() {
  const container = document.getElementById('filterRows');
  const id = 'row_' + rowCounter++;
  const colOpts = Object.entries(allColumns).map(([v,l]) =>
    `<option value="${v}">${l}</option>`).join('');
  const opOpts  = Object.entries(operators).map(([v,l]) =>
    `<option value="${v}">${l}</option>`).join('');

  const div = document.createElement('div');
  div.className = 'filter-row';
  div.id = id;
  div.innerHTML = `
    <select class="col-select" name="fc[]">
      <option value="">-- Choose a column --</option>
      ${colOpts}
    </select>
    <select class="op-select" name="fo[]">${opOpts}</select>
    <input type="text" class="val-input" name="fv[]" placeholder="Type value here..."/>
    <button type="button" class="remove-btn" onclick="removeRow('${id}')">×</button>
  `;
  container.appendChild(div);
}

function removeRow(id) {
  const rows = document.querySelectorAll('.filter-row');
  if (rows.length <= 1) {
    // clear the row instead of removing
    const row = document.getElementById(id);
    row.querySelectorAll('select')[0].value = '';
    row.querySelector('input').value = '';
    return;
  }
  document.getElementById(id)?.remove();
}
</script>

</body>
</html>
