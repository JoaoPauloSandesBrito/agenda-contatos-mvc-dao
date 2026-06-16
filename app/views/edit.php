<?php include 'partials/header.php'; ?>

<h2>Editar Contato</h2>

<form
method="POST"
action="index.php?action=update">

<input
type="hidden"
name="id"
value="<?= $contact['id'] ?>">

<label>Nome</label>

<input
type="text"
name="name"
value="<?= htmlspecialchars(
$contact['name']
) ?>"
required>

<br><br>

<label>Telefone</label>

<input
type="text"
name="phone"
value="<?= htmlspecialchars(
$contact['phone']
) ?>"
required>

<br><br>

<label>Email</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars(
$contact['email']
) ?>">

<br><br>

<button type="submit">
Atualizar
</button>

</form>

<?php include 'partials/footer.php'; ?>