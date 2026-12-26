<?php
$db = new PDO('sqlite:' . __DIR__ . '/biblioteca.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE IF NOT EXISTS livros (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo TEXT NOT NULL, autor TEXT NOT NULL, ano INTEGER)");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'criar') {
        $st = $db->prepare("INSERT INTO livros (titulo, autor, ano) VALUES (?, ?, ?)");
        $st->execute([$_POST['titulo'], $_POST['autor'], (int) $_POST['ano']]);
    } elseif ($acao === 'excluir') {
        $st = $db->prepare("DELETE FROM livros WHERE id = ?");
        $st->execute([(int) $_POST['id']]);
    }
    header('Location: index.php'); exit;
}
$livros = $db->query("SELECT * FROM livros ORDER BY titulo")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8">
<title>Biblioteca</title></head><body>
<h1>📚 Biblioteca</h1>
<form method="post">
  <input type="hidden" name="acao" value="criar">
  <input name="titulo" placeholder="Título" required>
  <input name="autor" placeholder="Autor" required>
  <input name="ano" type="number" placeholder="Ano">
  <button>Cadastrar</button>
</form>
<ul>
<?php foreach ($livros as $l): ?>
  <li><strong><?= htmlspecialchars($l['titulo']) ?></strong>
      — <?= htmlspecialchars($l['autor']) ?> (<?= (int) $l['ano'] ?>)
    <form method="post" style="display:inline">
      <input type="hidden" name="acao" value="excluir">
      <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
      <button>Excluir</button>
    </form></li>
<?php endforeach; ?>
</ul></body></html>
