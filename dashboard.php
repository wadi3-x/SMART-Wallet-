<?php
session_start();
if (!isset($_SESSION['users_id'])) {
    header('Location: nx.php');
    exit;
}
require __DIR__ . '/setting.php';

$req = $pdo->prepare(
    'SELECT t.date, t.description, t.amount, c.name, c.type
     FROM transactions t
     JOIN categories c ON t.category_id = c.id
     WHERE t.user_id = :user
     ORDER BY t.date DESC'
);
$req->execute([':user' => $_SESSION['users_id']]);
$transactions = $req->fetchAll();
?>
<meta charset="UTF-8">
<h1>Bonjour, <?= htmlspecialchars($_SESSION['users_nom']) ?></h1>

<table border="1">
<?php
$reqUser = $pdo->prepare('SELECT email FROM users WHERE id = :id');
$reqUser->execute([':id' => $_SESSION['users_id']]);
$compte = $reqUser->fetch();
?>
<p>Email : <?= htmlspecialchars($compte['email']) ?></p>
    <tr><th>Date</th><th>Description</th><th>Catégorie</th><th>Type</th><th>Montant</th></tr>
    <?php foreach ($transactions as $t): ?>
    <tr>
        <td><?= htmlspecialchars($t['date']) ?></td>
        <td><?= htmlspecialchars($t['description'] ?? '') ?></td>
        <td><?= htmlspecialchars($t['name']) ?></td>
        <td><?= $t['type'] === 'income' ? 'Revenu' : 'Dépense' ?></td>
        <td><?= number_format($t['amount'], 2, ',', ' ') ?> DH</td>
    </tr>
    <?php endforeach; ?>
</table>

<?php if (!$transactions): ?><p>Aucune transaction.</p><?php endif; ?>