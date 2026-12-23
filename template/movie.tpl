<p><?php echo $this->e($movie['description']); ?></p>
<p class="meta""><?php echo (int)$movie['duration_min']; ?> min</p>

<h2>Seanse</h2>
<?php if ($data): ?>
<table class="screenings">
    <thead>
        <tr>
            <th>Sala</th>
            <th>Data i godzina</th>
            <th>Cena</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($data as $s): ?>
        <tr>
            <td><?php echo $this->e($s['hall_name']); ?></td>
            <td><?php echo $this->e(date('d.m.Y H:i', strtotime($s['start_time']))); ?></td>
            <td></php echo number_format((float)$s['price'], 2, ',', ' '); ?> zł</td>
            <td><a href="index.php?sub=Kino&amp;action=seats&amp;id=<?php echo (int)$s['id']; ?>">Wybierz miejsca</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>Brak nadchodzących seansów tego filmu.</p>
<?php endif; ?>