<?php if ($data): ?>
<table class="screenings">
  <thead>
    <tr>
      <th>Film</th>
      <th>Sala</th>
      <th>Data i godzina</th>
      <th>Cena</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($data as $s): ?>
    <tr>
      <td><?php echo $this->e($s['title']); ?></td>
      <td><?php echo $this->e($s['hall_name']); ?></td>
      <td><?php echo $this->e(date('d.m.Y H:i', strtotime($s['start_time']))); ?></td>
      <td><?php echo number_format((float)$s['price'], 2, ',', ' '); ?> zł</td>
      <td><a href="index.php?sub=Kino&amp;action=seats&amp;id=<?php echo (int)$s['id']; ?>">Wybierz miejsca</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
  <p>Brak nadchodzących seansów.</p>
<?php endif; ?>