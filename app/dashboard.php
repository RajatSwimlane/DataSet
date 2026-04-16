<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Candidate Dashboard</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 24px 20px; }

    h1 { text-align: center; color: #1a1a2e; font-size: 26px; margin-bottom: 6px; }
    .subtitle { text-align: center; color: #666; font-size: 13px; margin-bottom: 28px; }

    nav { text-align: center; margin-bottom: 28px; }
    nav a {
      display: inline-block; margin: 0 6px;
      padding: 8px 20px; border-radius: 6px;
      text-decoration: none; font-size: 14px; font-weight: 600;
    }
    .nav-active { background: #4361ee; color: white; }
    .nav-link   { background: white; color: #4361ee; border: 2px solid #4361ee; }
    .nav-link:hover { background: #eef1ff; }

    /* ── Stat cards ── */
    .cards { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 28px; }
    .card {
      flex: 1; min-width: 150px;
      background: white; border-radius: 10px;
      padding: 20px 18px; text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    }
    .card .num { font-size: 32px; font-weight: 700; color: #4361ee; }
    .card .lbl { font-size: 12px; color: #888; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }

    /* ── Section headers ── */
    h2 { font-size: 16px; color: #1a1a2e; margin: 28px 0 12px; border-left: 4px solid #4361ee; padding-left: 10px; }

    /* ── Tables ── */
    .table-wrap { overflow-x: auto; margin-bottom: 8px; }
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.07); }
    thead tr { background: #4361ee; color: white; }
    th { padding: 11px 13px; text-align: left; font-size: 12px; font-weight: 600; white-space: nowrap; }
    td { padding: 10px 13px; font-size: 12px; color: #333; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:nth-child(even) td { background: #f8f9ff; }
    tr:hover td { background: #eef1ff !important; }

    .badge-yes { background:#d4edda; color:#155724; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-no  { background:#f8d7da; color:#721c24; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-imm { background:#fff3cd; color:#856404; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .link-btn  { background:#4361ee; color:white; padding:3px 9px; border-radius:4px; font-size:11px; text-decoration:none; }
    .link-btn:hover { background:#3a0ca3; }

    /* ── Location bar chart ── */
    .bar-row { display:flex; align-items:center; gap:10px; margin-bottom:8px; }
    .bar-label { width: 140px; font-size: 12px; color: #333; text-align:right; flex-shrink:0; }
    .bar-track { flex:1; background:#e9ecef; border-radius:4px; height:22px; }
    .bar-fill  { height:22px; background:#4361ee; border-radius:4px; display:flex; align-items:center; padding-left:8px; color:white; font-size:11px; font-weight:600; min-width:30px; }
  </style>
</head>
<body>

<h1>Candidate Observability Dashboard</h1>
<p class="subtitle">Live data from PostgreSQL · Auto-refreshed on every page load</p>

<nav>
  <a href="index.php"     class="nav-link">Search</a>
  <a href="filter.php"    class="nav-link">Smart Filter</a>
  <a href="builder.php"   class="nav-link">Query Builder</a>
  <a href="dashboard.php" class="nav-active">Dashboard</a>
  <a href="report.php"    class="nav-link">PDF Report</a>
</nav>

<?php
$pdo = new PDO("pgsql:host=db;dbname=candidates", "admin", "secret");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// ── Stats ──
$stats = $pdo->query("
  SELECT
    COUNT(*)                                              AS total,
    COUNT(*) FILTER (WHERE notice_period_days = 0)        AS immediate,
    COUNT(*) FILTER (WHERE willing_to_relocate = TRUE)    AS relocate,
    COUNT(*) FILTER (WHERE notice_period_days <= 30
                     AND willing_to_relocate = TRUE)      AS shortlisted,
    ROUND(AVG(years_experience),1)                        AS avg_exp,
    ROUND(AVG(expected_ctc_lpa),1)                        AS avg_expected
  FROM candidates
")->fetch(PDO::FETCH_ASSOC);
?>

<!-- ── Stat Cards ── -->
<div class="cards">
  <div class="card"><div class="num"><?= $stats['total'] ?></div><div class="lbl">Total Applicants</div></div>
  <div class="card"><div class="num"><?= $stats['immediate'] ?></div><div class="lbl">Immediate Joiners</div></div>
  <div class="card"><div class="num"><?= $stats['relocate'] ?></div><div class="lbl">Willing to Relocate</div></div>
  <div class="card"><div class="num"><?= $stats['shortlisted'] ?></div><div class="lbl">Shortlisted (≤30d)</div></div>
  <div class="card"><div class="num"><?= $stats['avg_exp'] ?> yrs</div><div class="lbl">Avg Experience</div></div>
  <div class="card"><div class="num"><?= $stats['avg_expected'] ?> LPA</div><div class="lbl">Avg Expected CTC</div></div>
</div>

<!-- ── Applications by City ── -->
<h2>Applications by City</h2>
<?php
$cities = $pdo->query("
  SELECT COALESCE(NULLIF(TRIM(current_location),''), 'Not Specified') AS city,
         COUNT(*) AS cnt
  FROM candidates
  GROUP BY city ORDER BY cnt DESC
")->fetchAll(PDO::FETCH_ASSOC);
$maxCity = $cities[0]['cnt'];
?>
<?php foreach ($cities as $c): ?>
<div class="bar-row">
  <div class="bar-label"><?= htmlspecialchars($c['city']) ?></div>
  <div class="bar-track">
    <div class="bar-fill" style="width:<?= round(($c['cnt']/$maxCity)*100) ?>%">
      <?= $c['cnt'] ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- ── Experience Distribution ── -->
<h2>Experience Distribution</h2>
<?php
$expBands = $pdo->query("
  SELECT
    CASE
      WHEN years_experience < 2   THEN '< 2 years'
      WHEN years_experience < 3   THEN '2 – 3 years'
      WHEN years_experience < 4   THEN '3 – 4 years'
      WHEN years_experience < 5   THEN '4 – 5 years'
      ELSE '5+ years'
    END AS band,
    COUNT(*) AS cnt
  FROM candidates
  GROUP BY band ORDER BY MIN(years_experience)
")->fetchAll(PDO::FETCH_ASSOC);
$maxExp = max(array_column($expBands, 'cnt'));
?>
<?php foreach ($expBands as $b): ?>
<div class="bar-row">
  <div class="bar-label"><?= $b['band'] ?></div>
  <div class="bar-track">
    <div class="bar-fill" style="width:<?= round(($b['cnt']/$maxExp)*100) ?>%; background:#3a0ca3;">
      <?= $b['cnt'] ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- ── Notice Period Distribution ── -->
<h2>Notice Period Distribution</h2>
<?php
$notice = $pdo->query("
  SELECT
    CASE
      WHEN notice_period_days = 0          THEN 'Immediate (0 days)'
      WHEN notice_period_days <= 15        THEN '1 – 15 days'
      WHEN notice_period_days <= 30        THEN '16 – 30 days'
      WHEN notice_period_days <= 60        THEN '31 – 60 days'
      ELSE '60+ days'
    END AS band,
    COUNT(*) AS cnt
  FROM candidates
  GROUP BY band ORDER BY MIN(notice_period_days)
")->fetchAll(PDO::FETCH_ASSOC);
$maxNotice = max(array_column($notice, 'cnt'));
?>
<?php foreach ($notice as $n): ?>
<div class="bar-row">
  <div class="bar-label"><?= $n['band'] ?></div>
  <div class="bar-track">
    <div class="bar-fill" style="width:<?= round(($n['cnt']/$maxNotice)*100) ?>%; background:#7209b7;">
      <?= $n['cnt'] ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- ── Shortlisted Candidates ── -->
<h2>Shortlisted Candidates (Bangalore · ≤30 days notice · Willing to Relocate)</h2>
<div class="table-wrap">
<table>
  <thead><tr>
    <th>#</th><th>Name</th><th>Phone</th><th>Email</th>
    <th>Exp</th><th>Current CTC</th><th>Expected CTC</th>
    <th>Notice</th><th>LinkedIn</th><th>Resume</th>
  </tr></thead>
  <tbody>
  <?php
  $sl = $pdo->query("SELECT * FROM v_shortlisted")->fetchAll(PDO::FETCH_ASSOC);
  foreach ($sl as $i => $r): ?>
  <tr>
    <td><?= $i+1 ?></td>
    <td><strong><?= htmlspecialchars($r['full_name']) ?></strong></td>
    <td><?= htmlspecialchars($r['phone_number'] ?? '—') ?></td>
    <td><?= htmlspecialchars($r['email'] ?? '—') ?></td>
    <td><?= $r['years_experience'] ?> yrs</td>
    <td><?= $r['current_ctc_lpa'] ? $r['current_ctc_lpa'].' LPA' : '—' ?></td>
    <td><?= $r['expected_ctc_lpa'].' LPA' ?></td>
    <td><?= $r['notice_period_days'] == 0 ? '<span class="badge-imm">Immediate</span>' : $r['notice_period_days'].' days' ?></td>
    <td><?= $r['linkedin_url'] ? '<a href="'.htmlspecialchars($r['linkedin_url']).'" target="_blank" class="link-btn">View</a>' : '—' ?></td>
    <td><?= $r['resume_url'] ? '<a href="'.htmlspecialchars($r['resume_url']).'" target="_blank" class="link-btn">Open</a>' : '—' ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<!-- ── All Candidates ── -->
<h2>All Candidates (<?= $stats['total'] ?> total)</h2>
<div class="table-wrap">
<table>
  <thead><tr>
    <th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Exp</th>
    <th>Location</th><th>Current CTC</th><th>Expected CTC</th>
    <th>Relocate</th><th>Notice</th><th>LinkedIn</th><th>Resume</th>
  </tr></thead>
  <tbody>
  <?php
  $all = $pdo->query("
    SELECT id, full_name, phone_number, email, years_experience, current_location,
           current_ctc_lpa, expected_ctc_lpa,
           CASE WHEN willing_to_relocate THEN 'Yes' ELSE 'No' END AS relocate,
           notice_period_days, linkedin_url, resume_url
    FROM candidates ORDER BY id
  ")->fetchAll(PDO::FETCH_ASSOC);
  foreach ($all as $i => $r): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><strong><?= htmlspecialchars($r['full_name']) ?></strong></td>
    <td><?= htmlspecialchars($r['phone_number'] ?? '—') ?></td>
    <td><?= htmlspecialchars($r['email'] ?? '—') ?></td>
    <td><?= $r['years_experience'] ?> yrs</td>
    <td><?= htmlspecialchars($r['current_location'] ?? '—') ?></td>
    <td><?= $r['current_ctc_lpa'] ? $r['current_ctc_lpa'].' LPA' : '—' ?></td>
    <td><?= $r['expected_ctc_lpa'].' LPA' ?></td>
    <td><span class="<?= $r['relocate']==='Yes' ? 'badge-yes' : 'badge-no' ?>"><?= $r['relocate'] ?></span></td>
    <td><?= $r['notice_period_days'] == 0 ? '<span class="badge-imm">Immediate</span>' : $r['notice_period_days'].' days' ?></td>
    <td><?= $r['linkedin_url'] ? '<a href="'.htmlspecialchars($r['linkedin_url']).'" target="_blank" class="link-btn">View</a>' : '—' ?></td>
    <td><?= $r['resume_url'] ? '<a href="'.htmlspecialchars($r['resume_url']).'" target="_blank" class="link-btn">Open</a>' : '—' ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

</body>
</html>
