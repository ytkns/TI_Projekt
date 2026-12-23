<p>
  <strong><?php echo $this->e($screening['title']); ?></strong><br>
  <?php echo $this->e($screening['hall_name']); ?>,
  <?php echo $this->e(date('d.m.Y H:i', strtotime($screening['start_time']))); ?>,
  <?php echo number_format((float)$screening['price'], 2, ',', ' '); ?> zł za miejsce
</p>

<div class="screen">EKRAN</div>

<div class="seat-map" id="seat-map"
     data-screening="<?php echo (int)$screening['id']; ?>"
     data-price="<?php echo (float)$screening['price']; ?>">
<?php for ($r = 1; $r <= $screening['num_rows']; $r++): ?>
  <div class="seat-row">
    <span class="row-label"><?php echo $r; ?></span>
    <?php for ($n = 1; $n <= $screening['seats_per_row']; $n++): ?>
      <?php $isTaken = isset($taken[$r . '-' . $n]); ?>
      <button type="button"
              class="seat<?php echo $isTaken ? ' taken' : ''; ?>"
              data-row="<?php echo $r; ?>"
              data-number="<?php echo $n; ?>"
              <?php echo $isTaken ? 'disabled' : ''; ?>
              aria-label="Rząd <?php echo $r; ?>, miejsce <?php echo $n; ?>"><?php echo $n; ?></button>
    <?php endfor; ?>
  </div>
<?php endfor; ?>
</div>

<p id="seat-summary">Nie wybrano miejsc.</p>

<?php if ($user): ?>
<button type="button" id="reserve-btn" class="btn" disabled>Zarezerwuj</button>
<?php else: ?>
<p>Aby zarezerwować miejsca, <a href="index.php?sub=Auth&amp;action=login">zaloguj się</a>.</p>
<?php endif; ?>
<p id="reserve-msg" role="status"></p>