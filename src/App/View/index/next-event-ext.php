<?php
/** @var bool $isUser */
/** @var bool $isAdmin */
/** @var bool $isLive */
/** @var bool $isSameDay */
/** @var \Bone\App\Entity\OpenMic $openMic */
/** @var ?\Bone\App\Entity\Event $event */
/** @var ?DateTimeInterface $start */
/** @var ?DateTimeInterface $end */

if ($event) {
?>
<div>
    <h3 class="bbh-bogle-regular text-light "><?= $this->t('Next Event') ?></h3>
    <div class="d-flex bd-highlight">

        <div class="p-2 flex-shrink-1 bd-highlight justify-content-center align-content-center">
            <div class="calendar">
                <div class="calendar-top">
                    <?= \strtoupper($event->getStartTime()->format('M')) ?>
                </div>
                <span class="day"><?= $event->getStartTime()->format('j') ?></span>
            </div>
        </div>

        <div class="p-2 w-100 bd-highlight text-light text-center">
            <?php

            if ($isLive) { ?>
                <span class="flex-column bbh-bogle-regular text-xl"><?= $this->t('Live Now')?></span>
                <br>
                <span class="time bbh-bogle-regular text-xl"><?= $this->t('Until') . ' '
                    . $end->format('g:i A T') ?></span>
            <?php } elseif ($isSameDay) { ?>
                <span class="flex-column bbh-bogle-regular text-xl">
                    <?= $start->format('H') > 17 ? $this->t('Tonight') : $this->t('Today')?>
                </span>
                <span class="flex-column text-lg">@</span>
                <span class="flex-column time bbh-bogle-regular text-xl">
                    <?= $start->format('g:i A T') ?>
                </span>

            <?php } else { ?>
                <span class="time bbh-bogle-regular text-xl"><?= $start->format('g:i A T') ?></span>
                <p class="mb0 lead">
                    <?= $start->format('l jS \\of F') ?>
                </p>
            <?php } ?>
        </div>
    </div>

    <?php if ($event->isPlaceholder() === false && $event->canCheckIn()) { ?>
        <?php if ($isUser) { ?>
            <a href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/start-check-in" class="btn btn-success btn-lg">
                <?= \Del\Icon::LIST_UL ?>
                <?= $this->t('Get on the players list'); ?>
            </a>

        <?php } else { ?>
            <a href="/user/login" class="btn btn-success btn-lg">
                <?= \Del\Icon::LIST_UL ?>
                <?= $this->t('Log in to get on the playlist'); ?>
            </a>
        <?php } ?>

        <a href="/open-mic/<?= $openMic->getUrlSlug() ?>/event/<?= $event->getId() ?>" class="btn btn-primary btn-lg">
            <?= \Del\Icon::MUSIC ?>
            <?= $this->t('Tonight\'s lineup'); ?>
        </a>

    <?php } else if ($isSameDay) { ?>
        <p class="lead text-light">
            <?= $this->t('No line up or artist check in is available yet.') ?>
        </p>
    <?php }

    if ($isAdmin && $event->isPlaceholder() && $isSameDay) { ?>
            <a href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/start-check-in" class="btn btn-info">
                <?= \Del\Icon::LOCK ?>
                <?= $this->t('Start artist check in') ?>
            </a>
    <?php } ?>
</div>
<?php }
