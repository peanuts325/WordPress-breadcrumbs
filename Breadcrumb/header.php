<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>Furniture Design</title>
    <meta name="description" content="テキストテキストテキストテキストテキストテキストテキストテキス">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="img/favicon.ico">
    <?php wp_head(); ?>
</head>

<body>

    <header class="wrapper">
        <div class="flex">
            <h1 class="site-title">
                <a href="<?php echo esc_url(home_url()); ?>">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/img/logo.svg'); ?>"></a>
            </h1>

            <nav>
                <ul class="nav-menu">
                    <li><a href="#">PRODUCTS</a></li>
                    <li><a href="<?php echo esc_url(home_url("/about")); ?>">ABOUT</a></li>
                    <li><a href="<?php echo esc_url(home_url("/company")); ?>">COMPANY</a></li>
                    <li><a href="<?php echo esc_url(home_url("/contact")); ?>">CONTACT</a></li>
                </ul>
            </nav>

            <div class="toggle_btn">
                <span></span>
                <span></span>
            </div>

            <div class="mask"></div>
        </div>
        <!-- ここにパンくずリスト用のPHPを記述 -->
        <div class="breadcrumbs" typeof="BreadcrumbList">
            <?php if (function_exists('bcn_display')) {
                bcn_display();
            } ?>
        </div>
    </header>