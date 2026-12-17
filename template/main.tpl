<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $this->e($title); ?></title>
  <?php echo $css; ?>
  <script src="js/app.js" defer></script>
</head>
<body>
  <header class="site-header">Absolute Cinema</header>

  <div class="layout">
    <nav class="sidebar"><?php echo $menu; ?></nav>

    <main id="content">
      <h1><?php echo $this->e($header); ?></h1>
      <?php echo $content; ?>
    </main>
  </div>

  <footer>Techniki internetowe &copy; 2026</footer>
</body>
</html>