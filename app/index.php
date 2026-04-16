<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Candidate Search</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f0f2f5;
      min-height: 100vh;
      padding: 30px 20px;
    }

    h1 {
      text-align: center;
      color: #1a1a2e;
      margin-bottom: 24px;
      font-size: 26px;
      letter-spacing: 0.5px;
    }

    .search-bar {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }

    .search-bar input {
      width: 380px;
      padding: 12px 18px;
      border: 2px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: border 0.2s;
    }

    .search-bar input:focus { border-color: #4361ee; }

    .search-bar button {
      padding: 12px 28px;
      background: #4361ee;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      cursor: pointer;
      transition: background 0.2s;
    }

    .search-bar button:hover { background: #3a0ca3; }

    .clear-btn {
      padding: 12px 20px;
      background: #e63946;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      cursor: pointer;
      text-decoration: none;
    }

    .clear-btn:hover { background: #c1121f; }

    .stats {
      text-align: center;
      margin-bottom: 16px;
      color: #555;
      font-size: 14px;
    }

    .stats span { font-weight: bold; color: #4361ee; }

    .table-wrap { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }

    thead tr { background: #4361ee; color: white; }

    th {
      padding: 13px 14px;
      text-align: left;
      font-size: 13px;
      font-weight: 600;
      white-space: nowrap;
    }

    td {
      padding: 11px 14px;
      font-size: 13px;
      color: #333;
      border-bottom: 1px solid #f0f0f0;
      vertical-align: middle;
    }

    tr:last-child td { border-bottom: none; }
    tr:nth-child(even) { background: #f8f9ff; }
    tr:hover td { background: #eef1ff; }

    .badge-yes {
      background: #d4edda; color: #155724;
      padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;
    }
    .badge-no {
      background: #f8d7da; color: #721c24;
      padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;
    }

    .link-btn {
      background: #4361ee; color: white;
      padding: 4px 10px; border-radius: 5px;
      font-size: 12px; text-decoration: none;
    }
    .link-btn:hover { background: #3a0ca3; }

    .no-results {
      text-align: center;
      padding: 50px;
      color: #888;
      font-size: 16px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }

    .hint {
      text-align: center;
      color: #999;
      font-size: 13px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<h1>Candidate Search Portal</h1>

<div style="text-align:center;margin-bottom:20px;">
  <a href="index.php"     style="display:inline-block;margin:0 5px;padding:8px 18px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;background:#4361ee;color:white;">Search</a>
  <a href="filter.php"    style="display:inline-block;margin:0 5px;padding:8px 18px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;background:white;color:#4361ee;border:2px solid #4361ee;">Smart Filter</a>
  <a href="dashboard.php" style="display:inline-block;margin:0 5px;padding:8px 18px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;background:white;color:#4361ee;border:2px solid #4361ee;">Dashboard</a>
</div>

<form method="GET" action="">
  <div class="search-bar">
    <input
      type="text"
      name="q"
      placeholder="Search by name, email, phone or city..."
      value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
      autofocus
    />
    <button type="submit">Search</button>
    <?php if (!empty($_GET['q'])): ?>
      <a href="/" class="clear-btn">Clear</a>
    <?php endif; ?>
  </div>
</form>

<p class="hint">Type any part of a name, city, phone number or email — no special characters needed</p>

<?php
$host   = 'db';
$dbname = 'candidates';
$user   = 'admin';
$pass   = 'secret';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = trim($_GET['q'] ?? '');

    if ($query !== '') {
        $stmt = $pdo->prepare("SELECT * FROM search_candidates(:q)");
        $stmt->execute([':q' => $query]);
    } else {
        $stmt = $pdo->query("SELECT id, full_name, phone_number, email,
            years_experience, current_location, current_ctc_lpa, expected_ctc_lpa,
            CASE WHEN willing_to_relocate THEN 'Yes' ELSE 'No' END AS willing_to_relocate,
            notice_period_days, linkedin_url, resume_url
            FROM candidates ORDER BY submitted_at");
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $count = count($rows);

    if ($query !== '') {
        echo "<p class='stats'>Found <span>$count</span> result(s) for \"<strong>" . htmlspecialchars($query) . "</strong>\"</p>";
    } else {
        echo "<p class='stats'>Showing all <span>$count</span> candidates</p>";
    }

    if ($count === 0): ?>
      <div class="no-results">No candidates found. Try a different search.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Full Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Exp (yrs)</th>
              <th>Location</th>
              <th>Current CTC</th>
              <th>Expected CTC</th>
              <th>Relocate</th>
              <th>Notice (days)</th>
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
              <td><?= $r['years_experience'] ?></td>
              <td><?= htmlspecialchars($r['current_location'] ?? '—') ?></td>
              <td><?= $r['current_ctc_lpa'] ? $r['current_ctc_lpa'] . ' LPA' : '—' ?></td>
              <td><?= $r['expected_ctc_lpa'] ? $r['expected_ctc_lpa'] . ' LPA' : '—' ?></td>
              <td>
                <?php $rel = $r['willing_to_relocate']; ?>
                <span class="<?= $rel === 'Yes' ? 'badge-yes' : 'badge-no' ?>">
                  <?= $rel ?>
                </span>
              </td>
              <td><?= $r['notice_period_days'] == 0 ? '<strong style="color:green">Immediate</strong>' : $r['notice_period_days'] ?></td>
              <td>
                <?php if (!empty($r['linkedin_url']) && $r['linkedin_url'] !== 'NULL'): ?>
                  <a href="<?= htmlspecialchars($r['linkedin_url']) ?>" target="_blank" class="link-btn">View</a>
                <?php else: ?>—<?php endif; ?>
              </td>
              <td>
                <?php if (!empty($r['resume_url'])): ?>
                  <a href="<?= htmlspecialchars($r['resume_url']) ?>" target="_blank" class="link-btn">Download</a>
                <?php else: ?>—<?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif;

} catch (Exception $e) {
    echo "<div class='no-results'>Database connection error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

</body>
</html>
