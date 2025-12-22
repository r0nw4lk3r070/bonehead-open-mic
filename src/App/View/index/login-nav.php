<?php
use Del\Icon;

if ($user) { ?>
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
<?php } else { ?>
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
<?php } ?>
