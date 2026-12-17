<?php if ($errors): ?>
<ul class="errors">
  <?php foreach ($errors as $err): ?>
  <li><?php echo $this->e($err); ?></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post" action="index.php?sub=Auth&amp;action=register" class="auth-form">
  <label for="email">E-mail</label>
  <input type="email" id="email" name="email" value="<?php echo $this->e($email); ?>" required>

  <label for="password">Hasło (min. 8 znaków)</label>
  <input type="password" id="password" name="password" minlength="8" required>

  <label for="password2">Powtórz hasło</label>
  <input type="password" id="password2" name="password2" minlength="8" required>

  <button type="submit">Zarejestruj się</button>
</form>