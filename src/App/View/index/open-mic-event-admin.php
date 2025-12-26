<?php
/** @var \Bone\App\Entity\OpenMic $openMic */
/** @var \Bone\App\Entity\Event $event */
/** @var Player[] $players */
?>
<div class="container text-light">

    <div class="row">
        <div class="col-md-4">
            <h1 class="bbh-bogle-regular shadow-hard mt10"><?= $openMic->getName() ?></h1>
        </div>
        <div class="col-md-8">
            <h2 class="bbh-bogle-regular mt10">
                <?= $this->t('Lineup') . ' ' . $event->getStartTime()->format('D jS M Y') ?>
            </h2>
            <div class="card transparent rounded p20">
                <?php if (\count($players) > 0) { ?>
                    <p class="lead"><?= count($players) ?> <?= $this->t('players.') ?></p>
                <?php } else { ?>
                    <?= $this->alert([$this->t('No players have been scheduled.'), 'danger'], false) ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
