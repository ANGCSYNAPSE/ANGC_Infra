<?php
/*
 * Full icon fonts.
 *
 * assets/css/icons.min.css ships only Bootstrap Icons and a partial Unicons
 * build: it has no Material Design Icons at all (every `mdi mdi-*` icon in the
 * panel rendered as an empty box) and lacks some Unicons such as uil-rupee-sign.
 * These two stylesheets add the complete sets. Included from the topbar and the
 * few layouts that do not use it; a repeat include costs nothing (cached).
 */
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/7.4.47/css/materialdesignicons.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@iconscout/unicons@4.0.8/css/line.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<?= view('layouts/_theme') ?>
