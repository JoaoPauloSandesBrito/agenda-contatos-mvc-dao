<?php include 'partials/header.php'; ?>

<h2>Login</h2>

<?php if(isset($error)): ?>

<p>

<?= htmlspecialchars($error) ?>

</p>

<?php endif; ?>

<form
method="POST"
action="index.php?action=authenticate">

<label for="email">
E-mail
</label>

<input
id="email"
type="email"
name="email"
required>

<br><br>

<label for="password">
Senha
</label>

<input
id="password"
type="password"
name="password"
required>

<br><br>

<button type="submit">
Entrar
</button>

</form>

<?php include 'partials/footer.php'; ?>