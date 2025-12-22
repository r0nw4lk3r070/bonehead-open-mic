<?php
/** @var int $venueCount */
/** @var int $countryCount */
?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-3"></div>
        <div class="col-md-6 text-center">
<!--            <img src="/img/logo_std.png" alt="Open Mic" class="glow"/>-->
            <form action="">
                <h1 class="bbh-bogle-regular text-xxl text-light "><?= $this->t('Find an Open Mic') ?></h1>
                <input type="text" class="form-control form-control-lg" name="search" placeholder="Type a venue or location" />
            </form>
            <div class="mt-5 text-center">
                <a href="<?= $this->l() ?>/user/login"
                   class="btn btn-success"><?= \Del\Icon::FORWARD; ?> <?= $this->t('login.h1', 'user') ?></a>
                <a href="<?= $this->l() ?>/user/register"
                   class="btn btn-primary"><?= \Del\Icon::EDIT; ?> <?= $this->t('user.register', 'user') ?></a>
            </div>
            <h2 class="bbh-bogle-regular text-xl text-light mt20 mb0"><?= $venueCount ?> Venue<?= $venueCount > 1 ? 's' : '' ?></h2>
            <p class="lead text-light">in</p>
            <h2 class="bbh-bogle-regular text-xl text-light mt0"><?= $countryCount ?> Countr<?= $countryCount > 1 ? 'ies' : 'y' ?></h2>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
