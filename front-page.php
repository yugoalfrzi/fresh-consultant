<?php get_header(); ?>

<?php
$filters        = fresh_consultant_get_catalog_filters();
$filter_options = fresh_consultant_get_catalog_filter_options();

$catalog_sections = [
    [
        'title'         => 'Sertifikasi',
        'certification' => 'Sertifikasi',
        'paged_key'     => 'paged_sertifikasi',
        'anchor'        => 'sertifikasi',
        'class'         => '',
    ],
    [
        'title'         => 'Non Sertifikasi',
        'certification' => 'Non Sertifikasi',
        'paged_key'     => 'paged_non_sertifikasi',
        'anchor'        => 'non-sertifikasi',
        'class'         => ' catalog-section-alt',
    ],
];
?>

<main class="catalog-page">

    <!-- HERO -->
    <section class="home-hero">
        <div class="container home-hero-grid">
            <div class="home-hero-content">
                <span class="home-hero-eyebrow">PELATIHAN K3 &amp; KESELAMATAN KERJA</span>

                <h1>Pelatihan K3 Bersertifikat untuk Tenaga Kerja Konstruksi dan Industri</h1>

                <p>
                    Fresh Consultant menyelenggarakan pelatihan keselamatan dan
                    kesehatan kerja di Cimahi dan kota lainnya. Kurikulum disusun
                    mengikuti kebutuhan lapangan, dengan pendampingan sampai
                    peserta memperoleh sertifikat.
                </p>

                <div class="home-hero-actions">
                    <a class="btn btn-primary" href="#pelatihan">
                        Lihat Jadwal Pelatihan
                    </a>
                    <a class="btn btn-outline" href="<?php echo esc_url(home_url('/#kontak')); ?>">
                        Konsultasi Kebutuhan
                    </a>
                </div>
            </div>

            <div class="home-hero-media">
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/front-page.jpg')); ?>"
                    alt="Ilustrasi tenaga kerja konstruksi dan industri"
                >
                <div class="hero-note">
                    <span>Terdaftar &amp; Tersertifikasi</span>
                    <strong>KEMNAKER RI</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- SEARCH & FILTER -->
    <section class="catalog-toolbar" id="pelatihan">
        <div class="container">
            <form class="catalog-filter-form" action="<?php echo esc_url(home_url('/')); ?>" method="get">

                <div class="catalog-search-row">
                    <div class="catalog-search-box">
                        <svg class="catalog-search-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.9"/>
                            <path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                        </svg>

                        <input
                            type="search"
                            name="keyword"
                            placeholder="Cari pelatihan atau kompetensi..."
                            value="<?php echo esc_attr($filters['keyword']); ?>"
                            aria-label="Cari pelatihan atau kompetensi"
                        >
                    </div>

                    <button type="submit" class="catalog-search-submit">
                        Cari Pelatihan
                    </button>
                </div>

                <div class="catalog-filter-row">

                    <div class="catalog-select">
                        <select name="kategori" aria-label="Filter kategori">
                            <option value="">Kategori</option>
                            <?php foreach ($filter_options['kategori'] as $option) : ?>
                                <option value="<?php echo esc_attr($option); ?>" <?php selected($filters['kategori'], $option); ?>>
                                    <?php echo esc_html($option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="catalog-select">
                        <select name="metode" aria-label="Filter metode">
                            <option value="">Metode</option>
                            <?php foreach ($filter_options['metode'] as $option) : ?>
                                <option value="<?php echo esc_attr($option); ?>" <?php selected($filters['metode'], $option); ?>>
                                    <?php echo esc_html($option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="catalog-select">
                        <select name="sertifikasi" aria-label="Filter sertifikasi">
                            <option value="">Sertifikasi</option>
                            <?php foreach ($filter_options['sertifikasi'] as $option) : ?>
                                <option value="<?php echo esc_attr($option); ?>" <?php selected($filters['sertifikasi'], $option); ?>>
                                    <?php echo esc_html($option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="catalog-select">
                        <select name="lokasi" aria-label="Filter lokasi">
                            <option value="">Lokasi</option>
                            <?php foreach ($filter_options['lokasi'] as $option) : ?>
                                <option value="<?php echo esc_attr($option); ?>" <?php selected($filters['lokasi'], $option); ?>>
                                    <?php echo esc_html($option); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="catalog-select">
                        <select name="urutkan" aria-label="Urutkan pelatihan">
                            <option value="terbaru" <?php selected($filters['urutkan'], 'terbaru'); ?>>Urutkan</option>
                            <option value="terlama" <?php selected($filters['urutkan'], 'terlama'); ?>>Terlama</option>
                            <option value="jadwal" <?php selected($filters['urutkan'], 'jadwal'); ?>>Jadwal Terdekat</option>
                            <option value="nama" <?php selected($filters['urutkan'], 'nama'); ?>>Nama A - Z</option>
                        </select>
                    </div>

                </div>

            </form>
        </div>
    </section>

    <?php foreach ($catalog_sections as $section) : ?>

        <?php
        $paged = isset($_GET[$section['paged_key']])
            ? max(1, absint(wp_unslash($_GET[$section['paged_key']])))
            : 1;

        $catalog_query = fresh_consultant_get_catalog_query(
            $section['certification'],
            $filters,
            $paged
        );

        $filter_active = $filters['keyword'] !== ''
            || $filters['kategori'] !== ''
            || $filters['metode'] !== ''
            || $filters['sertifikasi'] !== ''
            || $filters['lokasi'] !== '';

        // Section kosong disembunyikan sampai ada filter yang aktif.
        $section_is_empty = !$catalog_query->have_posts() && !$filter_active;
        ?>

        <section
            class="catalog-section<?php echo esc_attr($section['class']); ?><?php echo $section_is_empty ? ' is-empty' : ''; ?>"
            id="<?php echo esc_attr($section['anchor']); ?>"
            data-catalog-section="<?php echo esc_attr($section['paged_key']); ?>">
            <div class="container">

                <h2 class="catalog-section-title"><?php echo esc_html($section['title']); ?></h2>

                <div class="catalog-section-results"
                     data-certification="<?php echo esc_attr($section['certification']); ?>"
                     data-paged-key="<?php echo esc_attr($section['paged_key']); ?>">

                    <?php if ($catalog_query->have_posts()) : ?>

                        <div class="catalog-grid">
                            <?php while ($catalog_query->have_posts()) : $catalog_query->the_post(); ?>
                                <?php fresh_consultant_render_training_card(get_the_ID()); ?>
                            <?php endwhile; ?>
                        </div>

                        <?php
                        echo fresh_consultant_catalog_pagination(
                            $catalog_query,
                            $paged,
                            $section['paged_key'],
                            $section['anchor'],
                            $filters
                        );
                        ?>

                    <?php else : ?>

                        <p class="catalog-empty">
                            Tidak ada pelatihan <?php echo esc_html(strtolower($section['title'])); ?> yang sesuai dengan pencarian Anda.
                        </p>

                    <?php endif; ?>

                    <?php wp_reset_postdata(); ?>

                </div>

            </div>
        </section>

    <?php endforeach; ?>

</main>

<?php get_footer(); ?>
