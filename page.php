<?php get_header(); ?>

<main class="page-single">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <?php $contact = fresh_consultant_contact_info(); ?>

        <header class="page-single-hero">
            <div class="container">
                <span class="page-single-eyebrow"><?php echo esc_html($contact['company']); ?></span>
                <h1><?php the_title(); ?></h1>

                <?php if (has_excerpt()) : ?>
                    <p class="page-single-lead"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php endif; ?>
            </div>
        </header>

        <div class="container page-single-layout">

            <article class="page-single-content">
                <?php the_content(); ?>
            </article>

            <aside class="page-single-aside">
                <div class="page-contact-card">
                    <h2>Hubungi Kami</h2>
                    <p>
                        Diskusikan kebutuhan pelatihan tim Anda. Kami akan
                        membantu memilih program dan jadwal yang sesuai.
                    </p>

                    <ul class="page-contact-list">
                        <?php if ($contact['phone']) : ?>
                            <li>
                                <?php echo fresh_consultant_icon('phone', 16); ?>
                                <a href="<?php echo esc_url($contact['phone_href']); ?>">
                                    <?php echo esc_html($contact['phone']); ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($contact['email']) : ?>
                            <li>
                                <?php echo fresh_consultant_icon('mail', 16); ?>
                                <a href="mailto:<?php echo esc_attr($contact['email']); ?>">
                                    <?php echo esc_html($contact['email']); ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($contact['address']) : ?>
                            <li>
                                <?php echo fresh_consultant_icon('pin', 16); ?>
                                <span><?php echo esc_html($contact['address']); ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <a class="btn btn-primary" href="<?php echo esc_url(fresh_consultant_page_url('pendaftaran', home_url('/pendaftaran/'))); ?>">
                        Daftar Pelatihan
                    </a>
                </div>
            </aside>

        </div>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
