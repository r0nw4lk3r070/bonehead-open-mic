<?php
/** @var \Del\Entity\UserInterface $user */
$name = $user->getPerson()->getFirstname() ?: $user->getEmail()
?>
<div class="container">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-light"><?= \Del\Icon::HOME ?>&nbsp;&nbsp;<?= $this->t('home.welcome', 'user') . $name ?></h1>
                </div>
                <div class="col-sm-6">
                </div>
            </div>
        </div>
    </div>
    <?= null !== $message ? $this->alert($message) : null ?>
    <div class="row justify-content-md-center">
        <div class="login-box col">
            <div class="card text-center">
                <div class="card-body login-card-body">
                    <div class="login-logo">
                        <img alt="Logo" src="<?= $logo ?>"/>
                    </div>
                    <p class="lead"><?= $this->t('home.placeholder', 'user') ?></p>
                    <a class="btn btn-success" href="<?= $this->l() ?>/my-open-mics">
                        <?= \Del\Icon::MUSIC ?>
                        <?= $this->t('Your Open Mics') ?>
                    </a>
                    <a class="btn btn-success" href="<?= $this->l() ?>/user/edit-profile">
                        <?= \Del\Icon::USER ?>
                        <?= $this->t('home.editprofile', 'user') ?>
                    </a>
                    <a class="btn btn-primary" href="<?= $this->l() ?>/user/change-email">
                        <?= \Del\Icon::ENVELOPE ?>
                        <?= $this->t('home.changeemail', 'user') ?>
                    </a>
                    <a class="btn btn-warning" href="<?= $this->l() ?>/user/change-password">
                        <?= \Del\Icon::LOCK ?>
                        <?= $this->t('home.changepass', 'user') ?>
                    </a>
                    <a class="btn btn-danger" href="<?= $this->l() ?>/user/logout">
                        <?= \Del\Icon::SIGN_OUT ?>
                        <?= $this->t('home.logout', 'user') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
