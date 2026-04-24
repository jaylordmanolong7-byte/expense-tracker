<?php
require_once __DIR__ . '/link.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = intval($_POST['id'] ?? 0);
    $title    = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $amount   = floatval($_POST['amount'] ?? 0);
    $date     = trim($_POST['date'] ?? '');
    $notes    = trim($_POST['notes'] ?? '');

    if ($title === '' || $category === '' || $amount <= 0 || $date === '') {
        header("Location: change.php?id=$id&error=Please fill in all required fields.");
        exit;
    }

    $pdo  = getDB();
    $stmt = $pdo->prepare(
        "UPDATE expenses
         SET title=:title, category=:category, amount=:amount, date=:date, notes=:notes
         WHERE id=:id"
    );
    $stmt->execute([
        ':title'    => $title,
        ':category' => $category,
        ':amount'   => $amount,
        ':date'     => $date,
        ':notes'    => $notes,
        ':id'       => $id,
    ]);

    header("Location: ../index.php?success=Expense updated successfully.");
    exit;
}

header("Location: ../index.php");
exit;
?>
