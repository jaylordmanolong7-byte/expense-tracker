<?php
require_once __DIR__ . '/link.php';
$pdo = getDB();

$by_cat = $pdo->query(
    "SELECT category, SUM(amount) AS total, COUNT(*) AS cnt
     FROM expenses
     GROUP BY category
     ORDER BY total DESC"
)->fetchAll();

$by_month = $pdo->query(
    "SELECT TO_CHAR(date, 'Month YYYY') AS month,
            SUM(amount) AS total,
            COUNT(*) AS cnt
     FROM expenses
     GROUP BY TO_CHAR(date, 'Month YYYY'),
              EXTRACT(YEAR FROM date),
              EXTRACT(MONTH FROM date)
     ORDER BY EXTRACT(YEAR FROM date) DESC,
              EXTRACT(MONTH FROM date) DESC
     LIMIT 12"
)->fetchAll();

$grand = $pdo->query(
    "SELECT COALESCE(SUM(amount), 0) AS t FROM expenses"
)->fetch()['t'];

$catIcons = [
    'Food'           => '🍔',
    'Transportation' => '🚗',
    'Utilities'      => '💡',
    'Health'         => '💊',
    'Education'      => '📚',
    'Entertainment'  => '🎬',
    'Shopping'       => '🛍️',
    'Other'          => '📌',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Insights – TrackWise</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
  <div class="brand"><span class="brand-dot"></span>Track<span>Wise</span></div>
  <div class="nav-links">
    <a href="../index.php">Dashboard</a>
    <a href="insights.php" class="active">Insights</a>
  </div>
</nav>

<div class="inner-wrap">
  <div class="page-header">
    <h1>Spending <span>Insights</span></h1>
    <a href="../index.php" class="btn btn-outline btn-sm">← Dashboard</a>
  </div>

  <!-- BY CATEGORY -->
  <div class="card" style="margin-bottom:1.3rem;">
    <div class="card-head">
      <h2>By Category</h2>
      <div class="card-head-dot"></div>
    </div>
    <div style="padding:0;">
      <?php if (count($by_cat) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Category</th>
            <th>Records</th>
            <th>Total</th>
            <th>Share</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($by_cat as $r):
            $pct  = $grand > 0 ? round(($r['total'] / $grand) * 100, 1) : 0;
            $icon = $catIcons[$r['category']] ?? '📌';
          ?>
          <tr>
            <td><span class="badge"><?= $icon ?> <?= htmlspecialchars($r['category']) ?></span></td>
            <td><?= $r['cnt'] ?></td>
            <td style="font-family:'DM Mono',monospace;font-weight:600;">₱<?= number_format($r['total'], 2) ?></td>
            <td>
              <div class="bar-wrap">
                <div class="bar-track">
                  <div class="bar-fill" style="width:<?= $pct ?>%"></div>
                </div>
                <span class="bar-pct"><?= $pct ?>%</span>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty"><div class="empty-icon">📊</div>No data yet.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- BY MONTH -->
  <div class="card">
    <div class="card-head">
      <h2>By Month</h2>
      <div class="card-head-dot"></div>
    </div>
    <div style="padding:0;">
      <?php if (count($by_month) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Month</th>
            <th>Records</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($by_month as $r): ?>
          <tr>
            <td><?= htmlspecialchars(trim($r['month'])) ?></td>
            <td><?= $r['cnt'] ?></td>
            <td style="font-family:'DM Mono',monospace;font-weight:600;">₱<?= number_format($r['total'], 2) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty"><div class="empty-icon">📅</div>No data yet.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
