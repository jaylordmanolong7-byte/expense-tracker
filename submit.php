<?php
require_once __DIR__ . '/link.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $amount   = floatval($_POST['amount'] ?? 0);
    $date     = trim($_POST['date'] ?? '');
    $notes    = trim($_POST['notes'] ?? '');

    if ($title === '' || $category === '' || $amount <= 0 || $date === '') {
        header("Location: ../index.php?error=Please fill in all required fields.");
        exit;
    }

    $pdo  = getDB();
    $stmt = $pdo->prepare(
        "INSERT INTO expenses (title, category, amount, date, notes)
         VALUES (:title, :category, :amount, :date, :notes)"
    );
    $stmt->execute([
        ':title'    => $title,
        ':category' => $category,
        ':amount'   => $amount,
        ':date'     => $date,
        ':notes'    => $notes,
    ]);

    header("Location: ../index.php?success=Expense added successfully.");
    exit;
}

header("Location: ../index.php");
exit;
?>
