<?php
/** @var int $venueCount */
/** @var int $countryCount */
/** @var array $liveNow */
?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-2"></div>
        <div class="col-md-8 text-center justify-content-center">
            <form action="" class="ui-widget">
                <h1 class="bbh-bogle-regular text-xxl text-light "><?= $this->t('Find an Open Mic') ?></h1>
                <input type="text" class="form-control form-control-lg" id="search" name="search" placeholder="<?= $this->t('Type a venue or location')?>" />
            </form>
            <div class="mt-5 text-center">
                <a href="<?= $this->l() ?>/user/login"
                   class="btn btn-success"><?= \Del\Icon::FORWARD; ?> <?= $this->t('login.h1', 'user') ?></a>
                <a href="<?= $this->l() ?>/user/register"
                   class="btn btn-primary"><?= \Del\Icon::EDIT; ?> <?= $this->t('user.register', 'user') ?></a>
            </div>
            <h2 class="bbh-bogle-regular text-xl text-light mt20 mb0"><?= $venueCount ?> Venue<?= $venueCount > 1 ? 's' : '' ?></h2>
            <p class="lead text-light">in</p>
            <h2 class="bbh-bogle-regular text-xl text-light mt0"><?= $countryCount ?> Countr<?= $countryCount > 1 ? 'ies' : 'y' ?></h2>
        </div>
        <div class="col-md-2"></div>
    </div>
    <div class="row mt-5">
        <div class="col-md-2"></div>
        <div class="col-md-8 text-center justify-content-center">
            <?php if (count($liveNow)) { ?>
            <h2 class="bbh-bogle-regular text-xl text-light mt0"><?= $this->t('Live right now') ?></h2>
            <?php } ?>
        </div>
        <div class="col-md-2"></div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function(){

        $( "#search" ).autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: '/search',
                    type: 'GET',
                    dataType: 'json',
                    data: request,
                    success: function (data) {
                        response($.map(data, function (value, key) {
                            return {
                                label: value,
                                value: key
                            };
                        }));
                    }
                });
            },
            minLength: 2,
            select: function( event, ui ) {
                window.location.href = '/open-mic/' + ui.item.value
            }
        });
    });
</script>
