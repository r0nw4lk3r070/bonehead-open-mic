<?php
/** @var ?string $message */
/** @var ?string $form */
?>
<div class="container">
    <h1 class="text-light mt5"><?= $this->t('Add your Open Mic') ?></h1>
    <?= null !== $message ? $this->alert($message) : '' ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card p10">
                <p class="lead text-center mt10"><?= $this->t('Add details of your event and venue') ?></p>
                <?= $form ?>
            </div>
        </div>
    </div>
</div>

