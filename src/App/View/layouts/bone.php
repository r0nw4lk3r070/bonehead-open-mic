<?php

use Del\Cdn;
use Del\Icon;

/** @var \Bone\Server\SiteConfig $config */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Basic Open Graph tags (required for most platforms) -->
    <meta property="og:title" content="Open Mic" />
    <meta property="og:description" content="Find open mics in your area" />
    <meta property="og:image" content="https://openmic.mcleandigital.co.uk/img/background.jpg" />
    <meta property="og:url" content="https://openmic.mcleandigital.co.uk" />
    <meta property="og:type" content="website" /> <!-- Or "article" for blog posts -->

    <!-- Optional but recommended for better X/Twitter support -->
    <meta name="twitter:card" content="summary_large_image" /> <!-- Use "summary" for smaller card -->

    <!-- Standard HTML tags (used as fallbacks if OG missing) -->
    <title>Open Mic</title>
    <meta name="description" content="The Open Mic App" />
    <meta name="author" content="delboy1978uk" />

    <link rel="apple-touch-icon" sizes="120x120" href="/img/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/img/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/icons/favicon-16x16.png">
    <link rel="manifest" href="/img/icons/site.webmanifest">
    <link rel="shortcut icon" href="/favicon.ico">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <!-- Bootstrap Core CSS -->
    <?= Cdn::bootstrapCssLink() ;?>
    <?= Cdn::delCssLink() ;?>
    <?= Cdn::fontAwesomeCssLink('4.7.1') ;?>
    <?= Cdn::jQueryUiCssLink() ;?>
    <link rel="stylesheet" type="text/css" href="/css/style.css"/ >
    <link rel="stylesheet" type="text/css" href="/css/jquery.datetimepicker.css"/ >
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />

    <link rel="preconnect" href="//fonts.googleapis.com">
    <link rel="preconnect" href="//fonts.gstatic.com" crossorigin>
    <link href="//fonts.googleapis.com/css2?family=BBH+Bogle&display=swap" rel="stylesheet">

    <!--Javascript -->
    <?= Cdn::jQueryJavascript() ?>
    <?= Cdn::jQueryUIJavascript() ?>
    <script src="/js/jquery.datetimepicker.js"></script>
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
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $this->l() ;?>/user/register"><?= $this->t('user.register', 'user') ;?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $this->l() ;?>/user/login"><?= $this->t('login.h1', 'user') ;?></a>
                    </li>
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
