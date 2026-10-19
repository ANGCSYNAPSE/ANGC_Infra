<?php
/**
 * Shared opening for the public pages (About, Projects, FAQ, Contact, legal).
 * Expects: $pageTitle, optional $metaDesc, $active (nav key), $heroImage (optional).
 */
$pageTitle = $pageTitle ?? 'ANGC Infra';
$metaDesc  = $metaDesc ?? 'ANGC Infra builds what\'s next. Nivara Grand — plotting project in Keshwana-Rajput, Behror-Kotputli, Rajasthan.';
$active    = $active ?? '';
$loggedIn  = (bool) session()->get('isLoggedIn');
$nav = ['/' => ['home', 'Home'], '/about' => ['about', 'About'], '/projects' => ['projects', 'Projects'], '/faq' => ['faq', 'FAQ'], '/contact' => ['contact', 'Contact']];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080808">
    <title><?= esc($pageTitle) ?> | ANGC Infra · Nivara Grand</title>
    <meta name="description" content="<?= esc($metaDesc, 'attr') ?>">
    <?= view('layouts/_favicon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700&family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/angc-site.css') ?>?v=1">
</head>
<body class="ng-site">
<header class="ng-header" id="ngHeader">
    <div class="ng-wrap">
        <a class="ng-logo" href="<?= site_url('/') ?>" aria-label="ANGC Infra home">
            <img src="<?= base_url('assets/logo/angc-logo-white.png') ?>" alt="ANGC INFRA">
        </a>
        <button class="ng-burger" id="ngBurger" aria-label="Open menu" aria-expanded="false">&#9776;</button>
        <nav class="ng-nav" id="ngNav" aria-label="Main">
            <button class="ng-nav-close" id="ngNavClose" aria-label="Close menu">&times;</button>
            <?php foreach ($nav as $href => [$key, $label]): ?>
                <a href="<?= site_url($href === '/' ? '' : ltrim($href, '/')) ?>" class="<?= $active === $key ? 'is-active' : '' ?>"><?= esc($label) ?></a>
            <?php endforeach ?>
            <?php if ($loggedIn): ?>
                <a href="<?= site_url('dashboard') ?>" class="ng-btn-outline">Dashboard</a>
                <a href="<?= site_url('logout') ?>">Logout</a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="ng-btn-outline">Login</a>
                <a href="<?= site_url('contact') ?>" class="ng-btn-outline">Inquire &#8599;</a>
            <?php endif ?>
        </nav>
    </div>
</header>
