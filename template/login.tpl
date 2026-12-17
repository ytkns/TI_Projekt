<?php if ($errors): ?>
<ul class="errors">
    <?php foreach ($errors as $err): ?>
    <li><?php echo $this->e($err); ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post" action"index.php?sub=Auth&amp;action=login" class="auth-form">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" value="<?php echo $this->e($email); ?>" required>

    <label for="password">Hasło</label>
    <input type="password" id="password" name="password" required> 

    <button type="submit">Zaloguj się</button>
</form>