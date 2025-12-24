<?php
/** @var \Bone\App\Entity\OpenMic $openMic */
/** @var ?\Bone\App\Entity\Event $nextEvent */
/** @var array<\Bone\App\Entity\Event> $events */
$venue = $openMic->getVenue();
$add = $venue->getAddress();
?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-6 text-center mb20 align-content-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <p class="lead text-light"><?= $openMic->getDescription() ?></p>
            <?php if ($nextEvent) { ?>
                <div>
                    <h3 class="bbh-bogle-regular text-light ">Next Event</h3>
                    <div class="d-flex bd-highlight">
                        <div class="p-2 flex-shrink-1 bd-highlight justify-content-center align-content-center">
                            <div class="calendar">
                                <div class="calendar-top">
                                    <?= \strtoupper($nextEvent->getStartTime()->format('M')) ?>
                                </div>
                                <span class="day"><?= $nextEvent->getStartTime()->format('j') ?></span>
                            </div>
                        </div>
                        <div class="p-2 w-100 bd-highlight text-light text-center">
                            <?php
                            $now = new \DateTime();
                            $start = $nextEvent->getStartTime();
                            $end = (clone $start)->modify('+' . $openMic->getDuration() .' hours');
                            $isSameday = $start->format('Y-m-d') === $now->format('Y-m-d');
                            $isLive = $start < $now && $now < $end;

                            if ($isLive) { ?>
                                <span class="flex-column bbh-bogle-regular text-xl"><?= $this->t('Live Now')?></span>
                                <br>
                                <span class="time bbh-bogle-regular text-xl"><?= $this->t('Until') . ' '
                                    . $end->setTimezone($openMic->getVenue()->getAddress()->getCountry()->getTimezone())->format('g:i A') ?></span>
                            <?php } elseif ($isSameday) { ?>

                                <span class="flex-column bbh-bogle-regular text-xl"><?= $start->setTimezone($openMic->getVenue()->getAddress()->getCountry()->getTimezone())->format('H') > 17 ? $this->t('Tonight') : $this->t('Today')?></span>
                                <span class="flex-column text-lg">@</span>
                                <span class="flex-column time bbh-bogle-regular text-xl"><?= $start->format('g:i A') ?></span>

                            <?php } else { ?>
                            <span class="time bbh-bogle-regular text-xl"><?= $start->format('g:i A') ?></span>
                            <p class="mb0 lead">
                                <?= $start->format('l jS \\of F') ?>
                            </p>
                            <?php } ?>
                        </div>
                    </div>
                    <button class="btn-success btn-lg">
                        <?= $this->t('Details'); ?>
                    </button>
                </div>
            <?php } ?>
        </div>
        <div class="col-md-6 mb20">
            <div class="p5 card shadow">
                <?= $this->googleMap($add->getLatitude(), $add->getLongitude()) ?>
                <div class="d-flex bd-highlight">
                    <div class="p-2 flex-shrink-1 bd-highlight justify-content-center align-content-center">
                        <?= \Del\Icon::custom(\Del\Icon::MAP_MARKER, 'fa-2x') ?>
                    </div>
                    <div class="p-2 w-100 bd-highlight">
                        <p class="mt10 mb0 lead"><?= $venue->getName() ?></p>
                        <p class="mb0"><?= $add->getAdd1() . ', ' . ($add->getAdd2() ?? '') . ($add->getAdd3() ?? '') . '<br />' , $add->getCity() . ', ' . $add->getPostcode()?></p>
                    </div>
                    <div class="p-2 flex-shrink-1 bd-highlight justify-content-center align-content-center">
                        <?= \Del\Helper\Flag::render($add->getCountry(), 'small') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--    <div class="card shadow">-->
<!--        <h2>Upcoming events</h2>-->
<!--    </div>-->
</div>
