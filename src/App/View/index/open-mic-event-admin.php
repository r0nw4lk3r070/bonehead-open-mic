<?php
/** @var \Bone\App\Entity\OpenMic $openMic */
/** @var \Bone\App\Entity\Event $event */
/** @var Player[] $players */
?>
<div class="container text-light">

    <div class="row">
        <div class="col-md-4">
            <h1 class="bbh-bogle-regular shadow-hard mt10"><?= $openMic->getName() ?></h1>
            <h1 class="bbh-bogle-regular shadow-hard mt10"><?= $event->getStartTime()->format('D jS M Y') ?></h1>
        </div>
        <div class="col-md-8">
            <h2 class="mt10">
                <?= $this->t('Tonight\'s lineup') ?>
            </h2>
            <p><?= count($players) ?> <?= $this->t('players.') ?></p>
        </div>
    </div>
</div>
