<?php

function fresh_consultant_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', [
        'search-form', 
        'gallery', 
        'caption',
        'style',
        'script'
    ]);

    register_nav_menus([
        'primary' => 'Menu Utama'
    ]);
}
add_action('after_setup_theme', 'fresh_consultant_setup');

/**
 * Versi aset otomatis mengikuti waktu file diubah,
 * supaya browser tidak memakai CSS/JS lama.
 */
function fresh_consultant_asset_version($relative_path) {
    $file = get_theme_file_path($relative_path);

    return file_exists($file) ? (string) filemtime($file) : '1.0.0';
}

function fresh_consultant_assets() {
    wp_enqueue_style(
        'fresh-consultant-style',
        get_stylesheet_uri(),
        [],
        '1.0.0'
    );

    wp_enqueue_style(
        'fresh-consultant-main',
        get_theme_file_uri('/assets/css/main.css'),
        ['fresh-consultant-style'],
        fresh_consultant_asset_version('/assets/css/main.css')
    );

    wp_enqueue_script(
        'fresh-consultant-main',
        get_theme_file_uri('/assets/js/main.js'),
        [],
        fresh_consultant_asset_version('/assets/js/main.js'),
        true
    );

    wp_localize_script(
        'fresh-consultant-main',
        'freshConsultantAjax',
        [
            'ajaxUrl'      => admin_url('admin-ajax.php'),
            'nonce'        => wp_create_nonce('fresh_consultant_registration'),
            'catalogNonce' => wp_create_nonce('fresh_consultant_catalog'),
        ]
    );
}
add_action('wp_enqueue_scripts', 'fresh_consultant_assets');

require_once get_theme_file_path('/inc/post-types.php');


/**
 * Menyimpan data pendaftaran melalui WordPress AJAX.
 */
function fresh_consultant_save_registration() {

    // Verifikasi keamanan permintaan
    check_ajax_referer('fresh_consultant_registration', 'nonce');

    // Ambil dan bersihkan data
    $training_id = isset($_POST['training'])
        ? absint($_POST['training'])
        : 0;

    $participant_count = isset($_POST['participant_count'])
        ? absint($_POST['participant_count'])
        : 0;

    $company = isset($_POST['company'])
        ? sanitize_text_field(wp_unslash($_POST['company']))
        : '';

    $contact_name = isset($_POST['contact_name'])
        ? sanitize_text_field(wp_unslash($_POST['contact_name']))
        : '';

    $contact_email = isset($_POST['contact_email'])
        ? sanitize_email(wp_unslash($_POST['contact_email']))
        : '';

    $contact_phone = isset($_POST['contact_phone'])
        ? sanitize_text_field(wp_unslash($_POST['contact_phone']))
        : '';

    // Validasi data
    if (
        !$training_id ||
        !$participant_count ||
        !$company ||
        !$contact_name ||
        !$contact_email ||
        !$contact_phone
    ) {
        wp_send_json_error([
            'message' => 'Semua kolom wajib diisi.'
        ]);
    }

    if (!is_email($contact_email)) {
        wp_send_json_error([
            'message' => 'Format email tidak valid.'
        ]);
    }

    // Pastikan program pelatihan tersedia
    $training = get_post($training_id);

    if (
        !$training ||
        $training->post_type !== 'pelatihan' ||
        $training->post_status !== 'publish'
    ) {
        wp_send_json_error([
            'message' => 'Program pelatihan tidak ditemukan.'
        ]);
    }


    // Validasi kuota pelatihan
    $training_quota = get_post_meta(
        $training_id,
        'training_quota',
        true
    );
    
    // Jika kuota sudah ditentukan
    if ($training_quota !== '') {
    
        // Ambil seluruh pendaftaran untuk pelatihan ini
        $existing_registrations = get_posts([
            'post_type'      => 'pendaftaran',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'     => 'training_id',
                    'value'   => $training_id,
                    'compare' => '=',
                ],
            ],
        ]);
    
        // Hitung jumlah peserta yang sudah terdaftar
        $registered_count = 0;
    
        foreach ($existing_registrations as $registration_id) {
            $status = get_post_meta(
                $registration_id,
                'registration_status',
                true
            );

            if ($status === 'Ditolak') {
                $registered_count += absint(get_post_meta(
                    $registration_id,
                    'participant_count',
                    true
                ));
            }
        }
    
        // Hitung sisa kuota
        $remaining_quota = max(
            0,
            absint($training_quota) - $registered_count
        );
    
        // Tolak jika jumlah peserta melebihi sisa kuota
        if ($participant_count > $remaining_quota) {
            wp_send_json_error([
                'message' => 'Kuota tidak mencukupi. Sisa kuota saat ini: '
                    . $remaining_quota . ' peserta.'
            ]);
        }
    }

    // Simpan data pendaftaran
    $registration_id = wp_insert_post([
        'post_type'   => 'pendaftaran',
        'post_status' => 'pending',
        'post_title'  => $company . ' - ' . $contact_name,
    ], true);

    if (is_wp_error($registration_id)) {
        wp_send_json_error([
            'message' => 'Pendaftaran gagal disimpan.'
        ]);
    }

    // Simpan detail sebagai post meta
    update_post_meta($registration_id, 'training_id', $training_id);
    update_post_meta($registration_id, 'participant_count', $participant_count);
    update_post_meta($registration_id, 'company', $company);
    update_post_meta($registration_id, 'contact_name', $contact_name);
    update_post_meta($registration_id, 'contact_email', $contact_email);
    update_post_meta($registration_id, 'contact_phone', $contact_phone);

    wp_send_json_success([
        'message' => 'Pendaftaran berhasil disimpan.',
        'registration_id' => $registration_id,
    ]);
}

add_action('wp_ajax_fresh_consultant_save_registration','fresh_consultant_save_registration');

add_action('wp_ajax_nopriv_fresh_consultant_save_registration','fresh_consultant_save_registration');


/* =========================================================
   DATA KONTAK & UTILITAS TAMPILAN
   ========================================================= */

/**
 * Nilai bawaan informasi kontak dan footer.
 */
function fresh_consultant_footer_defaults() {
    return [
        'company'              => 'PT FRESH GALANG MANDIRI',
        'phone'                => '(0274) 422-1986',
        'email'                => 'fresh_consultant@yahoo.com',
        'address'              => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
        'registered_badge'     => 'ALPK3 INDONESIA',
        'certification_badges' => 'KEMNAKER RI, ISO 9001',
        'social_linkedin'      => 'https://www.linkedin.com/',
        'social_instagram'     => 'https://www.instagram.com/',
        'social_facebook'      => 'https://www.facebook.com/',
        'social_youtube'       => 'https://www.youtube.com/',
        'social_tiktok'        => 'https://www.tiktok.com/',
    ];
}

/**
 * Membuat tautan telepon dari nomor yang ditampilkan.
 */
function fresh_consultant_phone_href($phone) {
    $number = preg_replace('/[^\d+]/', '', $phone);

    if (strpos($number, '0') === 0) {
        $number = '+62' . substr($number, 1);
    }

    return $number;
}

function fresh_consultant_contact_info() {
    $defaults = fresh_consultant_footer_defaults();

    $phone = get_theme_mod('fresh_consultant_phone', $defaults['phone']);

    return [
        'company'    => get_theme_mod('fresh_consultant_company', $defaults['company']),
        'phone'      => $phone,
        'phone_href' => fresh_consultant_phone_href($phone),
        'email'      => get_theme_mod('fresh_consultant_email', $defaults['email']),
        'address'    => get_theme_mod('fresh_consultant_address', $defaults['address']),
    ];
}

/**
 * Pengaturan footer di Customizer
 */
function fresh_consultant_customize_register($wp_customize) {
    $defaults = fresh_consultant_footer_defaults();

    $wp_customize->add_section('fresh_consultant_footer', [
        'title'       => 'Footer & Kontak',
        'description' => 'Ubah informasi perusahaan, kontak, badge, dan media sosial yang tampil pada footer.',
        'priority'    => 130,
    ]);

    $fields = [
        'fresh_consultant_company' => [
            'label'    => 'Nama Perusahaan',
            'default'  => $defaults['company'],
            'type'     => 'text',
            'sanitize' => 'sanitize_text_field',
        ],
        'fresh_consultant_phone' => [
            'label'    => 'Nomor Telepon',
            'default'  => $defaults['phone'],
            'type'     => 'text',
            'sanitize' => 'sanitize_text_field',
        ],
        'fresh_consultant_email' => [
            'label'    => 'Alamat Email',
            'default'  => $defaults['email'],
            'type'     => 'email',
            'sanitize' => 'sanitize_email',
        ],
        'fresh_consultant_address' => [
            'label'    => 'Alamat',
            'default'  => $defaults['address'],
            'type'     => 'textarea',
            'sanitize' => 'sanitize_textarea_field',
        ],
        'fresh_consultant_registered_badge' => [
            'label'       => 'Badge "Terdaftar di"',
            'description' => 'Kosongkan jika tidak ingin menampilkan badge ini.',
            'default'     => $defaults['registered_badge'],
            'type'        => 'text',
            'sanitize'    => 'sanitize_text_field',
        ],
        'fresh_consultant_certification_badges' => [
            'label'       => 'Badge "Tersertifikasi"',
            'description' => 'Pisahkan beberapa badge dengan koma, contoh: KEMNAKER RI, ISO 9001.',
            'default'     => $defaults['certification_badges'],
            'type'        => 'text',
            'sanitize'    => 'sanitize_text_field',
        ],
    ];

    $social_fields = [
        'fresh_consultant_social_linkedin'  => 'URL LinkedIn',
        'fresh_consultant_social_instagram' => 'URL Instagram',
        'fresh_consultant_social_facebook'  => 'URL Facebook',
        'fresh_consultant_social_youtube'   => 'URL YouTube',
        'fresh_consultant_social_tiktok'    => 'URL TikTok',
    ];

    foreach ($social_fields as $key => $label) {
        $fields[$key] = [
            'label'       => $label,
            'description' => 'Kosongkan jika akun tidak tersedia.',
            'default'     => $defaults[str_replace('fresh_consultant_', '', $key)],
            'type'        => 'url',
            'sanitize'    => 'esc_url_raw',
        ];
    }

    foreach ($fields as $key => $field) {
        $wp_customize->add_setting($key, [
            'default'           => $field['default'],
            'sanitize_callback' => $field['sanitize'],
        ]);

        $wp_customize->add_control($key, [
            'label'       => $field['label'],
            'description' => $field['description'] ?? '',
            'section'     => 'fresh_consultant_footer',
            'type'        => $field['type'],
        ]);
    }
}
add_action('customize_register', 'fresh_consultant_customize_register');

/**
 * URL halaman berdasarkan slug. Jika halaman belum dibuat,
 * gunakan fallback agar tautan tidak berujung 404.
 */
function fresh_consultant_page_url($slug, $fallback = '') {
    $page = get_page_by_path($slug);

    if ($page && $page->post_status === 'publish') {
        return get_permalink($page);
    }

    return $fallback ?: home_url('/');
}

/**
 * Meta description sederhana untuk SEO dan pembagian tautan.
 */
function fresh_consultant_meta_description() {
    $description = '';

    if (is_front_page()) {
        $description = get_bloginfo('description');
    } elseif (is_singular()) {
        $description = get_the_excerpt();

        if (!$description) {
            $description = wp_trim_words(
                wp_strip_all_tags(get_post_field('post_content', get_the_ID())),
                30
            );
        }
    }

    $description = trim(wp_strip_all_tags($description));

    if ($description === '') {
        return;
    }

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";

    if (is_singular()) {
        echo '<meta property="og:title" content="' . esc_attr(get_the_title()) . '">' . "\n";

        if (has_post_thumbnail()) {
            $image = wp_get_attachment_image_url(get_post_thumbnail_id(), 'large');

            if ($image) {
                echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
            }
        }
    }
}
add_action('wp_head', 'fresh_consultant_meta_description', 1);

/**
 * Ikon SVG sederhana untuk template.
 */
function fresh_consultant_icon($name, $size = 16) {
    $icons = [
        'clock' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="M12 7.5V12l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'pin' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s6-5.3 6-11a6 6 0 10-12 0c0 5.7 6 11 6 11z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>',
        'level' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
        'check' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'phone' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 3.8l2.1-.7c.6-.2 1.2.1 1.5.6l1.5 2.7c.3.5.2 1.1-.2 1.5l-1.2 1.2a14.4 14.4 0 006.6 6.6l1.2-1.2c.4-.4 1-.5 1.5-.2l2.7 1.5c.5.3.8.9.6 1.5l-.7 2.1c-.2.6-.8 1-1.4 1C10.9 20 4 13.1 4 5.2c0-.6.4-1.2 1-1.4z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
        'mail' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.6"/><path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'chevron' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'users' => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.6-3 2.8-4.5 5.5-4.5s4.9 1.5 5.5 4.5M16 5.5a2.6 2.6 0 010 5M17 14.6c2 .4 3.3 1.9 3.7 4.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    ];

    if (!isset($icons[$name])) {
        return '';
    }

    return sprintf($icons[$name], $size);
}

/**
 * Format tanggal dalam Bahasa Indonesia.
 */
function fresh_consultant_format_date($timestamp) {
    if (!$timestamp) {
        return '';
    }

    $months = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $month = (int) date('n', $timestamp);

    return date('j', $timestamp) . ' ' . $months[$month] . ' ' . date('Y', $timestamp);
}

/**
 * Format harga pelatihan.
 */
function fresh_consultant_format_price($price) {
    if ($price === '' || $price === null) {
        return 'Hubungi kami';
    }

    if ((float) $price === 0.0) {
        return 'Gratis';
    }

    return 'Rp ' . number_format((float) $price, 0, ',', '.');
}

/**
 * Default konten halaman detail pelatihan.
 */
function fresh_consultant_training_detail_defaults() {
    return [
        'level'              => 'Menengah',
        'duration'           => '3 Hari',
        'certification_body' => 'KEMNAKER RI',
        'modules'            => [
            [
                'title' => 'Kesehatan dan Keselamatan Kerja',
                'items' => ['Pengenalan K3', 'Peraturan K3', 'Identifikasi Bahaya'],
            ],
            [
                'title' => 'Keselamatan Konstruksi',
                'items' => ['Alat Pelindung Diri', 'Pengendalian Risiko', 'Prosedur Darurat'],
            ],
            [
                'title' => 'Penerapan di Lapangan',
                'items' => ['Inspeksi K3', 'Pelaporan Insiden', 'Budaya Keselamatan'],
            ],
        ],
        'requirements'       => [
            'Minimal usia 18 tahun',
            'Sehat jasmani dan rohani',
            'Memiliki KTP',
            'Membawa fotokopi ijazah terakhir',
        ],
        'facilities'         => [
            'Modul pelatihan',
            'Sertifikat resmi',
            'Makan siang',
            'Coffee break',
            'Training kit',
        ],
        'methods'            => [
            'My Class',
            'Presentasi',
            'Diskusi',
            'Studi Kasus',
            'Praktek',
            'Seminar',
        ],
        'faq'                => [
            [
                'question' => 'Apakah pelatihan ini bersertifikat?',
                'answer'   => 'Ya, peserta akan mendapatkan sertifikat resmi setelah menyelesaikan pelatihan.',
            ],
            [
                'question' => 'Berapa lama proses pendaftaran?',
                'answer'   => 'Pendaftaran akan dikonfirmasi oleh tim kami dalam 1x24 jam kerja.',
            ],
            [
                'question' => 'Apakah bisa mendaftar lebih dari satu peserta?',
                'answer'   => 'Bisa. Isi jumlah peserta pada formulir pendaftaran sesuai kebutuhan perusahaan Anda.',
            ],
        ],
    ];
}

/**
 * Mengambil meta berupa daftar baris.
 */
function fresh_consultant_get_training_meta_lines($post_id, $key) {
    $raw = get_post_meta($post_id, $key, true);

    if (!$raw) {
        return [];
    }

    $lines = preg_split('/\r\n|\r|\n/', $raw);
    $lines = array_map('trim', $lines);

    return array_values(array_filter($lines, function ($line) {
        return $line !== '';
    }));
}

/**
 * Parse modul pelatihan: Judul Modul | Item 1; Item 2; Item 3
 */
function fresh_consultant_get_training_modules($post_id) {
    $lines = fresh_consultant_get_training_meta_lines($post_id, 'training_modules');
    $modules = [];

    foreach ($lines as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        $title = $parts[0] ?? '';

        if ($title === '') {
            continue;
        }

        $items = [];

        if (!empty($parts[1])) {
            $items = array_map('trim', explode(';', $parts[1]));
            $items = array_values(array_filter($items, function ($item) {
                return $item !== '';
            }));
        }

        $modules[] = [
            'title' => $title,
            'items' => $items,
        ];
    }

    return $modules;
}

/**
 * Parse FAQ: Pertanyaan | Jawaban
 */
function fresh_consultant_get_training_faq($post_id) {
    $lines = fresh_consultant_get_training_meta_lines($post_id, 'training_faq');
    $faq = [];

    foreach ($lines as $line) {
        $parts = array_map('trim', explode('|', $line, 2));

        if (empty($parts[0])) {
            continue;
        }

        $faq[] = [
            'question' => $parts[0],
            'answer'   => $parts[1] ?? '',
        ];
    }

    return $faq;
}

/**
 * Mengambil baris jadwal pelatihan mentah.
 * Mendukung format baru (array) dan format lama (teks pipe).
 */
function fresh_consultant_get_training_schedule_rows($post_id) {
    $raw = get_post_meta($post_id, 'training_schedule', true);
    $rows = [];

    if (is_array($raw)) {
        foreach ($raw as $row) {
            if (!is_array($row)) {
                continue;
            }

            $date     = sanitize_text_field($row['date'] ?? '');
            $location = sanitize_text_field($row['location'] ?? '');
            $price    = $row['price'] ?? '';

            if ($date === '' && $location === '') {
                continue;
            }

            $rows[] = [
                'date'     => $date,
                'location' => $location,
                'price'    => $price,
            ];
        }

        return $rows;
    }

    if (!is_string($raw) || trim($raw) === '') {
        return $rows;
    }

    $lines = preg_split('/\r\n|\r|\n/', $raw);

    foreach ($lines as $line) {
        $parts = array_map('trim', explode('|', $line));

        if (empty($parts[0])) {
            continue;
        }

        $rows[] = [
            'date'     => $parts[0],
            'location' => $parts[1] ?? '',
            'price'    => $parts[2] ?? '',
        ];
    }

    return $rows;
}

/**
 * Daftar jadwal pelatihan yang sudah diformat dan diurutkan.
 */
function fresh_consultant_get_training_schedule($post_id) {
    $rows = fresh_consultant_get_training_schedule_rows($post_id);
    $schedule = [];

    foreach ($rows as $row) {
        $timestamp = $row['date'] !== '' ? strtotime($row['date']) : 0;

        $schedule[] = [
            'date'      => $timestamp
                ? fresh_consultant_format_date($timestamp)
                : ($row['date'] ?: 'Jadwal menyusul'),
            'date_raw'  => $row['date'],
            'timestamp' => $timestamp ?: 0,
            'location'  => $row['location'],
            'price'     => $row['price'] !== ''
                ? fresh_consultant_format_price($row['price'])
                : 'Hubungi kami',
            'price_raw' => $row['price'],
        ];
    }

    usort($schedule, function ($a, $b) {
        if (!$a['timestamp'] && !$b['timestamp']) {
            return 0;
        }

        if (!$a['timestamp']) {
            return 1;
        }

        if (!$b['timestamp']) {
            return -1;
        }

        return $a['timestamp'] <=> $b['timestamp'];
    });

    return $schedule;
}

/**
 * Jadwal terdekat untuk kartu katalog dan ringkasan detail.
 * Jika semua jadwal sudah lewat, gunakan jadwal terakhir.
 */
function fresh_consultant_get_training_next_schedule($post_id) {
    $rows = fresh_consultant_get_training_schedule($post_id);

    if ($rows) {
        $today = strtotime(current_time('Y-m-d'));

        foreach ($rows as $row) {
            if ($row['timestamp'] && $row['timestamp'] >= $today) {
                return $row;
            }
        }

        $last_dated = null;

        foreach ($rows as $row) {
            if ($row['timestamp']) {
                $last_dated = $row;
            }
        }

        return $last_dated ?: $rows[0];
    }

    // Kompatibilitas data lama yang belum memakai jadwal berulang.
    $date     = get_post_meta($post_id, 'training_date', true);
    $location = get_post_meta($post_id, 'training_location', true);
    $price    = get_post_meta($post_id, 'training_price', true);

    if ($date === '' && $location === '' && $price === '') {
        return null;
    }

    $timestamp = $date !== '' ? strtotime($date) : 0;

    return [
        'date'      => $timestamp
            ? fresh_consultant_format_date($timestamp)
            : ($date ?: 'Jadwal menyusul'),
        'date_raw'  => $date,
        'timestamp' => $timestamp ?: 0,
        'location'  => $location,
        'price'     => fresh_consultant_format_price($price),
        'price_raw' => $price,
    ];
}

/**
 * Kartu pelatihan yang dipakai di katalog dan halaman terkait.
 */
function fresh_consultant_render_training_card($post_id = null) {
    $post_id = $post_id ?: get_the_ID();

    if (!$post_id) {
        return;
    }

    $next_schedule     = fresh_consultant_get_training_next_schedule($post_id);
    $training_date     = $next_schedule['date'] ?? '';
    $training_location = $next_schedule['location'] ?? '';
    $training_category = get_post_meta($post_id, 'training_category', true) ?: 'K3 & Safety';
    $training_method   = get_post_meta($post_id, 'training_method', true) ?: 'Online';
    $permalink         = get_permalink($post_id);
    $title             = get_the_title($post_id);
    ?>
    <article class="catalog-card">
        <a class="catalog-card-image" href="<?php echo esc_url($permalink); ?>" tabindex="-1" aria-hidden="true">
            <?php if (has_post_thumbnail($post_id)) : ?>
                <?php
                echo get_the_post_thumbnail(
                    $post_id,
                    'medium',
                    [
                        'loading' => 'lazy',
                        'alt'     => '',
                    ]
                );
                ?>
            <?php else : ?>
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-k3.jpg')); ?>"
                    alt=""
                    loading="lazy"
                >
            <?php endif; ?>

            <span class="catalog-badge"><?php echo esc_html($training_method); ?></span>
        </a>

        <div class="catalog-card-body">
            <h3 class="catalog-card-title">
                <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
            </h3>

            <p class="catalog-card-meta">
                <span><?php echo esc_html($training_category); ?></span>
                <?php if ($training_location) : ?>
                    <span class="catalog-meta-sep">|</span>
                    <span><?php echo esc_html($training_location); ?></span>
                <?php endif; ?>
            </p>

            <p class="catalog-card-date">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M3.5 9.5h17M8 3.5v3M16 3.5v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <span>
                    <?php echo $training_date
                        ? esc_html($training_date)
                        : 'Jadwal menyusul'; ?>
                </span>
            </p>
        </div>
    </article>
    <?php
}

/* =========================================================
   KATALOG PELATIHAN (FRONT PAGE)
   ========================================================= */

/**
 * Nilai default meta pelatihan. Digunakan agar data lama yang
 * belum memiliki meta baru tetap tampil dan bisa difilter.
 */
function fresh_consultant_training_defaults() {
    return [
        'training_category'      => 'K3 & Safety',
        'training_method'        => 'Online',
        'training_certification' => 'Sertifikasi',
    ];
}

/**
 * Mengambil seluruh filter katalog dari URL.
 */
function fresh_consultant_get_catalog_filters() {
    $allowed_sorting = ['terbaru', 'terlama', 'jadwal', 'nama'];

    $urutkan = isset($_GET['urutkan'])
        ? sanitize_key(wp_unslash($_GET['urutkan']))
        : 'terbaru';

    if (!in_array($urutkan, $allowed_sorting, true)) {
        $urutkan = 'terbaru';
    }

    return [
        'keyword'     => isset($_GET['keyword'])
            ? sanitize_text_field(wp_unslash($_GET['keyword']))
            : '',
        'kategori'    => isset($_GET['kategori'])
            ? sanitize_text_field(wp_unslash($_GET['kategori']))
            : '',
        'metode'      => isset($_GET['metode'])
            ? sanitize_text_field(wp_unslash($_GET['metode']))
            : '',
        'sertifikasi' => isset($_GET['sertifikasi'])
            ? sanitize_text_field(wp_unslash($_GET['sertifikasi']))
            : '',
        'lokasi'      => isset($_GET['lokasi'])
            ? sanitize_text_field(wp_unslash($_GET['lokasi']))
            : '',
        'urutkan'     => $urutkan,
    ];
}

/**
 * Opsi dropdown filter yang diambil dari data pelatihan.
 */
function fresh_consultant_get_catalog_filter_options() {
    $defaults = fresh_consultant_training_defaults();

    $training_ids = get_posts([
        'post_type'        => 'pelatihan',
        'post_status'      => 'publish',
        'posts_per_page'   => -1,
        'fields'           => 'ids',
        'no_found_rows'    => true,
        'suppress_filters' => false,
    ]);

    $kategori = [$defaults['training_category']];
    $metode   = ['Online', 'Offline', 'Hybrid'];
    $lokasi   = [];

    foreach ($training_ids as $training_id) {
        $category = get_post_meta($training_id, 'training_category', true);
        $method   = get_post_meta($training_id, 'training_method', true);
        $location = get_post_meta($training_id, 'training_location', true);

        if ($category) {
            $kategori[] = $category;
        }

        if ($method) {
            $metode[] = $method;
        }

        if ($location) {
            $lokasi[] = $location;
        }
    }

    $kategori = array_values(array_unique($kategori));
    $metode   = array_values(array_unique($metode));
    $lokasi   = array_values(array_unique($lokasi));

    sort($kategori);
    sort($metode);
    sort($lokasi);

    return [
        'kategori'    => $kategori,
        'metode'      => $metode,
        'lokasi'      => $lokasi,
        'sertifikasi' => ['Sertifikasi', 'Non Sertifikasi'],
    ];
}

/**
 * Membuat klausa meta_query dengan dukungan nilai default
 * untuk data lama yang belum memiliki meta terkait.
 */
function fresh_consultant_meta_clause($key, $value, $default) {
    if ($value === $default) {
        return [
            'relation' => 'OR',
            [
                'key'     => $key,
                'value'   => $value,
                'compare' => '=',
            ],
            [
                'key'     => $key,
                'compare' => 'NOT EXISTS',
            ],
        ];
    }

    return [
        'key'     => $key,
        'value'   => $value,
        'compare' => '=',
    ];
}

/**
 * Query pelatihan untuk satu section katalog.
 *
 * @param string $certification Sertifikasi|Non Sertifikasi
 * @param array  $filters       Filter aktif.
 * @param int    $paged         Halaman saat ini.
 */
function fresh_consultant_get_catalog_query($certification, $filters, $paged = 1) {
    $args = [
        'post_type'           => 'pelatihan',
        'post_status'         => 'publish',
        'posts_per_page'      => 12,
        'paged'               => max(1, (int) $paged),
        'ignore_sticky_posts' => true,
    ];

    switch ($filters['urutkan']) {
        case 'terlama':
            $args['orderby'] = 'date';
            $args['order']   = 'ASC';
            break;

        case 'jadwal':
            $args['meta_key'] = 'training_date';
            $args['orderby']  = 'meta_value';
            $args['order']    = 'ASC';
            break;

        case 'nama':
            $args['orderby'] = 'title';
            $args['order']   = 'ASC';
            break;

        default:
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;
    }

    if ($filters['keyword'] !== '') {
        $args['s'] = $filters['keyword'];
    }

    $meta_query = [];

    if ($certification === 'Non Sertifikasi') {
        $meta_query[] = [
            'key'     => 'training_certification',
            'value'   => 'Non Sertifikasi',
            'compare' => '=',
        ];
    } else {
        $meta_query[] = [
            'relation' => 'OR',
            [
                'key'     => 'training_certification',
                'value'   => 'Sertifikasi',
                'compare' => '=',
            ],
            [
                'key'     => 'training_certification',
                'compare' => 'NOT EXISTS',
            ],
        ];
    }

    if ($filters['sertifikasi'] !== '') {
        $meta_query[] = fresh_consultant_meta_clause(
            'training_certification',
            $filters['sertifikasi'],
            'Sertifikasi'
        );
    }

    if ($filters['kategori'] !== '') {
        $meta_query[] = fresh_consultant_meta_clause(
            'training_category',
            $filters['kategori'],
            'K3 & Safety'
        );
    }

    if ($filters['metode'] !== '') {
        $meta_query[] = fresh_consultant_meta_clause(
            'training_method',
            $filters['metode'],
            'Online'
        );
    }

    if ($filters['lokasi'] !== '') {
        $meta_query[] = [
            'key'     => 'training_location',
            'value'   => $filters['lokasi'],
            'compare' => 'LIKE',
        ];
    }

    if ($meta_query) {
        $args['meta_query'] = $meta_query;
    }

    return new WP_Query($args);
}

/**
 * URL halaman katalog dengan mempertahankan filter aktif.
 */
function fresh_consultant_catalog_page_url($page, $paged_key, $anchor, $filters) {
    $base_args = [];

    foreach (['keyword', 'kategori', 'metode', 'sertifikasi', 'lokasi'] as $key) {
        if (!empty($filters[$key])) {
            $base_args[$key] = urlencode($filters[$key]);
        }
    }

    if (!empty($filters['urutkan']) && $filters['urutkan'] !== 'terbaru') {
        $base_args['urutkan'] = urlencode($filters['urutkan']);
    }

    if ($page > 1) {
        $base_args[$paged_key] = $page;
    }

    return add_query_arg($base_args, home_url('/')) . '#' . $anchor;
}

/**
 * Menampilkan navigasi halaman katalog.
 */
function fresh_consultant_catalog_pagination($query, $current_page, $paged_key, $anchor, $filters) {
    $total_pages = (int) $query->max_num_pages;

    if ($total_pages < 2) {
        return '';
    }

    $current_page = min(max(1, (int) $current_page), $total_pages);

    // Susun nomor halaman dengan ellipsis bila terlalu banyak.
    $pages = [];

    if ($total_pages <= 7) {
        $pages = range(1, $total_pages);
    } else {
        $pages[] = 1;

        if ($current_page > 3) {
            $pages[] = '...';
        }

        $start = max(2, $current_page - 1);
        $end   = min($total_pages - 1, $current_page + 1);

        if ($current_page <= 3) {
            $start = 2;
            $end   = 4;
        }

        if ($current_page >= $total_pages - 2) {
            $start = $total_pages - 3;
            $end   = $total_pages - 1;
        }

        for ($i = $start; $i <= $end; $i++) {
            $pages[] = $i;
        }

        if ($current_page < $total_pages - 2) {
            $pages[] = '...';
        }

        $pages[] = $total_pages;
    }

    ob_start();
    ?>
    <nav class="catalog-pagination" aria-label="Navigasi halaman">
        <?php if ($current_page > 1) : ?>
            <a class="page-arrow" href="<?php echo esc_url(fresh_consultant_catalog_page_url($current_page - 1, $paged_key, $anchor, $filters)); ?>" aria-label="Halaman sebelumnya">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        <?php else : ?>
            <span class="page-arrow is-disabled" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        <?php endif; ?>

        <?php foreach ($pages as $page) : ?>
            <?php if ($page === '...') : ?>
                <span class="page-ellipsis">…</span>
            <?php else : ?>
                <a
                    class="page-number<?php echo ((int) $page === $current_page) ? ' is-active' : ''; ?>"
                    href="<?php echo esc_url(fresh_consultant_catalog_page_url((int) $page, $paged_key, $anchor, $filters)); ?>"
                    <?php echo ((int) $page === $current_page) ? 'aria-current="page"' : ''; ?>
                ><?php echo esc_html($page); ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($current_page < $total_pages) : ?>
            <a class="page-arrow" href="<?php echo esc_url(fresh_consultant_catalog_page_url($current_page + 1, $paged_key, $anchor, $filters)); ?>" aria-label="Halaman berikutnya">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        <?php else : ?>
            <span class="page-arrow is-disabled" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        <?php endif; ?>
    </nav>
    <?php
    return ob_get_clean();
}

/* =========================================================
   AJAX: Filter & Pagination Katalog (tanpa reload halaman)
   ========================================================= */

/**
 * Mengembalikan HTML grid + pagination satu section katalog.
 * Dipanggil via admin-ajax dari front-page.
 */
function fresh_consultant_ajax_catalog() {
    check_ajax_referer('fresh_consultant_catalog', 'nonce');

    $certification = isset($_POST['certification'])
        ? sanitize_text_field(wp_unslash($_POST['certification']))
        : 'Sertifikasi';

    $paged_key = isset($_POST['paged_key'])
        ? sanitize_key(wp_unslash($_POST['paged_key']))
        : 'paged_sertifikasi';

    $anchor = isset($_POST['anchor'])
        ? sanitize_key(wp_unslash($_POST['anchor']))
        : 'sertifikasi';

    $paged = isset($_POST['paged'])
        ? max(1, absint(wp_unslash($_POST['paged'])))
        : 1;

    // Bangun array filters dari POST
    $allowed_sorting = ['terbaru', 'terlama', 'jadwal', 'nama'];
    $urutkan = isset($_POST['urutkan'])
        ? sanitize_key(wp_unslash($_POST['urutkan']))
        : 'terbaru';

    if (!in_array($urutkan, $allowed_sorting, true)) {
        $urutkan = 'terbaru';
    }

    $filters = [
        'keyword'     => isset($_POST['keyword'])
            ? sanitize_text_field(wp_unslash($_POST['keyword']))
            : '',
        'kategori'    => isset($_POST['kategori'])
            ? sanitize_text_field(wp_unslash($_POST['kategori']))
            : '',
        'metode'      => isset($_POST['metode'])
            ? sanitize_text_field(wp_unslash($_POST['metode']))
            : '',
        'sertifikasi' => isset($_POST['sertifikasi'])
            ? sanitize_text_field(wp_unslash($_POST['sertifikasi']))
            : '',
        'lokasi'      => isset($_POST['lokasi'])
            ? sanitize_text_field(wp_unslash($_POST['lokasi']))
            : '',
        'urutkan'     => $urutkan,
    ];

    $catalog_query = fresh_consultant_get_catalog_query(
        $certification,
        $filters,
        $paged
    );

    ob_start();

    $has_posts = $catalog_query->have_posts();

    if ($has_posts) {
        echo '<div class="catalog-grid">';
        while ($catalog_query->have_posts()) {
            $catalog_query->the_post();
            fresh_consultant_render_training_card(get_the_ID());
        }
        echo '</div>';

        echo fresh_consultant_catalog_pagination(
            $catalog_query,
            $paged,
            $paged_key,
            $anchor,
            $filters
        );
    } else {
        $label = $certification === 'Non Sertifikasi' ? 'non sertifikasi' : 'sertifikasi';
        echo '<p class="catalog-empty">Tidak ada pelatihan ' . esc_html($label) . ' yang sesuai dengan pencarian Anda.</p>';
    }

    wp_reset_postdata();

    wp_send_json_success([
        'html'      => ob_get_clean(),
        'has_posts' => $has_posts,
    ]);
}

add_action('wp_ajax_fresh_consultant_ajax_catalog',        'fresh_consultant_ajax_catalog');
add_action('wp_ajax_nopriv_fresh_consultant_ajax_catalog', 'fresh_consultant_ajax_catalog');


function fresh_consultant_seeder_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $sertifikasi_data = [
        [ 'title' => 'Ahli K3 Umum',                    'category' => 'K3 & Safety',  'method' => 'Online',  'location' => 'Yogyakarta', 'price' => 3500000, 'quota' => 30 ],
        [ 'title' => 'Ahli K3 Konstruksi',               'category' => 'Konstruksi',   'method' => 'Offline', 'location' => 'Jakarta',    'price' => 4200000, 'quota' => 25 ],
        [ 'title' => 'Teknisi K3 Listrik',               'category' => 'K3 & Safety',  'method' => 'Online',  'location' => 'Bandung',    'price' => 2800000, 'quota' => 20 ],
        [ 'title' => 'Ahli K3 Kebakaran Tingkat Dasar',  'category' => 'Kebakaran',    'method' => 'Offline', 'location' => 'Surabaya',   'price' => 3200000, 'quota' => 35 ],
        [ 'title' => 'Ahli K3 Kebakaran Tingkat Madya',  'category' => 'Kebakaran',    'method' => 'Hybrid',  'location' => 'Yogyakarta', 'price' => 3800000, 'quota' => 20 ],
        [ 'title' => 'Operator Alat Angkat & Angkut',    'category' => 'Konstruksi',   'method' => 'Offline', 'location' => 'Medan',      'price' => 2500000, 'quota' => 15 ],
        [ 'title' => 'Pengawas K3 Scaffolding',          'category' => 'Konstruksi',   'method' => 'Offline', 'location' => 'Jakarta',    'price' => 3600000, 'quota' => 20 ],
        [ 'title' => 'Ahli Keselamatan Radiasi',         'category' => 'K3 & Safety',  'method' => 'Online',  'location' => 'Bandung',    'price' => 5000000, 'quota' => 15 ],
        [ 'title' => 'Teknisi K3 Pesawat Uap',           'category' => 'K3 & Safety',  'method' => 'Offline', 'location' => 'Yogyakarta', 'price' => 3100000, 'quota' => 25 ],
        [ 'title' => 'Ahli Muda K3 Konstruksi',          'category' => 'Konstruksi',   'method' => 'Online',  'location' => 'Surabaya',   'price' => 2900000, 'quota' => 30 ],
        [ 'title' => 'Ahli Madya K3 Konstruksi',         'category' => 'Konstruksi',   'method' => 'Hybrid',  'location' => 'Jakarta',    'price' => 4500000, 'quota' => 20 ],
        [ 'title' => 'Ahli Utama K3 Konstruksi',         'category' => 'Konstruksi',   'method' => 'Offline', 'location' => 'Bandung',    'price' => 6000000, 'quota' => 10 ],
        [ 'title' => 'Operator Boiler Kelas 1',          'category' => 'K3 & Safety',  'method' => 'Offline', 'location' => 'Yogyakarta', 'price' => 2700000, 'quota' => 20 ],
        [ 'title' => 'Pengawas Pekerjaan di Ketinggian', 'category' => 'Konstruksi',   'method' => 'Online',  'location' => 'Medan',      'price' => 3300000, 'quota' => 25 ],
        [ 'title' => 'Ahli K3 Minyak dan Gas',           'category' => 'K3 & Safety',  'method' => 'Offline', 'location' => 'Jakarta',    'price' => 5500000, 'quota' => 15 ],
    ];

    $non_sertifikasi_data = [
        [ 'title' => 'Pelatihan Dasar K3',                   'category' => 'K3 & Safety', 'method' => 'Online',  'location' => 'Yogyakarta', 'price' => 500000,  'quota' => 50 ],
        [ 'title' => 'Pengenalan Alat Pelindung Diri',       'category' => 'K3 & Safety', 'method' => 'Online',  'location' => 'Bandung',    'price' => 350000,  'quota' => 60 ],
        [ 'title' => 'First Aid & P3K',                      'category' => 'K3 & Safety', 'method' => 'Offline', 'location' => 'Jakarta',    'price' => 750000,  'quota' => 40 ],
        [ 'title' => 'Evakuasi dan Tanggap Darurat',         'category' => 'Kebakaran',   'method' => 'Offline', 'location' => 'Surabaya',   'price' => 600000,  'quota' => 45 ],
        [ 'title' => 'Housekeeping & 5R',                    'category' => 'K3 & Safety', 'method' => 'Online',  'location' => 'Yogyakarta', 'price' => 400000,  'quota' => 55 ],
        [ 'title' => 'Identifikasi Bahaya di Tempat Kerja',  'category' => 'K3 & Safety', 'method' => 'Hybrid',  'location' => 'Bandung',    'price' => 550000,  'quota' => 40 ],
        [ 'title' => 'Keselamatan Kerja Ketinggian Dasar',   'category' => 'Konstruksi',  'method' => 'Offline', 'location' => 'Jakarta',    'price' => 800000,  'quota' => 30 ],
        [ 'title' => 'Safety Induction Konstruksi',          'category' => 'Konstruksi',  'method' => 'Online',  'location' => 'Medan',      'price' => 300000,  'quota' => 70 ],
        [ 'title' => 'Pengelolaan Limbah B3',                'category' => 'Lingkungan',  'method' => 'Online',  'location' => 'Yogyakarta', 'price' => 450000,  'quota' => 50 ],
        [ 'title' => 'Manajemen Risiko K3',                  'category' => 'K3 & Safety', 'method' => 'Hybrid',  'location' => 'Surabaya',   'price' => 700000,  'quota' => 35 ],
        [ 'title' => 'Fire Safety Awareness',                'category' => 'Kebakaran',   'method' => 'Offline', 'location' => 'Jakarta',    'price' => 650000,  'quota' => 40 ],
        [ 'title' => 'Ergonomi di Tempat Kerja',             'category' => 'K3 & Safety', 'method' => 'Online',  'location' => 'Bandung',    'price' => 400000,  'quota' => 60 ],
        [ 'title' => 'Komunikasi K3 yang Efektif',           'category' => 'K3 & Safety', 'method' => 'Online',  'location' => 'Yogyakarta', 'price' => 350000,  'quota' => 65 ],
        [ 'title' => 'Investigasi Kecelakaan Kerja',         'category' => 'K3 & Safety', 'method' => 'Hybrid',  'location' => 'Jakarta',    'price' => 850000,  'quota' => 30 ],
        [ 'title' => 'Audit Internal SMK3',                  'category' => 'Manajemen',   'method' => 'Offline', 'location' => 'Surabaya',   'price' => 900000,  'quota' => 25 ],
    ];

    // Proses aksi
    $message = '';

    if ( isset( $_POST['fc_seeder_action'] ) && check_admin_referer( 'fc_seeder_nonce' ) ) {

        if ( $_POST['fc_seeder_action'] === 'buat' ) {
            $created = 0;
            $skipped = 0;
            $week    = 1;

            $all_data = [
                'Sertifikasi'     => $sertifikasi_data,
                'Non Sertifikasi' => $non_sertifikasi_data,
            ];

            foreach ( $all_data as $cert => $items ) {
                $week = 1;
                foreach ( $items as $item ) {
                    $existing = get_posts( [
                        'post_type'      => 'pelatihan',
                        'post_status'    => 'any',
                        'posts_per_page' => 1,
                        'title'          => $item['title'],
                        'fields'         => 'ids',
                    ] );

                    if ( $existing ) {
                        $skipped++;
                        $week += 2;
                        continue;
                    }

                    $post_id = wp_insert_post( [
                        'post_type'    => 'pelatihan',
                        'post_status'  => 'publish',
                        'post_title'   => $item['title'],
                        'post_excerpt' => 'Program pelatihan ' . $item['title'] . ' dirancang untuk meningkatkan kompetensi di bidang ' . $item['category'] . '.',
                    ] );

                    if ( ! is_wp_error( $post_id ) ) {
                        update_post_meta( $post_id, 'training_certification', $cert );
                        update_post_meta( $post_id, 'training_category',      $item['category'] );
                        update_post_meta( $post_id, 'training_method',        $item['method'] );
                        update_post_meta( $post_id, 'training_location',      $item['location'] );
                        update_post_meta( $post_id, 'training_price',         $item['price'] );
                        update_post_meta( $post_id, 'training_quota',         $item['quota'] );
                        update_post_meta( $post_id, 'training_date',          date( 'Y-m-d', strtotime( '+' . $week . ' weeks' ) ) );
                        update_post_meta( $post_id, '_is_dummy',              '1' );
                        $created++;
                    } else {
                        $skipped++;
                    }

                    $week += 2;
                }
            }

            $message = "<div class='notice notice-success'><p>✓ <strong>{$created}</strong> data dummy berhasil dibuat. {$skipped} dilewati (sudah ada).</p></div>";

        } elseif ( $_POST['fc_seeder_action'] === 'hapus' ) {
            $ids = get_posts( [
                'post_type'      => 'pelatihan',
                'post_status'    => 'any',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'meta_query'     => [ [ 'key' => '_is_dummy', 'value' => '1' ] ],
            ] );

            foreach ( $ids as $id ) {
                wp_delete_post( $id, true );
            }

            $message = "<div class='notice notice-success'><p>✓ <strong>" . count( $ids ) . "</strong> data dummy berhasil dihapus.</p></div>";
        }
    }

    // ── Hitung data saat ini ──────────────────────────────────
    $count_s = wp_count_posts( 'pelatihan' );
    $dummy_ids = get_posts( [
        'post_type'      => 'pelatihan',
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'meta_query'     => [ [ 'key' => '_is_dummy', 'value' => '1' ] ],
    ] );

    ?>
    <div class="wrap">
        <h1>Dummy Seeder – Data Pelatihan</h1>

        <?php echo $message; ?>

        <table class="widefat" style="max-width:500px;margin:20px 0;">
            <tr><th>Total post pelatihan (publish)</th><td><?php echo esc_html( $count_s->publish ); ?></td></tr>
            <tr><th>Data dummy saat ini</th><td><?php echo count( $dummy_ids ); ?></td></tr>
            <tr><th>Pagination aktif mulai</th><td>13 post per section (12/halaman)</td></tr>
        </table>

        <form method="post" style="display:inline-block;margin-right:12px;">
            <?php wp_nonce_field( 'fc_seeder_nonce' ); ?>
            <input type="hidden" name="fc_seeder_action" value="buat">
            <button type="submit" class="button button-primary button-large">
                ▶ Buat 30 Data Dummy
            </button>
        </form>

        <form method="post" style="display:inline-block;" onsubmit="return confirm('Hapus semua data dummy?')">
            <?php wp_nonce_field( 'fc_seeder_nonce' ); ?>
            <input type="hidden" name="fc_seeder_action" value="hapus">
            <button type="submit" class="button button-large" style="color:#dc2626;border-color:#dc2626;">
                ✕ Hapus Semua Dummy
            </button>
        </form>

        <p style="margin-top:20px;">
            <a href="<?php echo esc_url( home_url('/') ); ?>" target="_blank" class="button">
                Lihat Front Page →
            </a>
        </p>
    </div>
    <?php
}
