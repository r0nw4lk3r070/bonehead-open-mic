<?php /** @var \Bone\App\Entity\OpenMic $openMic */?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-6 text-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <p class="lead text-light"><?= $openMic->getDescription() ?></p>
            <div class="text-center card transparent p20">
                <?php if ($openMic->isRecurring()) { ?>
                    <p class="lead text-light"><?= $openMic->getRecurrenceDescription() ?>
                        <a href="" class="btn btn-xs btn-warning tt ml10" title="<?= $this->t('Set when this open mic occurs') ?>"><?= $this->t('change') ?></a>
                        <a href="" class="btn btn-xs btn-danger tt" title="<?= $this->t('Stop generating events') ?>"><?= $this->t('stop') ?></a>
                    </p>
                <?php } ?>
                <a href="<?= $this->l()?>/" class="btn btn-success"><?= $this->t('Start single event') ?></a>
            </div>
        </div>
        <div class="col-md-6">

        </div>
    </div>
</div>
