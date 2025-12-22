<?php /** @var \Bone\App\Entity\OpenMic $openMic */
$venue = $openMic->getVenue();
$add = $venue->getAddress();
?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-6 text-center mb20">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <p class="lead text-light"><?= $venue->getName() ?></p>
            <a href="<?= $this->l()?>/" class="btn btn-success btn-lg"><?= $venue->getName() ?></a>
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
</div>
