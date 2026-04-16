<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Smart Filter – Candidates</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 24px 20px; }

    h1 { text-align:center; color:#1a1a2e; font-size:24px; margin-bottom:4px; }
    .subtitle { text-align:center; color:#888; font-size:13px; margin-bottom:24px; }

    nav { text-align:center; margin-bottom:24px; }
    nav a { display:inline-block; margin:0 5px; padding:8px 18px; border-radius:6px; text-decoration:none; font-size:13px; font-weight:600; }
    .nav-active { background:#4361ee; color:white; }
    .nav-link   { background:white; color:#4361ee; border:2px solid #4361ee; }
    .nav-link:hover { background:#eef1ff; }

    /* ── Filter Panel ── */
    .filter-panel {
      background:white; border-radius:12px;
      box-shadow:0 2px 12px rgba(0,0,0,0.08);
      padding:24px 28px; margin-bottom:24px;
    }
    .filter-panel h2 { font-size:15px; color:#1a1a2e; margin-bottom:18px; }

    .filter-grid {
      display:grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap:16px;
    }

    .filter-group { display:flex; flex-direction:column; gap:6px; }
    .filter-group label { font-size:12px; font-weight:600; color:#555; text-transform:uppercase; letter-spacing:0.4px; }

    .filter-group input[type="text"],
    .filter-group select {
      padding:10px 12px;
      border:2px solid #e0e0e0;
      border-radius:8px;
      font-size:13px;
      color:#333;
      outline:none;
      transition:border 0.2s;
      background:white;
      width:100%;
    }
    .filter-group input:focus,
    .filter-group select:focus { border-color:#4361ee; }

    /* Range slider */
    .range-row { display:flex; gap:8px; }
    .range-row input[type="number"] {
      flex:1; padding:10px 8px;
      border:2px solid #e0e0e0; border-radius:8px;
      font-size:13px; color:#333; outline:none;
      transition:border 0.2s; width:100%;
    }
    .range-row input:focus { border-color:#4361ee; }
    .range-sep { align-self:center; color:#aaa; font-size:13px; font-weight:600; }

    /* Checkbox group */
    .check-group { display:flex; gap:16px; flex-wrap:wrap; padding-top:4px; }
    .check-label { display:flex; align-items:center; gap:6px; font-size:13px; color:#333; cursor:pointer; }
    .check-label input { width:16px; height:16px; accent-color:#4361ee; cursor:pointer; }

    /* Buttons */
    .btn-row { display:flex; gap:10px; margin-top:20px; flex-wrap:wrap; }
    .btn-search {
      padding:11px 32px; background:#4361ee; color:white;
      border:none; border-radius:8px; font-size:14px;
      font-weight:600; cursor:pointer; transition:background 0.2s;
    }
    .btn-search:hover { background:#3a0ca3; }
    .btn-reset {
      padding:11px 24px; background:#f0f2f5; color:#555;
      border:2px solid #ddd; border-radius:8px; font-size:14px;
      font-weight:600; cursor:pointer; text-decoration:none;
      display:inline-flex; align-items:center;
    }
    .btn-reset:hover { background:#e0e0e0; }

    /* ── Results ── */
    .result-info { font-size:13px; color:#555; margin-bottom:12px; }
    .result-info span { font-weight:700; color:#4361ee; }

    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.07); }
    thead tr { background:#4361ee; color:white; }
    th { padding:11px 13px; text-align:left; font-size:12px; font-weight:600; white-space:nowrap; }
    td { padding:10px 13px; font-size:12px; color:#333; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
    tr:last-child td { border-bottom:none; }
    tr:nth-child(even) td { background:#f8f9ff; }
    tr:hover td { background:#eef1ff !important; }

    .badge-yes { background:#d4edda; color:#155724; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-no  { background:#f8d7da; color:#721c24; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-imm { background:#fff3cd; color:#856404; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .link-btn  { background:#4361ee; color:white; padding:3px 9px; border-radius:4px; font-size:11px; text-decoration:none; }
    .link-btn:hover { background:#3a0ca3; }

    .no-results { text-align:center; padding:50px; color:#888; font-size:15px; background:white; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.07); }

    .active-filters { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; }
    .filter-tag {
      background:#eef1ff; color:#4361ee; border:1px solid #c5cff9;
      padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;
    }
  </style>
</head>
<body>

<h1>Smart Candidate Filter</h1>
<p class="subtitle">Use the filters below — no special characters or operators needed</p>

<nav>
  <a href="index.php"     class="nav-link">Search</a>
  <a href="filter.php"    class="nav-active">Smart Filter</a>
  <a href="builder.php"   class="nav-link">Query Builder</a>
  <a href="dashboard.php" class="nav-link">Dashboard</a>
</nav>

<?php
$pdo = new PDO("pgsql:host=db;dbname=candidates", "admin", "secret");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch distinct locations for dropdown
$locations = $pdo->query("
  SELECT DISTINCT TRIM(current_location) AS loc
  FROM candidates
  WHERE current_location IS NOT NULL AND TRIM(current_location) != ''
  ORDER BY loc
")->fetchAll(PDO::FETCH_COLUMN);

// Get filter values from form
$name         = trim($_GET['name']         ?? '');
$location     = trim($_GET['location']     ?? '');
$exp_min      = $_GET['exp_min']      ?? '';
$exp_max      = $_GET['exp_max']      ?? '';
$ctc_min      = $_GET['ctc_min']      ?? '';
$ctc_max      = $_GET['ctc_max']      ?? '';
$notice_max   = $_GET['notice_max']   ?? '';
$relocate     = $_GET['relocate']     ?? 'all';
$immediate    = isset($_GET['immediate']);
$searched     = isset($_GET['search']);
?>

<!-- ── Filter Form ── -->
<div class="filter-panel">
  <h2>Filter Candidates</h2>
  <form method="GET" action="">
    <div class="filter-grid">

      <!-- Name / Email / Phone -->
      <div class="filter-group">
        <label>Name / Email / Phone</label>
        <input type="text" name="name" placeholder="e.g. Riya, Singh, 9617..."
               value="<?= htmlspecialchars($name) ?>"/>
      </div>

      <!-- City -->
      <div class="filter-group">
        <label>City / Location</label>
        <select name="location">
          <option value="">All Cities</option>
          <?php foreach ($locations as $loc): ?>
            <option value="<?= htmlspecialchars($loc) ?>"
              <?= $location === $loc ? 'selected' : '' ?>>
              <?= htmlspecialchars($loc) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Experience Range -->
      <div class="filter-group">
        <label>Experience (years)</label>
        <div class="range-row">
          <input type="number" name="exp_min" placeholder="Min" min="0" max="20" step="0.5"
                 value="<?= htmlspecialchars($exp_min) ?>"/>
          <span class="range-sep">to</span>
          <input type="number" name="exp_max" placeholder="Max" min="0" max="20" step="0.5"
                 value="<?= htmlspecialchars($exp_max) ?>"/>
        </div>
      </div>

      <!-- Expected CTC Range -->
      <div class="filter-group">
        <label>Expected CTC (LPA)</label>
        <div class="range-row">
          <input type="number" name="ctc_min" placeholder="Min" min="0" step="0.5"
                 value="<?= htmlspecialchars($ctc_min) ?>"/>
          <span class="range-sep">to</span>
          <input type="number" name="ctc_max" placeholder="Max" min="0" step="0.5"
                 value="<?= htmlspecialchars($ctc_max) ?>"/>
        </div>
      </div>

      <!-- Notice Period -->
      <div class="filter-group">
        <label>Max Notice Period (days)</label>
        <select name="notice_max">
          <option value="">Any notice period</option>
          <option value="0"  <?= $notice_max==='0'  ? 'selected':'' ?>>Immediate only (0 days)</option>
          <option value="15" <?= $notice_max==='15' ? 'selected':'' ?>>Up to 15 days</option>
          <option value="30" <?= $notice_max==='30' ? 'selected':'' ?>>Up to 30 days</option>
          <option value="45" <?= $notice_max==='45' ? 'selected':'' ?>>Up to 45 days</option>
          <option value="60" <?= $notice_max==='60' ? 'selected':'' ?>>Up to 60 days</option>
        </select>
      </div>

      <!-- Willing to Relocate -->
      <div class="filter-group">
        <label>Willing to Relocate</label>
        <select name="relocate">
          <option value="all" <?= $relocate==='all' ? 'selected':'' ?>>All Candidates</option>
          <option value="yes" <?= $relocate==='yes' ? 'selected':'' ?>>Yes — Willing to Relocate</option>
          <option value="no"  <?= $relocate==='no'  ? 'selected':'' ?>>No — Not Willing</option>
        </select>
      </div>

    </div>

    <div class="btn-row">
      <button type="submit" name="search" value="1" class="btn-search">Apply Filters</button>
      <a href="filter.php" class="btn-reset">Reset All</a>
    </div>
  </form>
</div>

<?php if ($searched):

  // ── Build query dynamically ──
  $conditions = [];
  $params     = [];

  if ($name !== '') {
    $conditions[] = "(full_name ILIKE :name OR email ILIKE :name OR phone_number ILIKE :name)";
    $params[':name'] = '%' . $name . '%';
  }
  if ($location !== '') {
    $conditions[] = "TRIM(current_location) ILIKE :location";
    $params[':location'] = '%' . $location . '%';
  }
  if ($exp_min !== '') {
    $conditions[] = "years_experience >= :exp_min";
    $params[':exp_min'] = (float)$exp_min;
  }
  if ($exp_max !== '') {
    $conditions[] = "years_experience <= :exp_max";
    $params[':exp_max'] = (float)$exp_max;
  }
  if ($ctc_min !== '') {
    $conditions[] = "expected_ctc_lpa >= :ctc_min";
    $params[':ctc_min'] = (float)$ctc_min;
  }
  if ($ctc_max !== '') {
    $conditions[] = "expected_ctc_lpa <= :ctc_max";
    $params[':ctc_max'] = (float)$ctc_max;
  }
  if ($notice_max !== '') {
    $conditions[] = "notice_period_days <= :notice_max";
    $params[':notice_max'] = (int)$notice_max;
  }
  if ($relocate === 'yes') {
    $conditions[] = "willing_to_relocate = TRUE";
  } elseif ($relocate === 'no') {
    $conditions[] = "willing_to_relocate = FALSE";
  }

  $where = count($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

  $sql  = "SELECT id, full_name, phone_number, email, years_experience,
                  current_location, current_ctc_lpa, expected_ctc_lpa,
                  willing_to_relocate, notice_period_days, linkedin_url, resume_url
           FROM candidates $where ORDER BY years_experience DESC";

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $rows  = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $count = count($rows);

  // ── Show active filters as tags ──
  $tags = [];
  if ($name       !== '') $tags[] = "Name: $name";
  if ($location   !== '') $tags[] = "City: $location";
  if ($exp_min    !== '') $tags[] = "Exp ≥ {$exp_min} yrs";
  if ($exp_max    !== '') $tags[] = "Exp ≤ {$exp_max} yrs";
  if ($ctc_min    !== '') $tags[] = "CTC ≥ {$ctc_min} LPA";
  if ($ctc_max    !== '') $tags[] = "CTC ≤ {$ctc_max} LPA";
  if ($notice_max !== '') $tags[] = "Notice ≤ {$notice_max} days";
  if ($relocate === 'yes') $tags[] = "Relocate: Yes";
  if ($relocate === 'no')  $tags[] = "Relocate: No";
  if (empty($tags))        $tags[] = "No filters applied — showing all";
?>

<!-- Active filter tags -->
<div class="active-filters">
  <?php foreach ($tags as $t): ?>
    <span class="filter-tag"><?= htmlspecialchars($t) ?></span>
  <?php endforeach; ?>
</div>

<p class="result-info">Found <span><?= $count ?></span> candidate(s)</p>

<?php if ($count === 0): ?>
  <div class="no-results">No candidates match your filters. Try adjusting the criteria.</div>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Full Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Exp</th>
      <th>Location</th>
      <th>Current CTC</th>
      <th>Expected CTC</th>
      <th>Relocate</th>
      <th>Notice</th>
      <th>LinkedIn</th>
      <th>Resume</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $i => $r): ?>
  <tr>
    <td><?= $i + 1 ?></td>
    <td><strong><?= htmlspecialchars($r['full_name']) ?></strong></td>
    <td><?= htmlspecialchars($r['phone_number'] ?? '—') ?></td>
    <td><?= htmlspecialchars($r['email'] ?? '—') ?></td>
    <td><?= $r['years_experience'] ?> yrs</td>
    <td><?= htmlspecialchars($r['current_location'] ?? '—') ?></td>
    <td><?= $r['current_ctc_lpa'] ? $r['current_ctc_lpa'] . ' LPA' : '—' ?></td>
    <td><?= $r['expected_ctc_lpa'] . ' LPA' ?></td>
    <td>
      <span class="<?= $r['willing_to_relocate'] ? 'badge-yes' : 'badge-no' ?>">
        <?= $r['willing_to_relocate'] ? 'Yes' : 'No' ?>
      </span>
    </td>
    <td>
      <?= $r['notice_period_days'] == 0
        ? '<span class="badge-imm">Immediate</span>'
        : $r['notice_period_days'] . ' days' ?>
    </td>
    <td>
      <?= $r['linkedin_url']
        ? '<a href="' . htmlspecialchars($r['linkedin_url']) . '" target="_blank" class="link-btn">View</a>'
        : '—' ?>
    </td>
    <td>
      <?= $r['resume_url']
        ? '<a href="' . htmlspecialchars($r['resume_url']) . '" target="_blank" class="link-btn">Open</a>'
        : '—' ?>
    </td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; endif; ?>

</body>
</html>
