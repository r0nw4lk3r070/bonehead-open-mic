<?php /** @var \Bone\App\Entity\OpenMic $openMic */?>
<?php /** @var \Bone\App\Entity\Event[] $events */?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-6 text-center">
            <h1 class="bbh-bogle-regular text-xxl text-light "><?= $openMic->getName() ?></h1>
            <p class="lead text-light"><?= $openMic->getDescription() ?></p>
            <div class="text-center card transparent p20">
                <?php if ($openMic->isRecurring()) { ?>
                    <p class="lead text-light"><?= $openMic->getRecurrenceDescription() ?>
                        <a href="" class="btn btn-xs btn-warning tt ml10" title="<?= $this->t('Set when this open mic occurs') ?>"><?= $this->t('change') ?></a>
                        <a href="" class="btn btn-xs btn-danger tt" title="<?= $this->t('Stop generating events') ?>"><?= $this->t('stop') ?></a>
                    </p>
                <?php } ?>
                <a href="<?= $this->l()?>/open-mic/<?= $openMic->getUrlSlug() ?>/create-event" class="btn btn-success"><?= $this->t('Start single event') ?></a><br>
                <a href="<?= $this->l()?>//open-mic/<?= $openMic->getUrlSlug() ?>" class="btn btn-info mt5"><?= $this->t('Goto public profile') ?></a>
            </div>
        </div>
        <div class="col-md-6 card br20 p20">
            <table class="table table-condensed table-striped table-hover table-bordered">
                <?php foreach($events as $event) { ?>
                    <tr>
                        <td class="lead"><?= $event->getStartTime()->format('D M jS Y') ?></td>
                        <td class="text-center">
                            <?php if ($event->isPlaceholder()) { ?>
                                <a class="btn btn-sm btn-primary" href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/create-event/<?= $event->getStartTime()->format('Y-m-d') ?>"><?= $this->t('Manage') ?></a>
                            <?php } else { ?>
                                <a class="btn btn-sm btn-primary" href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/event/<?= $event->getId() ?>"><?= $this->t('Manage') ?></a>
                            <?php } ?>
                        </td>
                        <td class="text-center">
                            <?php if ($event->isCancelled() && !$event->isPlaceholder()) { ?>
                                <a class="btn btn-sm btn-danger" href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/event/<?= $event->getId() ?>/cancel"><?= $this->t('Uncancel') ?></a>
                            <?php } elseif (!$event->isCancelled() && !$event->isPlaceholder()) { ?>
                                <a class="btn btn-sm btn-danger" href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/event/<?= $event->getId() ?>"><?= $this->t('Cancel event') ?></a>
                            <?php } elseif ($event->isPlaceholder()) { ?>
                                <a class="btn btn-sm btn-danger" href="/open-mic/<?= $openMic->getUrlSlug() ?>/admin/create-and-cancel-event/<?= $event->getStartTime()->format('Y-m-d') ?>"><?= $this->t('Cancel event') ?></a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
