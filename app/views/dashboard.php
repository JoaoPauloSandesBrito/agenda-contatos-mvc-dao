<?php include 'partials/header.php'; ?>

<h2>

Bem-vindo,

<?= htmlspecialchars(
$_SESSION['user_name']
) ?>

</h2>

<a href="index.php?action=create">
Novo Contato
</a>

|

<a href="index.php?action=logout">
Sair
</a>

<br><br>

<table border="1">

<tr>

<th>Nome</th>

<th>Telefone</th>

<th>Email</th>

<th>Ações</th>

</tr>

<?php foreach($contacts as $contact): ?>

<tr>

<td>
<?= htmlspecialchars(
$contact['name']
) ?>
</td>

<td>
<?= htmlspecialchars(
$contact['phone']
) ?>
</td>

<td>
<?= htmlspecialchars(
$contact['email']
) ?>
</td>

<td>

<a href="
index.php?action=edit&id=
<?= $contact['id'] ?>
">
Editar
</a>

|

<a href="
index.php?action=delete&id=
<?= $contact['id'] ?>
">
Excluir
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<?php include 'partials/footer.php'; ?>