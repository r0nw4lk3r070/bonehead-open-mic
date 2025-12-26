<?php
/** @var \Bone\App\Entity\OpenMic $openMic */
/** @var ?\Bone\App\Entity\Event $nextEvent */
/** @var array<\Bone\App\Entity\Event> $events */
/** @var ?\Del\Entity\UserInterface $user */
/** @var ?\Del\Entity\UserInterface $admin */
/** @var bool $hasLiveEvents */
/** @var bool $isFavourite */
$venue = $openMic->getVenue();
$add = $venue->getAddress();
?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-6 text-center mb20 align-content-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <?php if ($user && $isFavourite) { ?>
                <a href="/open-mic/<?= $openMic->getUrlSlug() ?>/toggle-favourite" class="text-gold tt" title="Click to remove favourite"><?= \Del\Icon::custom(\Del\Icon::STAR, 'fa-2x') ?></a>
            <?php } else if ($user && !$isFavourite) { ?>
                <a href="/open-mic/<?= $openMic->getUrlSlug() ?>/toggle-favourite" class="text-gold tt" title="Add to favourites"><?= \Del\Icon::custom(\Del\Icon::STAR_O, 'fa-2x') ?></a>
            <?php } ?>
            <p class="lead text-light"><?= $openMic->getDescription() ?></p>
            <?= $this->nextEvent($openMic, $events, $user, $admin);?>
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
    <hr class="border-white">
    <div class="d-flex flex-row-reverse bd-highlight">
        <?= $this->upcomingEvents($openMic, $user, $admin); ?>
    </div>


</div>
