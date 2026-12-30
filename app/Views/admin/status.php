<?php if ($account['is_admin']): ?>
    <span class="badge badge-sm badge-accent">Administração</span>
<?php endif; ?>
<?php if ($status === 'disabled'): ?>
    <span class="badge badge-sm badge-warning">Desativada</span>
<?php elseif ($status === 'deleted'): ?>
    <span class="badge badge-sm badge-error">Eliminada</span>
<?php endif; ?>
