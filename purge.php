<?php
require_once __DIR__ . '/link.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $pdo  = getDB();
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: ../index.php?success=Expense deleted successfully.");
exit;
?>
