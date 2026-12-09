<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">

        <button
            class="nav-toggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="site-navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Fresh Consultant - Beranda">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="brand-fresh">FRESH</span>
                <span class="brand-consultant">Consultant</span>
            <?php endif; ?>
        </a>

        <nav class="site-nav" id="site-navigation" aria-label="Menu utama">
            <?php if (has_nav_menu('primary')) : ?>
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'primary-menu',
                    'fallback_cb'    => false,
                ]);
                ?>
            <?php else : ?>
                <ul class="primary-menu">
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(fresh_consultant_page_url('tentang-kami', home_url('/tentang-kami/'))); ?>">Tentang Kami</a>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="<?php echo esc_url(home_url('/#pelatihan')); ?>">
                            Pelatihan
                            <svg class="nav-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo esc_url(home_url('/#sertifikasi')); ?>">Sertifikasi</a></li>
                            <li><a href="<?php echo esc_url(home_url('/#non-sertifikasi')); ?>">Non Sertifikasi</a></li>
                            <li><a href="<?php echo esc_url(home_url('/#pelatihan')); ?>">Semua Pelatihan</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(fresh_consultant_page_url('pendaftaran', home_url('/pendaftaran/'))); ?>">Pendaftaran</a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/#kontak')); ?>">Kontak</a>
                    </li>
                </ul>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <button
                class="header-search-toggle"
                type="button"
                aria-label="Cari pelatihan"
                aria-expanded="false"
                aria-controls="header-search-panel"
            >
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.9"/>
                    <path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                </svg>
            </button>

            <a class="btn btn-primary header-contact" href="<?php echo esc_url(home_url('/#kontak')); ?>">
                Hubungi Kami
            </a>
        </div>
    </div>

    <div class="header-search-panel" id="header-search-panel">
        <form class="container header-search-form" action="<?php echo esc_url(home_url('/')); ?>" method="get">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.9"/>
                <path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
            </svg>
            <input
                type="search"
                name="keyword"
                placeholder="Cari pelatihan atau kompetensi..."
                value="<?php echo isset($_GET['keyword']) ? esc_attr(sanitize_text_field(wp_unslash($_GET['keyword']))) : ''; ?>"
                aria-label="Cari pelatihan"
            >
            <button type="submit">Cari</button>
        </form>
    </div>
</header>
