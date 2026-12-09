<?php
$contact  = fresh_consultant_contact_info();
$defaults = fresh_consultant_footer_defaults();

$registered_badge = get_theme_mod(
    'fresh_consultant_registered_badge',
    $defaults['registered_badge']
);

$certification_badges = array_filter(array_map(
    'trim',
    explode(',', get_theme_mod(
        'fresh_consultant_certification_badges',
        $defaults['certification_badges']
    ))
));

$socials = [
    [
        'key'   => 'linkedin',
        'label' => 'LinkedIn',
        'url'   => get_theme_mod('fresh_consultant_social_linkedin', $defaults['social_linkedin']),
        'icon'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.5 8.5H3.7V20h2.8V8.5zM5.1 3.5a1.6 1.6 0 100 3.2 1.6 1.6 0 000-3.2zM20.3 13.3c0-3.1-1.7-4.6-4-4.6-1.8 0-2.6 1-3 1.7V8.5H10.5V20h2.8v-6.1c0-1.6.8-2.5 2.1-2.5 1.2 0 1.9.8 1.9 2.5V20h3V13.3z"/></svg>',
    ],
    [
        'key'   => 'instagram',
        'label' => 'Instagram',
        'url'   => get_theme_mod('fresh_consultant_social_instagram', $defaults['social_instagram']),
        'icon'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor"/></svg>',
    ],
    [
        'key'   => 'facebook',
        'label' => 'Facebook',
        'url'   => get_theme_mod('fresh_consultant_social_facebook', $defaults['social_facebook']),
        'icon'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 20v-7h2.4l.4-2.8h-2.8V8.4c0-.8.2-1.4 1.4-1.4h1.5V4.5c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.1H8v2.8h2.5v7h3z"/></svg>',
    ],
    [
        'key'   => 'youtube',
        'label' => 'YouTube',
        'url'   => get_theme_mod('fresh_consultant_social_youtube', $defaults['social_youtube']),
        'icon'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="4" stroke="currentColor" stroke-width="1.8"/><path d="M10.5 9.5l5 2.5-5 2.5v-5z" fill="currentColor"/></svg>',
    ],
    [
        'key'   => 'tiktok',
        'label' => 'TikTok',
        'url'   => get_theme_mod('fresh_consultant_social_tiktok', $defaults['social_tiktok']),
        'icon'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15.5 3c.3 1.7 1.3 3 3 3.4v2.5c-1.1 0-2.2-.3-3.1-.9v5.8a4.9 4.9 0 11-4.2-4.8v2.6a2.4 2.4 0 101.7 2.3V3h2.6z"/></svg>',
    ],
];
?>

<footer class="site-footer" id="kontak">
    <div class="container footer-grid">

        <div class="footer-brand" id="tentang-kami">
            <a class="site-brand footer-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Fresh Consultant - Beranda">
                <span class="brand-fresh">FRESH</span>
                <span class="brand-consultant">Consultant</span>
            </a>

            <h3><?php echo esc_html($contact['company']); ?></h3>
            <p><?php echo nl2br(esc_html($contact['address'])); ?></p>

            <?php if ($registered_badge || $certification_badges) : ?>
                <div class="footer-badges">
                    <?php if ($registered_badge) : ?>
                        <div class="footer-badge-group">
                            <span>Terdaftar di</span>
                            <div class="badge-logo"><?php echo esc_html($registered_badge); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if ($certification_badges) : ?>
                        <div class="footer-badge-group">
                            <span>Tersertifikasi</span>
                            <div class="badge-row">
                                <?php foreach ($certification_badges as $badge) : ?>
                                    <div class="badge-logo"><?php echo esc_html($badge); ?></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-col">
            <h3>Navigasi</h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
                <li><a href="<?php echo esc_url(fresh_consultant_page_url('tentang-kami', home_url('/tentang-kami/'))); ?>">Tentang Kami</a></li>
                <li><a href="<?php echo esc_url(home_url('/#pelatihan')); ?>">Pelatihan</a></li>
                <li><a href="<?php echo esc_url(fresh_consultant_page_url('pendaftaran', home_url('/pendaftaran/'))); ?>">Pendaftaran</a></li>
                <li><a href="<?php echo esc_url(home_url('/#kontak')); ?>">Kontak</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Butuh bantuan?</h3>

            <a class="footer-contact" href="tel:<?php echo esc_attr($contact['phone_href']); ?>">
                <span class="footer-contact-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6.6 3.8l2.1-.7c.6-.2 1.2.1 1.5.6l1.5 2.7c.3.5.2 1.1-.2 1.5l-1.2 1.2a14.4 14.4 0 006.6 6.6l1.2-1.2c.4-.4 1-.5 1.5-.2l2.7 1.5c.5.3.8.9.6 1.5l-.7 2.1c-.2.6-.8 1-1.4 1C10.9 20 4 13.1 4 5.2c0-.6.4-1.2 1-1.4z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>Kontak</strong>
                    <span><?php echo esc_html($contact['phone']); ?></span>
                </span>
            </a>

            <a class="footer-contact" href="mailto:<?php echo esc_attr($contact['email']); ?>">
                <span class="footer-contact-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.6"/>
                        <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <strong>Email</strong>
                    <span><?php echo esc_html($contact['email']); ?></span>
                </span>
            </a>
        </div>

    </div>

    <div class="container footer-bottom">
        <p>&copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html($contact['company']); ?></p>

        <?php if (array_filter(array_column($socials, 'url'))) : ?>
            <div class="footer-socials">
                <?php foreach ($socials as $social) : ?>
                    <?php if (!$social['url']) {
                        continue;
                    } ?>
                    <a
                        href="<?php echo esc_url($social['url']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php echo esc_attr($social['label']); ?>"
                    >
                        <?php echo $social['icon']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
