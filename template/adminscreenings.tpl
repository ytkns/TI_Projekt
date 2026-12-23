<?php if ($ok): ?>
<p class="success">Seans został dodany.</p>
<?php endif; ?>

<?php if ($errors): ?>
<ul class="errors">
  <?php foreach ($errors as $err): ?>
  <li><?php echo $this->e($err); ?></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>

<h2>Dodaj seans</h2>
<form method="post" action="index.php?sub=Admin&amp;action=screenings" class="auth-form">
  <label for="movie_id">Film</label>
  <select id="movie_id" name="movie_id" required>
    <option value="">-- wybierz --</option>
    <?php foreach ($movies as $m): ?>
    <option value="<?php echo (int)$m['id']; ?>"<?php echo ((string)$m['id'] === $form['movie_id']) ? ' selected' : ''; ?>><?php echo $this->e($m['title']); ?></option>
    <?php endforeach; ?>
  </select>

  <label for="hall_id">Sala</label>
  <select id="hall_id" name="hall_id" required>
    <option value="">-- wybierz --</option>
    <?php foreach ($halls as $h): ?>
    <option value="<?php echo (int)$h['id']; ?>"<?php echo ((string)$h['id'] === $form['hall_id']) ? ' selected' : ''; ?>><?php echo $this->e($h['name']); ?></option>
    <?php endforeach; ?>
  </select>

  <label for="start_time">Data i godzina</label>
  <input type="datetime-local" id="start_time" name="start_time" value="<?php echo $this->e($form['start_time']); ?>" required>

  <label for="price">Cena (zł)</label>
  <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo $this->e($form['price']); ?>" required>

  <button type="submit">Dodaj seans</button>
</form>

<h2>Wszystkie seanse</h2>
<?php if ($screenings): ?>
<table class="screenings">
  <thead>
    <tr>
      <th>Film</th>
      <th>Sala</th>
      <th>Data i godzina</th>
      <th>Cena</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($screenings as $s): ?>
    <tr>
      <td><?php echo $this->e($s['title']); ?></td>
      <td><?php echo $this->e($s['hall_name']); ?></td>
      <td><?php echo $this->e(date('d.m.Y H:i', strtotime($s['start_time']))); ?></td>
      <td><?php echo number_format((float)$s['price'], 2, ',', ' '); ?> zł</td>
      <td>
        <form method="post" action="index.php?sub=Admin&amp;action=deleteScreening" data-confirm="Usunąć ten seans razem z rezerwacjami?">
          <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
          <button type="submit">Usuń</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
  <p>Brak seansów.</p>
<?php endif; ?>