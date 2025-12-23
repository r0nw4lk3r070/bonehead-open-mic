<?php /** @var \Bone\App\Entity\OpenMic $openMic */?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-3"></div>
        <div class="col-md-6 text-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <p class="lead text-light"><?= $openMic->getDescription() ?></p>
            <a href="<?= $this->l()?>/" class="btn btn-success btn-lg"><?= $this->t('Start new event') ?></a>
        </div>
    </div>
</div>
