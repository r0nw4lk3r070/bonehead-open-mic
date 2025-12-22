<?php
use Del\Cdn;
use Del\Icon;
use Del\Image;
/**
 * @var \Del\Entity\User $user
 */
$person = $user->getPerson();
$image = $person->getImage() ? new Image('data/uploads/' . $person->getImage()) : null;

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <link rel="apple-touch-icon" sizes="120x120" href="/img/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/img/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/icons/favicon-16x16.png">
    <link rel="manifest" href="/img/icons/site.webmanifest">
    <link rel="shortcut icon" href="/img/icons/favicon.ico">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <title>Open Mic</title>

    <?= Cdn::bootstrapCssLink() ;?>
    <?= Cdn::delCssLink() ;?>
    <?= Cdn::fontAwesomeCssLink('4.7.1') ;?>
    <?= Cdn::jQueryUiCssLink() ;?>
    <link rel="stylesheet" type="text/css" href="/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="/css/jquery.datetimepicker.css" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />

    <link rel="preconnect" href="//fonts.googleapis.com">
    <link rel="preconnect" href="//fonts.gstatic.com" crossorigin>
    <link href="//fonts.googleapis.com/css2?family=BBH+Bogle&display=swap" rel="stylesheet">

    <?= Cdn::jQueryJavascript() ?>
    <?= Cdn::jQueryUIJavascript() ?>
</head>
<body class="bg-light">
<section id="nav">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark box-shadow" id="mainNav">
        <div class="container">
            <strong>
                <a class="navbar-brand js-scroll-trigger" href="<?= $this->l() ?>/user/home">
                    <img src="/img/mic_only_sm.png" alt=""/>&nbsp;
                    Open Mic
                </a>
            </strong>

            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <div class="navbar-collapse justify-content-center">
                    <form class="form-inline my-2 my-lg-0">
                        <input id="navsearch" name="search" class="form-control mr-sm-2" type="search" placeholder="Find an open mic.." aria-label="Find an open mic..">
                    </form>
                </div>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-gear"></i>
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li>
                                <a href="<?= $this->l() ?>/user/edit-profile" class="dropdown-item text-center text-muted">
                                    <i class="fa fa-user mr-2 pull-left"></i> Edit Profile
                                </a>
                            </li>
                            <li><div class="dropdown-divider"></div>
                                <a href="<?= $this->l() ?>/user/change-password" class="dropdown-item text-center text-muted">
                                    <?= Icon::custom(Icon::SHIELD, 'mr-2 pull-left') ?>Change Password
                                </a>
                            </li>
                            <li><div class="dropdown-divider"></div>
                                <a href="<?= $this->l() ?>/user/change-email" class="dropdown-item text-center text-muted">
                                    <?= Icon::custom(Icon::ENVELOPE, 'mr-2 pull-left') ?> Change Email
                                </a></li>
                            <li class="dropdown-submenu"><div class="dropdown-divider"></div>
                                <a class="dropdown-item dropdown-toggle text-muted" href="#">
                                    <?= Icon::custom(Icon::LANGUAGE, 'mr-2 pull-left') ?> <?= $this->t('language') ;?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/en_PI/user/home">Pirate</a></li>
                                    <li><a class="dropdown-item" href="/en_GB/user/home">English</a></li>
                                    <li><a class="dropdown-item" href="/nl_BE/user/home">Nederlands</a></li>
                                    <li><a class="dropdown-item" href="/fr_BE/user/home">Français</a></li>
                                </ul>
                            </li>
                            <li><div class="dropdown-divider"></div>
                                <a href="/user/logout" class="dropdown-item text-center bg-danger text-light"><?= Icon::SIGN_OUT ?> Sign Out</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</section>
<main role="main" class="photobg">
    <?= $content ;?>
</main>
<footer class="footer mt-auto py-3 bg-dark text-muted">
    <div class="container">
        <p>© 2025 <?= date('Y') > 2025 ? ' - ' . date('Y') : '' ?> delboy1978uk | <?= Icon::GLOBE ?>
            <a target="_blank" href="//openmic.mcleandigital.co.uk">https://openmic.mcleandigital.co.uk</a> |
            <?= Icon::CERTIFICATE ?> All rights reserved</p>
    </div>
</footer>
<!-- Bootstrap core JS-->
<?= Cdn::bootstrapJavascript() ?>
<script type="text/javascript">
    $(document).ready(function(){
        $('.tt').tooltip();

        $('.dropdown-menu a.dropdown-toggle').on('click', function(e) {
            if (!$(this).next().hasClass('show')) {
                $(this).parents('.dropdown-menu').first().find('.show').removeClass('show');
            }
            var $subMenu = $(this).next('.dropdown-menu');
            $subMenu.toggleClass('show');


            $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
                $('.dropdown-submenu .show').removeClass('show');
            });

            return false;
        });


        $( "#navsearch" ).autocomplete({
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
</body>
</html>
