<?php /** @var \Bone\App\Entity\OpenMic $openMic */?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-6 text-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <p class="lead text-light">XXX</p>
            <a href="<?= $this->l()?>/" class="btn btn-success btn-lg">XXX</a>
        </div>
        <div class="col-md-6 text-center">
            <?= $this->googleMap($openMic->getVenue()->getAddress()->getLatitude(), $openMic->getVenue()->getAddress()->getLongitude()) ?>
        </div>
    </div>
</div>
