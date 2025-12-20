<?php use Del\Icon; ?>
<div class="container">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-light"><?= Icon::HOME ?>&nbsp;&nbsp;<?= $this->t('changeemail.h1', 'user') ?></h1>
                </div>
                <div class="col-sm-6">

                </div>
            </div>
        </div>
    </div>

    <?= isset($message) ? $this->alert($message) : '' ?>

    <div class="row justify-content-md-center">
        <div class="login-box col-md-6">
            <div class="card text-center">
                <div class="card-body login-card-body">
                    <div class="login-logo">
                        <?= Icon::custom(Icon::ENVELOPE, 'fa-2x'); ?>
                    </div>
                    <br>&nbsp;
                    <?php if (!$message) { ?>
                        <p class="lead"><?= $this->t('changeemail.success', 'user') ?></p>
                        <a href="/user/home" class="btn btn-success"><?= $this->t('continue', 'user') ?></a>
                    <?php } else {?>
                        <p class="lead">There was a problem.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

