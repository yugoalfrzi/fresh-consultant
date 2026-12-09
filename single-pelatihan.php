<?php get_header(); ?>

<main class="training-single">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <?php
    $post_id = get_the_ID();
    $defaults = fresh_consultant_training_detail_defaults();
    $contact  = fresh_consultant_contact_info();

    $next_schedule     = fresh_consultant_get_training_next_schedule($post_id);
    $training_location = $next_schedule['location'] ?? '';
    $training_quota    = get_post_meta($post_id, 'training_quota', true);

    $training_category = get_post_meta($post_id, 'training_category', true) ?: 'K3 & Safety';
    $training_method   = get_post_meta($post_id, 'training_method', true) ?: 'Online';
    $certification     = get_post_meta($post_id, 'training_certification', true) ?: 'Sertifikasi';
    $level             = get_post_meta($post_id, 'training_level', true) ?: $defaults['level'];
    $duration          = get_post_meta($post_id, 'training_duration', true) ?: $defaults['duration'];
    $cert_body         = get_post_meta($post_id, 'training_certification_body', true) ?: $defaults['certification_body'];
    $is_certified      = $certification === 'Sertifikasi';
    $cert_label        = $is_certified && $cert_body !== ''
        ? $certification . ' · ' . $cert_body
        : $certification;

    $modules      = fresh_consultant_get_training_modules($post_id);
    $requirements = fresh_consultant_get_training_meta_lines($post_id, 'training_requirements');
    $facilities   = fresh_consultant_get_training_meta_lines($post_id, 'training_facilities');
    $methods      = fresh_consultant_get_training_meta_lines($post_id, 'training_learning_methods');
    $schedule     = fresh_consultant_get_training_schedule($post_id);
    $faq          = fresh_consultant_get_training_faq($post_id);

    if (!$modules) {
        $modules = $defaults['modules'];
    }

    if (!$requirements) {
        $requirements = $defaults['requirements'];
    }

    if (!$facilities) {
        $facilities = $defaults['facilities'];
    }

    if (!$methods) {
        $methods = $defaults['methods'];
    }

    if (!$faq) {
        $faq = $defaults['faq'];
    }

    if (!$schedule) {
        $schedule = [
            [
                'date'     => $next_schedule['date'] ?? 'Jadwal menyusul',
                'location' => $next_schedule['location'] ?? 'Lokasi menyusul',
                'price'    => $next_schedule['price'] ?? 'Hubungi kami',
            ],
        ];
    }

    $excerpt = get_post_field('post_excerpt', $post_id);

    if (!$excerpt) {
        $excerpt = wp_trim_words(
            wp_strip_all_tags(get_post_field('post_content', $post_id)),
            32
        );
    }

    $overview_content = trim(wp_strip_all_tags(get_post_field('post_content', $post_id)));
    $has_overview     = $overview_content !== '';

    if (!$is_certified) {
        $facilities = array_values(array_filter($facilities, function ($item) {
            return stripos($item, 'sertifikat') === false;
        }));

        $faq[0] = [
            'question' => 'Apakah pelatihan ini termasuk program sertifikasi?',
            'answer'   => 'Tidak. Pelatihan ini bersifat non sertifikasi dan berfokus pada peningkatan pengetahuan serta keterampilan peserta.',
        ];
    }

    $registration_url = add_query_arg(
        'training_id',
        $post_id,
        fresh_consultant_page_url('pendaftaran', home_url('/pendaftaran/'))
    );

    // Hitung sisa kuota.
    $existing_registrations = get_posts([
        'post_type'      => 'pendaftaran',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'meta_query'     => [
            [
                'key'     => 'training_id',
                'value'   => $post_id,
                'compare' => '=',
            ],
        ],
    ]);

    $registered_count = 0;

    foreach ($existing_registrations as $registration_id) {
        $registered_count += absint(
            get_post_meta($registration_id, 'participant_count', true)
        );
    }

    $remaining_quota = max(0, absint($training_quota) - $registered_count);

    // Pelatihan terkait.
    $related_args = [
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => [$post_id],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    $category_meta = get_post_meta($post_id, 'training_category', true);

    if ($category_meta) {
        $related_args['meta_query'] = [
            [
                'key'     => 'training_category',
                'value'   => $category_meta,
                'compare' => '=',
            ],
        ];
    }

    $related_query = new WP_Query($related_args);

    if (!$related_query->have_posts()) {
        unset($related_args['meta_query']);
        $related_query = new WP_Query($related_args);
    }
    ?>

    <!-- HERO -->
    <section class="single-hero">
        <div class="container">

            <nav class="single-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                <span>/</span>
                <a href="<?php echo esc_url(home_url('/#sertifikasi')); ?>">Pelatihan</a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </nav>

            <div class="single-hero-grid">
                <div class="single-hero-content">
                    <div class="single-badges">
                        <span class="pill pill-primary"><?php echo esc_html($training_category); ?></span>
                        <span class="pill pill-outline">
                            <?php echo esc_html($cert_label); ?>
                        </span>
                    </div>

                    <h1><?php the_title(); ?></h1>

                    <?php if ($excerpt) : ?>
                        <p class="single-excerpt"><?php echo esc_html($excerpt); ?></p>
                    <?php endif; ?>

                    <div class="single-quick-meta">
                        <span><?php echo fresh_consultant_icon('clock', 15); ?> <?php echo esc_html($duration); ?></span>
                        <span><?php echo fresh_consultant_icon('level', 15); ?> <?php echo esc_html($level); ?></span>
                        <span><?php echo fresh_consultant_icon('pin', 15); ?> <?php echo esc_html($training_location ?: 'Lokasi menyusul'); ?></span>
                        <span><?php echo fresh_consultant_icon('users', 15); ?> Metode <?php echo esc_html($training_method); ?></span>
                    </div>

                    <div class="single-hero-actions">
                        <a class="btn btn-primary" href="<?php echo esc_url($registration_url); ?>">
                            Daftar Pelatihan
                        </a>
                        <a class="btn btn-outline" href="#konsultasi">
                            Konsultasi
                        </a>
                    </div>
                </div>

                <div class="single-hero-media">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['loading' => 'eager']); ?>
                    <?php else : ?>
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-k3.jpg')); ?>"
                            alt="<?php echo esc_attr(get_the_title()); ?>"
                        >
                    <?php endif; ?>

                    <?php if ($is_certified) : ?>
                        <div class="single-cert-badge">
                            <span>Tersertifikasi</span>
                            <strong><?php echo esc_html($cert_body); ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

    <!-- QUICK FACTS -->
    <div class="single-facts">
        <div class="container single-facts-grid">
            <div class="fact">
                <span>Durasi</span>
                <strong><?php echo esc_html($duration); ?></strong>
            </div>
            <div class="fact">
                <span>Tingkat</span>
                <strong><?php echo esc_html($level); ?></strong>
            </div>
            <div class="fact">
                <span>Lokasi</span>
                <strong><?php echo esc_html($training_location ?: 'Menyusul'); ?></strong>
            </div>
            <div class="fact">
                <span>Kuota</span>
                <strong>
                    <?php
                    $quota_value = absint($training_quota);

                    echo $quota_value > 0
                        ? esc_html(number_format($remaining_quota, 0, ',', '.') . ' dari ' . number_format($quota_value, 0, ',', '.') . ' peserta')
                        : 'Tidak dibatasi';
                    ?>
                </strong>
            </div>
        </div>
    </div>

    <!-- TABS -->
    <nav class="single-tabs" aria-label="Navigasi halaman pelatihan">
        <div class="container single-tabs-inner">
            <?php if ($has_overview) : ?>
                <a href="#overview" class="is-active">Ringkasan</a>
                <a href="#kurikulum">Kurikulum</a>
            <?php else : ?>
                <a href="#kurikulum" class="is-active">Kurikulum</a>
            <?php endif; ?>
            <a href="#persyaratan">Persyaratan</a>
            <a href="#fasilitas">Fasilitas</a>
            <a href="#metode">Metode</a>
            <a href="#jadwal">Jadwal</a>
        </div>
    </nav>

    <!-- CONTENT -->
    <section class="single-content">
        <div class="container single-layout">

            <div class="single-main">

                <?php if ($has_overview) : ?>
                    <section id="overview" class="single-section">
                        <h2>Tentang Pelatihan</h2>

                        <div class="single-description">
                            <?php the_content(); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <section id="kurikulum" class="single-section">
                    <h2>Modul yang Dipelajari</h2>

                    <div class="module-list">
                        <?php foreach ($modules as $index => $module) : ?>
                            <details class="module-card" <?php echo $index === 0 ? 'open' : ''; ?>>
                                <summary>
                                    <span><?php echo esc_html($module['title']); ?></span>
                                    <?php echo fresh_consultant_icon('chevron', 16); ?>
                                </summary>

                                <?php if (!empty($module['items'])) : ?>
                                    <ul>
                                        <?php foreach ($module['items'] as $item) : ?>
                                            <li>
                                                <span class="check-icon"><?php echo fresh_consultant_icon('check', 14); ?></span>
                                                <span><?php echo esc_html($item); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section id="persyaratan" class="single-section">
                    <h2>Persyaratan Peserta</h2>

                    <ul class="requirement-list">
                        <?php foreach ($requirements as $requirement) : ?>
                            <li>
                                <span class="check-icon"><?php echo fresh_consultant_icon('check', 15); ?></span>
                                <span><?php echo esc_html($requirement); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section id="fasilitas" class="single-section">
                    <h2>Fasilitas</h2>

                    <ul class="facility-grid">
                        <?php foreach ($facilities as $facility) : ?>
                            <li>
                                <span class="check-icon"><?php echo fresh_consultant_icon('check', 15); ?></span>
                                <span><?php echo esc_html($facility); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section id="metode" class="single-section">
                    <h2>Metode Pembelajaran</h2>

                    <ul class="method-grid">
                        <?php foreach ($methods as $method) : ?>
                            <li class="method-chip">
                                <?php echo fresh_consultant_icon('check', 13); ?>
                                <?php echo esc_html($method); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section id="jadwal" class="single-section">
                    <h2>Jadwal Pelatihan Tersedia</h2>

                    <div class="schedule-wrap">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedule as $row) : ?>
                                    <tr>
                                        <td><?php echo esc_html($row['date']); ?></td>
                                        <td><?php echo esc_html($row['location'] ?: 'Menyusul'); ?></td>
                                        <td><?php echo esc_html($row['price']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            <aside class="single-sidebar" id="konsultasi">

                <div class="sidebar-card">
                    <span class="sidebar-eyebrow">Pertanyaan Umum</span>
                    <h3>Informasi yang sering ditanyakan</h3>

                    <div class="faq-list">
                        <?php foreach ($faq as $item) : ?>
                            <details class="faq-item">
                                <summary>
                                    <span><?php echo esc_html($item['question']); ?></span>
                                    <?php echo fresh_consultant_icon('chevron', 14); ?>
                                </summary>
                                <p><?php echo esc_html($item['answer']); ?></p>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="sidebar-card sidebar-contact">
                    <span class="sidebar-eyebrow">Konsultasi Pelatihan</span>
                    <h3>Butuh bantuan?</h3>
                    <p>Tim kami siap membantu Anda memilih program pelatihan yang sesuai.</p>

                    <div class="contact-line">
                        <span><?php echo fresh_consultant_icon('phone', 15); ?></span>
                        <a href="tel:<?php echo esc_attr($contact['phone_href']); ?>"><?php echo esc_html($contact['phone']); ?></a>
                    </div>

                    <div class="contact-line">
                        <span><?php echo fresh_consultant_icon('mail', 15); ?></span>
                        <a href="mailto:<?php echo esc_attr($contact['email']); ?>"><?php echo esc_html($contact['email']); ?></a>
                    </div>

                    <a class="btn btn-primary" href="<?php echo esc_url($registration_url); ?>">
                        Daftar Pelatihan
                    </a>
                </div>

            </aside>

        </div>
    </section>

    <!-- RELATED -->
    <?php if ($related_query->have_posts()) : ?>
        <section class="related-trainings">
            <div class="container">
                <div class="related-heading">
                    <h2>Pelatihan yang Mungkin Anda Butuhkan</h2>
                    <a href="<?php echo esc_url(home_url('/#pelatihan')); ?>">Lihat semua pelatihan</a>
                </div>

                <div class="catalog-grid">
                    <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                        <?php fresh_consultant_render_training_card(get_the_ID()); ?>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
