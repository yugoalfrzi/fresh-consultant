<?php get_header(); ?>

<main class="catalog-page">

    <!-- HERO -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <span class="eyebrow">FRESH CONSULTANT</span>

                <h1>Program Pelatihan K3 Konstruksi</h1>

                <p>
                    Tingkatkan kompetensi dan profesionalisme
                    melalui program pelatihan keselamatan dan
                    kesehatan kerja konstruksi.
                </p>

                <a href="#daftar-pelatihan" class="btn-primary">
                    Jelajahi Pelatihan
                </a>
            </div>

            <div class="hero-image">
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-k3.png')); ?>"
                    alt="Peserta pelatihan keselamatan kerja konstruksi"
                >
            </div>
        </div>
    </section>

    <!-- CATALOG -->
    <section class="catalog-section" id="daftar-pelatihan">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">PILIH PROGRAM ANDA</span>
                <h2>Temukan Pelatihan yang Tepat</h2>
                <p>
                    Jelajahi berbagai program pelatihan
                    untuk meningkatkan kompetensi Anda.
                </p>
            </div>

            <!-- SEARCH & FILTER -->
            <form class="catalog-filter" action="#" method="get">

                <div class="search-box">
                    <input
                        type="search"
                        name="keyword"
                        placeholder="Cari nama pelatihan..."
                    >
                    <button type="submit">Cari</button>
                </div>

                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <option value="k3">Keselamatan Kerja</option>
                    <option value="konstruksi">Konstruksi</option>
                </select>

                <select name="lokasi">
                    <option value="">Semua Lokasi</option>
                    <option value="bandung">Bandung</option>
                    <option value="jakarta">Jakarta</option>
                </select>

            </form>

            <!-- TRAINING CARDS -->
            
            <div class="training-grid">

                <?php
                $pelatihan_query = new WP_Query([
                    'post_type'      => 'pelatihan',
                    'post_status'    => 'publish',
                    'posts_per_page' => 9,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ]);

                if ($pelatihan_query->have_posts()) :
                    while ($pelatihan_query->have_posts()) :
                        $pelatihan_query->the_post();

                        // ambil informasi meta pelatihan
                        $training_date = get_post_meta(
                            get_the_ID(),
                            'training_date',
                            true
                        );

                        $training_location = get_post_meta(
                            get_the_ID(),
                            'training_location',
                            true
                        );

                        $training_price = get_post_meta(
                            get_the_ID(),
                            'training_price',
                            true
                        );

                        $training_quota = get_post_meta(
                            get_the_ID(),
                            'training_quota',
                            true
                        );

                        ?>
                            <article class="training-card">
                                <div class="training-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    <?php else : ?>
                                        <div class="training-image-placeholder">
                                            <span>PROGRAM PELATIHAN</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="training-content">
                                    <span class="training-category">
                                        Program Pelatihan
                                    </span>
                                    <h3><?php the_title(); ?></h3>
                                    <p>
                                        <?php
                                        $summary = get_the_excerpt();
                                        if (!$summary) {
                                            $summary = get_the_content();
                                        }
                                        echo esc_html(
                                            wp_trim_words($summary, 20)
                                        );
                                        ?>
                                    </p>
                                    <div class="training-meta">
                                        <div class="training-meta-item">
                                            <span>Tanggal</span>
                                            <strong>
                                                <?php
                                                echo $training_date
                                                    ? esc_html(date_i18n('j F Y', strtotime($training_date)))
                                                    : 'Belum ditentukan';
                                                ?>
                                            </strong>
                                        </div>
                                    
                                        <div class="training-meta-item">
                                            <span>Lokasi</span>
                                            <strong>
                                                <?php echo $training_location
                                                    ? esc_html($training_location)
                                                    : 'Belum ditentukan'; ?>
                                            </strong>
                                        </div>
                                    
                                        <div class="training-meta-item">
                                            <span>Biaya</span>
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
                                    
                                        <div class="training-meta-item">
                                            <span>Kuota</span>
                                            <strong>
                                                <?php
                                                echo $training_quota !== ''
                                                    ? esc_html($training_quota . ' Peserta')
                                                    : 'Belum ditentukan';
                                                ?>
                                            </strong>
                                        </div>
                                    
                                    </div>
                                    <a
                                        href="<?php echo esc_url(get_permalink()); ?>"
                                        class="training-link">
                                        Lihat Detail →
                                    </a>
                                </div>
                            </article>
                        <?php
                    endwhile;
                else :
                    ?>
                        <p>Belum ada program pelatihan yang tersedia.</p>   
                    <?php
                endif;
                wp_reset_postdata();
                ?>
            </div>

            <!-- PAGINATION -->
            <div class="pagination">
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#">3</a>
                <a href="#">Selanjutnya →</a>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>