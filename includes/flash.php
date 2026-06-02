<?php foreach (flashes() as $index => $flash): ?>
    <?php
    $type = $flash['type'] === 'success' ? 'success' : 'danger';
    $title = $type === 'success' ? 'Success' : 'Action Needed';
    $icon = $type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
    $modalId = 'flash-modal-' . $index;
    ?>
    <div class="modal fade app-modal app-modal--<?= e($type) ?>" id="<?= e($modalId) ?>" tabindex="-1" aria-labelledby="<?= e($modalId) ?>-title" aria-hidden="true" data-auto-show-modal>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title-wrap">
                        <span class="modal-status-icon"><i class="bi <?= e($icon) ?>"></i></span>
                        <h1 class="modal-title fs-5" id="<?= e($modalId) ?>-title"><?= e($title) ?></h1>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?= e($flash['message']) ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
