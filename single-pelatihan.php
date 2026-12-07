
<?php get_header(); ?>

<main class="detail-page">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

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

                    <a href="<?php echo esc_url(home_url('/pendaftaran/')); ?>"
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
                <div class="registration-card">
                    <span>Informasi Pendaftaran</span>

                    <h3>Tertarik Mengikuti Pelatihan?</h3>

                    <p>
                        Daftarkan diri Anda untuk mengikuti program
                        pelatihan ini.
                    </p>

                    <a href="<?php echo esc_url(home_url('/pendaftaran/')); ?>"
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
