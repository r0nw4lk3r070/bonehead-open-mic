<?php
/** @var \Bone\App\Entity\Event[] $events */
?>
<div class="text-right">
<h2 class="bbh-bogle-regular text-light">Upcoming events</h2>
<div class="d-flex bd-highlight mb20">
    <?php foreach ($events as $event) { ?>
        <div class="p-2 flex-shrink-1 bd-highlight justify-content-center align-content-center">
            <div class="calendar text-center">
                <div class="calendar-top">
                    <?= \strtoupper($event->getStartTime()->format('M')) ?>
                </div>
                <span class="day"><?= $event->getStartTime()->format('j') ?></span>
            </div>
        </div>
    <?php } ?>
</div>
</div>
