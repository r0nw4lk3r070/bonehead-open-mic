<?php /** @var string $urlSlug */?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-3"></div>
        <div class="col-md-6 text-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $this->t('OPEN MIC CREATED') ?></h1>
            <p class="lead text-light"><?= $this->t('Click here to go to your admin panel')?></p>
            <a href="<?= $this->l()?>/open-mic/<?= $urlSlug ?>>/admin" class="btn btn-success btn-lg"><?= $this->t('Admin')?></a>
        </div>
    </div>
</div>
