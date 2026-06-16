<?php include 'partials/header.php'; ?>

<h2>Novo Contato</h2>

<form
method="POST"
action="index.php?action=store">

<label>Nome</label>

<input
type="text"
name="name"
required>

<br><br>

<label>Telefone</label>

<input
type="text"
name="phone"
required>

<br><br>

<label>Email</label>

<input
type="email"
name="email">

<br><br>

<button type="submit">
Salvar
</button>

</form>

<?php include 'partials/footer.php'; ?>