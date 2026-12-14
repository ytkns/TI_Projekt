<div class="movies">
<?php if ($data): ?>
  <?php foreach ($data as $movie): ?>
  <article class="movie-card">
    <h2><?php echo $this->e($movie['title']); ?></h2>
    <p><?php echo $this->e($movie['description']); ?></p>
    <p class="meta"><?php echo (int)$movie['duration_min']; ?> min</p>
  </article>
  <?php endforeach; ?>
<?php else: ?>
  <p>Brak filmów w repertuarze.</p>
<?php endif; ?>
</div>