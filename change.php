<?php
require_once __DIR__ . '/link.php';

$id  = intval($_GET['id'] ?? 0);
$pdo = getDB();

$stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    header("Location: ../index.php?error=Record not found.");
    exit;
}

$err      = $_GET['error'] ?? '';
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
  <title>Edit Entry – TrackWise</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav>
  <div class="brand"><span class="brand-dot"></span>Track<span>Wise</span></div>
  <div class="nav-links">
    <a href="../index.php">Dashboard</a>
    <a href="insights.php">Insights</a>
  </div>
</nav>

<div class="inner-wrap">
  <div class="page-header">
    <h1>Edit <span>Entry</span></h1>
    <a href="../index.php" class="btn btn-outline btn-sm">← Back</a>
  </div>

  <?php if ($err): ?>
    <div class="alert alert-error"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-head">
      <h2>Modify Expense</h2>
      <div class="card-head-dot"></div>
    </div>
    <div class="card-body">
      <form action="revamp.php" method="POST" id="editForm" novalidate>
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <div class="grid-2">
          <div class="field">
            <label>Title *</label>
            <input type="text" name="title" id="edit-title"
                   value="<?= htmlspecialchars($row['title']) ?>" required>
            <div class="field-hint" id="hint-edit-title">Title is required.</div>
          </div>
          <div class="field">
            <label>Category *</label>
            <select name="category" id="edit-category" required>
              <?php foreach ($catIcons as $cat => $icon): ?>
                <option value="<?= $cat ?>" <?= $row['category'] === $cat ? 'selected' : '' ?>>
                  <?= $icon ?> <?= $cat ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="field-hint" id="hint-edit-category">Please select a category.</div>
          </div>
          <div class="field">
            <label>Amount (₱) *</label>
            <input type="number" name="amount" id="edit-amount"
                   step="0.01" min="0.01"
                   value="<?= $row['amount'] ?>" required>
            <div class="field-hint" id="hint-edit-amount">Enter a valid amount greater than 0.</div>
          </div>
          <div class="field">
            <label>Date *</label>
            <input type="date" name="date" id="edit-date"
                   value="<?= $row['date'] ?>" required>
            <div class="field-hint" id="hint-edit-date">Date is required.</div>
          </div>
        </div>
        <div class="field">
          <label>Notes</label>
          <textarea name="notes"><?= htmlspecialchars($row['notes'] ?? '') ?></textarea>
        </div>
        <div style="display:flex;gap:.7rem;margin-top:.6rem;">
          <button type="submit" class="btn btn-primary" style="width:auto;margin-top:0;">Save Changes</button>
          <a href="../index.php" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.getElementById('editForm').addEventListener('submit', function(e) {
    let valid = true;
    const fields = [
      { id: 'edit-title',    hint: 'hint-edit-title',    check: v => v.trim() !== '' },
      { id: 'edit-category', hint: 'hint-edit-category', check: v => v !== '' },
      { id: 'edit-amount',   hint: 'hint-edit-amount',   check: v => parseFloat(v) > 0 },
      { id: 'edit-date',     hint: 'hint-edit-date',     check: v => v !== '' },
    ];
    fields.forEach(f => {
      const el   = document.getElementById(f.id);
      const hint = document.getElementById(f.hint);
      if (!f.check(el.value)) {
        el.classList.add('invalid');
        hint.classList.add('show');
        valid = false;
      } else {
        el.classList.remove('invalid');
        hint.classList.remove('show');
      }
    });
    if (!valid) e.preventDefault();
  });
</script>
</body>
</html>
