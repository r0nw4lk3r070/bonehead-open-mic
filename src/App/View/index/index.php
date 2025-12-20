<div class="container">
    <div class="row mt-5">
        <div class="col-md-4"></div>
        <div class="col-md-4 text-center">
            <img src="/img/logo_std.png" alt="Open Mic" class="glow"/>
            <div class="mt-5 text-center">
                <a href="<?= $this->l() ?>/user/login"
                   class="btn btn-success"><?= \Del\Icon::FORWARD; ?> <?= $this->t('login.h1', 'user') ?></a>
                <a href="<?= $this->l() ?>/user/register"
                   class="btn btn-primary"><?= \Del\Icon::EDIT; ?> <?= $this->t('user.register', 'user') ?></a>
            </div>
        </div>
        <div class="col-md-4"></div>
    </div>
</div>
