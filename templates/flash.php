<?php if (!empty($flash['message'])): ?>
  <div class="alert alert-<?= e($flash['type'] ?? 'error') ?>" data-auto-dismiss="4500">
    <?= e($flash['message']) ?>
  </div>
<?php endif; ?>
