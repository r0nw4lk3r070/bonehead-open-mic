<?php
/** @var \Bone\App\Entity\FavouriteOpenMic[] $favourites */
/** @var \Doctrine\Common\Collections\Collection<\Bone\App\Entity\OpenMic> $organised */
?>
<div class="container">
    <h1 class="text-light mt5"><?= $this->t('My Open Mics') ?></h1>
    <hr class="border-white">
    <div class="row">
        <div class="col-md-8 p5">
            <div class="card p10">
                <?php if (\count($favourites) === 0) { ?>
                    <p class="lead text-center mt10"><?= $this->t('You have not have any favourite open mics.') ?></p>
                <?php } else { ?>
                    <?php foreach ($favourites as $favourite) { ?>
                        <p class="lead pl5">
                            <?= $favourite->getOpenMic()->getName()?>
                            <a href="<?= $this->l()?>/open-mic/<?= $favourite->getOpenMic()->getUrlSlug()?>" class="btn btn-primary pull-right"><?= $this->t('View profile')?></a>
                        </p>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
        <div class="col-md-4 p5">
            <?php if (\count($organised) === 0) { ?>
                <div class="card p10 text-center">
                    <p class="lead"><?= $this->t('You do not organise an open mic.') ?></p>
                    <br>
                    <a href="<?= $this->l()?>/open-mic/create" class="btn btn-success"><?= $this->t('Start an Open Mic') ?></a>
                </div>
            <?php } else { ?>
                <div class="card p10">
                    <h3 class="mb20"><?= $this->t('Your open Mics')?></h3>
                    <?php foreach ($organised as $openMic) { ?>
                        <p class="lead pl5">
                            <?= $openMic->getName()?>
                            <a href="<?= $this->l()?>/open-mic/<?= $openMic->getUrlSlug()?>/admin" class="btn btn-primary pull-right"><?= $this->t('Admin')?></a>
                        </p>
                    <?php } ?>
                    <a href="<?= $this->l()?>/open-mic/create"><?= $this->t('Create another open mic')?></a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

