
<?php get_header(); ?>

<main class="detail-page">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <?php
    $training_date = get_post_meta(get_the_ID(), 'training_date', true);
    $training_location = get_post_meta(get_the_ID(), 'training_location', true);
    $training_price = get_post_meta(get_the_ID(), 'training_price', true);
    $training_quota = get_post_meta(get_the_ID(), 'training_quota', true);


    $existing_registrations = get_posts([
        'post_type'      => 'pendaftaran',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'meta_query'     => [
            [
                'key'     => 'training_id',
                'value'   => get_the_ID(),
                'compare' => '=',
            ],
        ],
    ]);

    $registered_count = 0;

    foreach ($existing_registrations as $registration_id) {
        $registered_count += absint(
            get_post_meta(
                $registration_id,
                'participant_count',
                true
            )
        );
    }

    $remaining_quota = max(
        0,
        absint($training_quota) - $registered_count
    );

    ?>

    <!-- HERO DETAIL -->
    <section class="detail-hero">
        <div class="container">

            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                <span>/</span>
                <a href="<?php echo esc_url(home_url('/#daftar-pelatihan')); ?>">Pelatihan</a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </div>

            <div class="detail-hero-content">
                <div class="detail-hero-text">
                    <span class="training-category">
                        PROGRAM PELATIHAN K3
                    </span>

                    <h1><?php the_title(); ?></h1>

                    <p>
                        <?php
                        if (has_excerpt()) {
                            the_excerpt();
                        } else {
                            echo esc_html(
                                wp_trim_words(
                                    wp_strip_all_tags(get_the_content()),
                                    25
                                )
                            );
                        }
                        ?>
                    </p>

                    <a href="<?php echo esc_url(
                        add_query_arg('training_id', get_the_ID(), home_url('/pendaftaran/'))); ?>"
                       class="btn-primary">
                        Daftar Sekarang
                    </a>
                </div>

                <div class="detail-hero-image">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

    <!-- NAVIGASI DETAIL -->
    <nav class="detail-navigation">
        <div class="container">
            <a href="#overview">Overview</a>
            <a href="#materi">Materi Pelatihan</a>
            <a href="#persyaratan">Persyaratan</a>
            <a href="#fasilitas">Fasilitas</a>
            <a href="#jadwal">Jadwal</a>
        </div>
    </nav>

    <!-- KONTEN DETAIL -->
    <section class="detail-content">
        <div class="container detail-layout">

            <div class="detail-main">

                <section id="overview" class="detail-section">
                    <h2>Deskripsi Pelatihan</h2>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </section>

                <section id="materi" class="detail-section">
                    <h2>Materi Pelatihan</h2>

                    <div class="detail-placeholder">
                        Informasi materi pelatihan akan ditampilkan di sini.
                    </div>
                </section>

                <section id="persyaratan" class="detail-section">
                    <h2>Persyaratan Peserta</h2>

                    <div class="detail-placeholder">
                        Informasi persyaratan peserta akan ditampilkan di sini.
                    </div>
                </section>

                <section id="fasilitas" class="detail-section">
                    <h2>Fasilitas Pelatihan</h2>

                    <div class="detail-placeholder">
                        Informasi fasilitas akan ditampilkan di sini.
                    </div>
                </section>

                <section id="jadwal" class="detail-section">
                    <h2>Jadwal Pelatihan</h2>

                    <div class="detail-placeholder">
                        Informasi jadwal akan ditampilkan di sini.
                    </div>
                </section>

            </div>

            <!-- SIDEBAR PENDAFTARAN -->
            <aside class="detail-sidebar">
                <div class="training-detail-info">
                    <h3>Informasi Pelatihan</h3>
                    <div class="detail-info-item">
                        <span>Tanggal Pelaksanaan</span>
                        <strong>
                            <?php
                            echo $training_date
                                ? esc_html(date_i18n('j F Y', strtotime($training_date)))
                                : 'Belum ditentukan';
                            ?>
                        </strong>
                    </div>

                    <div class="detail-info-item">
                        <span>Lokasi</span>
                        <strong>
                            <?php echo $training_location
                                ? esc_html($training_location)
                                : 'Belum ditentukan'; ?>
                        </strong>
                    </div>

                    <div class="detail-info-item">
                        <span>Biaya Pelatihan</span>
                        <strong>
                            <?php
                            if ($training_price !== '') {
                                echo $training_price == 0
                                    ? 'Gratis'
                                    : 'Rp ' . esc_html(number_format_i18n((float) $training_price, 0));
                            } else {
                                echo 'Belum ditentukan';
                            }
                            ?>
                        </strong>
                    </div>

                    <div class="detail-info-item">
                        <span>Kuota Peserta</span>
                        <strong>
                            <?php
                            if ($training_quota !== '') {
                                echo esc_html(
                                    number_format_i18n($remaining_quota)
                                ) . ' dari ' . esc_html(
                                    number_format_i18n((absint($training_quota))
                                ) . ' Peserta');
                            }   else {
                                echo 'tidak dibatasi';
                            }
                            ?>
                        </strong>
                    </div>
                </div>
                <div class="registration-card">
                    <span>Informasi Pendaftaran</span>
                    <h3>Tertarik Mengikuti Pelatihan?</h3>
                    <p>
                        Daftarkan diri Anda untuk mengikuti program
                        pelatihan ini.
                    </p>
                    <a href="<?php echo esc_url(
                        add_query_arg('training_id', get_the_ID(), home_url('/pendaftaran/'))); ?>"
                       class="btn-primary">
                        Daftar Pelatihan
                    </a>
                </div>
            </aside>
        </div>
    </section>
    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
