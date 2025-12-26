<?php
/** @var \Bone\App\Entity\OpenMic $openMic */
/** @var \Bone\App\Entity\Event $event */
/** @var \DateTimeInterface $now */
?>
<div class="container-fluid text-light">
    <div class="row mt20">
        <div class="col-md-4">
            <h1 class="bbh-bogle-regular shadow-hard"><?= $openMic->getName() ?></h1>
            <div class="bbh-bogle-regular shadow-hard"><?= $now->format('D ') ?></div>
        </div>
    </div>
</div>
