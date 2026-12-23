<ul>
  <li><a href="index.php?sub=Kino&amp;action=index">Repertuar</a></li>
  <li><a href="index.php?sub=Kino&amp;action=screenings">Seanse</a></li>
<?php if ($user): ?>
  <li class="user"><?php echo $this->e($user['email']); ?></li>
  <?php if ($user && $user['role'] === 'admin'): ?>
    <li><a href="index.php?sub=Admin&amp;action=screenings">Zarządzaj seansami</a></li>
  <?php endif; ?>
  <li><a href="index.php?sub=Auth&amp;action=logout" data-full>Wyloguj</a></li>
<?php else: ?>
  <li><a href="index.php?sub=Auth&amp;action=login">Zaloguj</a></li>
  <li><a href="index.php?sub=Auth&amp;action=register">Rejestracja</a></li>
<?php endif; ?>
</ul>