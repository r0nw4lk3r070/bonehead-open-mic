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
    <link rel="stylesheet" type="text/css" href="/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="/css/jquery.datetimepicker.css" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />

    <?= Cdn::jQueryJavascript() ?>
</head>
<body class="bg-light">
<section id="nav">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark box-shadow" id="mainNav">
        <div class="container">
            <strong>
                <a class="navbar-brand js-scroll-trigger" href="/">
                    <img src="/img/mic_only_sm.png" alt=""/>&nbsp;
                    Open Mic
                </a>
            </strong>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= $this->t('language') ;?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="/en_PI/">Pirate</a>
                            <a class="dropdown-item" href="/en_GB/">English</a>
                            <a class="dropdown-item" href="/nl_BE/">Nederlands</a>
                            <a class="dropdown-item" href="/fr_BE/">Français</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="fa fa-gear"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <a href="/user/edit-profile" class="dropdown-item text-center text-muted">
                                <i class="fa fa-user mr-2 pull-left"></i> Edit Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="/user/change-password" class="dropdown-item text-center text-muted">
                                <?= Icon::custom(Icon::SHIELD, 'mr-2 pull-left') ?>Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="/user/change-email" class="dropdown-item text-center text-muted">
                                <?= Icon::custom(Icon::ENVELOPE, 'mr-2 pull-left') ?> Change Email
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="/user/logout" class="dropdown-item text-center bg-danger"><?= Icon::SIGN_OUT ?> Sign Out</a>
                        </div>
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
        $('.datepicker').datetimepicker({
            "format": "d/m/Y",
            "timepicker": false
        });
        $('.datetimepicker').datetimepicker({
            "format": "d/m/Y H:i",
        });
    });
</script>
</body>
</html>
