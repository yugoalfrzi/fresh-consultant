<?php

function fresh_consultant_register_post_types() {

    $labels = [
        'name'               => 'Pelatihan',
        'singular_name'      => 'Pelatihan',
        'menu_name'          => 'Data Pelatihan',
        'add_new'            => 'Tambah Pelatihan',
        'add_new_item'       => 'Tambah Pelatihan Baru',
        'edit_item'          => 'Edit Pelatihan',
        'new_item'           => 'Pelatihan Baru',
        'view_item'          => 'Lihat Pelatihan',
        'search_items'       => 'Cari Pelatihan',
        'not_found'          => 'Pelatihan tidak ditemukan',
        'not_found_in_trash' => 'Tidak ada pelatihan di sampah',
    ];

    register_post_type('pelatihan', [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'rewrite'            => [
            'slug' => 'pelatihan'
        ],
        'supports'           => [
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ],
        'show_in_rest'       => true,
    ]);

    register_post_type('pendaftaran', [
        'labels' => [
            'name' => 'Pendaftaran',
            'singular_name' => 'Data Pendaftaran',
            'menu_name' => 'Data Pendaftaran',
            'add_new_item' => 'Tambah Pendaftaran',
            'edit_item' => 'Lihat Pendaftaran',
            'search_items' => 'Cari Pendaftaran',
            'not_found' => 'Data pendaftaran belum tersedia',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-clipboard',
        'supports' => ['title'],
    ]);

}

add_action('init','fresh_consultant_register_post_types');


/**
 * Menampilkan detail pendaftaran di halaman admin.
 */
function fresh_consultant_registration_details() {
    add_meta_box(
        'fresh_consultant_registration_info',
        'Informasi Pendaftaran',
        'fresh_consultant_render_registration_details',
        'pendaftaran',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fresh_consultant_registration_details');

function fresh_consultant_render_registration_details($post) {

    $training_id = get_post_meta($post->ID, 'training_id', true);
    $training = get_the_title($training_id);

    $status = get_post_meta($post->ID, 'registration_status', true);

    if (!$status) {
        $status = 'Menunggu';
    }

    $fields = [
        'Program Pelatihan' => $training ?: '-',
        'Jumlah Peserta' => get_post_meta($post->ID, 'participant_count', true),
        'Nama Perusahaan' => get_post_meta($post->ID, 'company', true),
        'Nama Penanggung Jawab' => get_post_meta($post->ID, 'contact_name', true),
        'Email' => get_post_meta($post->ID, 'contact_email', true),
        'Nomor Telepon' => get_post_meta($post->ID, 'contact_phone', true),
    ];
    ?>

    <table class="widefat striped">
        <tbody>
            <?php foreach ($fields as $label => $value) : ?>
                <tr>
                    <th style="width: 220px;">
                        <?php echo esc_html($label); ?>
                    </th>
                    <td><?php echo esc_html($value ?: '-'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>

    <h3>Status Pendaftaran</h3>
    <select name="registration_status" style="min-width: 220px;">
        <option value="Menunggu" <?php selected($status, 'Menunggu'); ?>>Menunggu</option>
        <option value="Diproses" <?php selected($status, 'Diproses'); ?>>Diproses</option>
        <option value="Diterima" <?php selected($status, 'Diterima'); ?>>Diterima</option>
        <option value="Ditolak" <?php selected($status, 'Ditolak'); ?>>Ditolak</option>
    </select>

    <?php
    wp_nonce_field('fresh_consultant_save_status', 'registration_status_nonce');
}

function fresh_consultant_save_registration_status($post_id) {

    if (!isset($_POST['registration_status_nonce']) ||!wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['registration_status_nonce'])),
            'fresh_consultant_save_status'
        )
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (get_post_type($post_id) !== 'pendaftaran') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $allowed_statuses = ['Menunggu', 'Diproses', 'Diterima', 'Ditolak'];

    $status = isset($_POST['registration_status'])
        ? sanitize_text_field(wp_unslash($_POST['registration_status']))
        : '';

    if (in_array($status, $allowed_statuses, true)) {
        update_post_meta($post_id, 'registration_status', $status);
    }
}
add_action('save_post_pendaftaran', 'fresh_consultant_save_registration_status');


// Menambahkan kolom status pada daftar pendaftaran.
function fresh_consultant_registration_columns($columns) {

    $new_columns = [];

    if (isset($columns['cb'])) {
        $new_columns['cb'] = $columns['cb'];
    }

    $new_columns['title'] = 'Pendaftaran';
    $new_columns['training'] = 'Program Pelatihan';
    $new_columns['company'] = 'Nama Perusahaan';
    $new_columns['participants'] = 'Jumlah Peserta';
    $new_columns['email'] = 'Email';
    $new_columns['registration_status'] = 'Status Pendaftaran';

    if (isset($columns['date'])) {
        $new_columns['date'] = $columns['date'];
    }

    return $new_columns;
}
add_filter('manage_pendaftaran_posts_columns','fresh_consultant_registration_columns');


// Menampilkan isi kolom status.
function fresh_consultant_registration_column_content($column, $post_id) {

    switch ($column) {
        case 'training':
            $training_id = get_post_meta($post_id, 'training_id', true);
            echo esc_html(get_the_title($training_id) ?: '-');
        break;

        case 'company':
            echo esc_html(get_post_meta($post_id, 'company', true) ?: '-');
        break;

        case 'participants':
            echo esc_html(get_post_meta($post_id, 'participant_count', true) ?: '-');
        break;

        case 'email':
            echo esc_html(get_post_meta($post_id, 'contact_email', true) ?: '-');
        break;

        case 'registration_status':
            $status = get_post_meta($post_id, 'registration_status', true);
            if (!$status) {
                $status = 'Menunggu';
            }

            $colors = [
                'Menunggu' => '#d97706',
                'Diproses' => '#2563eb',
                'Diterima' => '#15803d',
                'Ditolak' => '#dc2626',
            ];

            $color = $colors[$status] ?? '#64748b';

            printf(
                '<span style="display:inline-block; padding:5px 10px; border-radius:20px; background-color:%1$s; color:#ffffff; font-size:12px; font-weight:600; line-height:1.5;">%2$s</span>',
                esc_attr($color),
                esc_html($status)
            );
        break;
    }
}
add_action('manage_pendaftaran_posts_custom_column','fresh_consultant_registration_column_content',10,2);

/** menambahkan fitur filter berdasarkan status */
function fresh_consultant_registration_status_filter() {
    global $typenow;

    if ($typenow !== 'pendaftaran') {
        return;
    }

    $selected = isset($_GET['registration_status_filter']) 
        ? sanitize_text_field(wp_unslash($_GET['registration_status_filter'])) 
        : '';

    ?>
    <Select name="registration_status_filter">
        <option value="">Semua Status</option>
        <option value="Menunggu" <?php selected($selected, 'Menunggu'); ?>>Menunggu</option>
        <option value="Diproses" <?php selected($selected, 'Diproses'); ?>>Diproses</option>
        <option value="Diterima" <?php selected($selected, 'Diterima'); ?>>Diterima</option>
        <option value="Ditolak" <?php selected($selected, 'Ditolak'); ?>>Ditolak</option>
    </Select>
    <?php

}
add_action('restrict_manage_posts', 'fresh_consultant_registration_status_filter');

/** filter status pada query dashboard */
function fresh_consultant_registration_query($query) {
    global $pagenow;
    if(
        !is_admin() ||
        $pagenow !== 'edit.php' ||
        ! $query->is_main_query() ||
        $query->get('post_type') !== 'pendaftaran'
    ) {
        return;
    }

    if (empty($_GET['registration_status_filter'])) {
        return;
    }

    $status = sanitize_text_field(wp_unslash($_GET['registration_status_filter']));

    $allowed = ['Menunggu', 'Diproses', 'Diterima', 'Ditolak'];

    if (!in_array($status, $allowed, true)) {
        return;
    }

    $meta_query = $query->get('meta_query') ?: [];
    $meta_query[] = [
        'key' => 'registration_status',
        'value' => $status,
        'compare' => '=',
    ];
    $query->set('meta_query', $meta_query);
}
add_action('pre_get_posts', 'fresh_consultant_registration_query');

/* menampilkan statistik pendaftaran di dashboard */
function fresh_consultant_registration_statistics($which) {
    global $typenow;

    if ($typenow !== 'pendaftaran') {
        return;
    }

    $registration_ids = get_posts([
        'post_type' => 'pendaftaran',
        'post_status' => 'any',
        'posts_per_page' => -1,
        'fields' => 'ids',
    ]);

    $total = count($registration_ids);
    $count = [
        'Menunggu' => 0,
        'Diproses' => 0,
        'Diterima' => 0,
        'Ditolak' => 0,
    ];

    foreach ($registration_ids as $id) {
        $status = get_post_meta($id, 'registration_status', true);
        if (!$status) {
            $status = 'Menunggu';
        }

        if (isset($count[$status])) {
            $count[$status]++;
        }
    }

    ?>
    <div class="fc-registration-dashboard">
        <div class="fc-stat-card">
            <span>Total Pendaftaran</span>
            <strong><?php echo esc_html($total); ?></strong>
            <small>Seluruh pendaftaran</small>
        </div>

        <div class="fc-stat-card waiting">
            <span>Menunggu</span>
            <strong><?php echo esc_html($count['Menunggu']); ?></strong>
            <small>Belum Diproses</small>
        </div>

        <div class="fc-stat-card processing">
            <span>Diproses</span>
            <strong><?php echo esc_html($count['Diproses']); ?></strong>
            <small>Sedang Ditinjau</small>
        </div>

        <div class="fc-stat-card accepted">
            <span>Diterima</span>
            <strong><?php echo esc_html($count['Diterima']); ?></strong>
            <small>Telah disetujui</small>
        </div>

        <div class="fc-stat-card rejected">
            <span>Ditolak</span>
            <strong><?php echo esc_html($count['Ditolak']); ?></strong>
            <small>Pendaftaran ditolak</small>
        </div>
    </div>
    <?php
}
add_action('manage_posts_extra_tablenav', 'fresh_consultant_registration_statistics');

/** Styling khusus halaman Data Pendaftaran */
function fresh_consultant_registration_admin_styles() {
    $screen = get_current_screen();

    if (!$screen || $screen->id !== 'edit-pendaftaran') {
        return;
    }

    ?>
    <style>
        .fc-registration-dashboard {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin: 20px 0;
            width: 100%;
        }

        .fc-stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            box-sizing: border-box;
        }

        .fc-stat-card span {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
        }

        .fc-stat-card strong {
            color: #153b63;
            font-size: 28px;
            line-height: 1.2;
        }

        .fc-stat-card small {
            color: #94a3b8;
            font-size: 12px;
        }

        .fc-stat-card.waiting strong {
            color: #d97706;
        }

        .fc-stat-card.processing strong {
            color: #2563eb;
        }

        .fc-stat-card.accepted strong {
            color: #15803d;
        }

        .fc-stat-card.rejected strong {
            color: #dc2626;
        }   

        @media (max-width: 782px) {
            .fc-registration-dashboard {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .fc-registration-dashboard {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <?php
}
add_action('admin_head','fresh_consultant_registration_admin_styles');

/* =========================================================
   ADMIN: JADWAL PELATIHAN BERULANG
   ========================================================= */

function fresh_consultant_training_admin_assets($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'pelatihan') {
        return;
    }

    wp_enqueue_script(
        'fresh-consultant-admin',
        get_theme_file_uri('/assets/js/admin.js'),
        [],
        '1.0.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'fresh_consultant_training_admin_assets');

function fresh_consultant_training_admin_styles() {
    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'pelatihan') {
        return;
    }

    if (!in_array($screen->base, ['post', 'post-new'], true)) {
        return;
    }
    ?>
    <style>
        .fc-schedule-table {
            border-collapse: collapse;
            margin-top: 4px;
        }

        .fc-schedule-table th {
            padding: 9px 8px;
        }

        .fc-schedule-table td {
            padding: 8px;
            vertical-align: middle;
        }

        .fc-schedule-table input {
            min-height: 32px;
        }

        .fc-remove-schedule-row {
            color: #b32d2e;
        }
    </style>
    <?php
}
add_action('admin_head', 'fresh_consultant_training_admin_styles');

/** Meta Box Informasi Pelatihan */
function fresh_consultant_training_meta_box() {
    add_meta_box(
        'fresh_consultant_training_info',
        'Informasi Detail Pelatihan',
        'fresh_consultant_render_training_meta',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fresh_consultant_training_meta_box');

/**
 * Meta box konten detail pelatihan (modul, persyaratan, fasilitas, dll).
 */
function fresh_consultant_training_content_meta_box() {
    add_meta_box(
        'fresh_consultant_training_content',
        'Konten Halaman Detail Pelatihan',
        'fresh_consultant_render_training_content_meta',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fresh_consultant_training_content_meta_box');

/**
 * Meta box jadwal berulang.
 */
function fresh_consultant_training_schedule_meta_box() {
    add_meta_box(
        'fresh_consultant_training_schedule',
        'Jadwal Pelatihan',
        'fresh_consultant_render_training_schedule_meta',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fresh_consultant_training_schedule_meta_box');

function fresh_consultant_render_training_schedule_meta($post) {
    wp_nonce_field(
        'fresh_consultant_save_training',
        'fresh_consultant_training_nonce'
    );

    $rows = fresh_consultant_get_training_schedule_rows($post->ID);

    // Data lama (sebelum jadwal berulang) tetap ditampilkan sebagai satu baris.
    if (!$rows) {
        $legacy_date = get_post_meta($post->ID, 'training_date', true);
        $legacy_location = get_post_meta($post->ID, 'training_location', true);
        $legacy_price = get_post_meta($post->ID, 'training_price', true);

        if ($legacy_date !== '' || $legacy_location !== '' || $legacy_price !== '') {
            $rows[] = [
                'date'     => $legacy_date,
                'location' => $legacy_location,
                'price'    => $legacy_price,
            ];
        }
    }

    if (!$rows) {
        $rows[] = [
            'date'     => '',
            'location' => '',
            'price'    => '',
        ];
    }
    ?>

    <p class="description" style="margin-bottom: 12px;">
        Satu baris untuk satu jadwal. Tambahkan beberapa baris jika pelatihan
        tersedia dalam beberapa tanggal. Jadwal terdekat otomatis dipakai pada
        kartu katalog dan ringkasan halaman detail.
    </p>

    <div class="fc-schedule-editor">
        <table class="widefat fc-schedule-table">
            <thead>
                <tr>
                    <th style="width: 190px;">Tanggal</th>
                    <th>Lokasi</th>
                    <th style="width: 190px;">Harga (Rp)</th>
                    <th style="width: 70px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="fc-schedule-rows">
                <?php foreach ($rows as $row) : ?>
                    <?php
                    $date_value = $row['date'];

                    if ($date_value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_value)) {
                        $timestamp = strtotime($date_value);

                        if ($timestamp) {
                            $date_value = date('Y-m-d', $timestamp);
                        }
                    }
                    ?>
                    <tr class="fc-schedule-row">
                        <td>
                            <input
                                type="date"
                                name="training_schedule[date][]"
                                value="<?php echo esc_attr($date_value); ?>"
                                style="width: 100%;"
                            >
                        </td>
                        <td>
                            <input
                                type="text"
                                name="training_schedule[location][]"
                                value="<?php echo esc_attr($row['location']); ?>"
                                placeholder="Contoh: Yogyakarta"
                                style="width: 100%;"
                            >
                        </td>
                        <td>
                            <input
                                type="number"
                                name="training_schedule[price][]"
                                value="<?php echo esc_attr($row['price']); ?>"
                                min="0"
                                step="1"
                                placeholder="Contoh: 2500000"
                                style="width: 100%;"
                            >
                        </td>
                        <td>
                            <button type="button" class="button-link button-link-delete fc-remove-schedule-row">
                                Hapus
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p style="margin-top: 12px;">
            <button type="button" class="button button-secondary" id="fc-add-schedule-row">
                + Tambah Jadwal
            </button>
        </p>
    </div>

    <template id="fc-schedule-row-template">
        <tr class="fc-schedule-row">
            <td>
                <input type="date" name="training_schedule[date][]" value="" style="width: 100%;">
            </td>
            <td>
                <input type="text" name="training_schedule[location][]" value="" placeholder="Contoh: Yogyakarta" style="width: 100%;">
            </td>
            <td>
                <input type="number" name="training_schedule[price][]" value="" min="0" step="1" placeholder="Contoh: 2500000" style="width: 100%;">
            </td>
            <td>
                <button type="button" class="button-link button-link-delete fc-remove-schedule-row">
                    Hapus
                </button>
            </td>
        </tr>
    </template>
    <?php
}

function fresh_consultant_render_training_content_meta($post) {
    wp_nonce_field(
        'fresh_consultant_save_training',
        'fresh_consultant_training_nonce'
    );

    $modules = get_post_meta($post->ID, 'training_modules', true);
    $requirements = get_post_meta($post->ID, 'training_requirements', true);
    $facilities = get_post_meta($post->ID, 'training_facilities', true);
    $learning_methods = get_post_meta($post->ID, 'training_learning_methods', true);
    $faq = get_post_meta($post->ID, 'training_faq', true);
    ?>

    <p class="description" style="margin-bottom: 16px;">
        Lengkapi konten berikut agar halaman detail pelatihan tampil lengkap.
        Kosongkan kolom jika ingin menggunakan contoh bawaan theme.
        Gunakan editor di atas untuk bagian <strong>Tentang Pelatihan</strong>,
        kolom <em>Excerpt</em> untuk ringkasan singkat, dan
        <strong>Gambar Utama</strong> (Featured Image) untuk foto pelatihan.
    </p>

    <table class="form-table">
        <tr>
            <th>
                <label for="training_modules">Modul yang Dipelajari</label>
            </th>
            <td>
                <textarea
                    id="training_modules"
                    name="training_modules"
                    rows="6"
                    class="large-text code"
                    placeholder="Kesehatan dan Keselamatan Kerja | Pengenalan K3; Peraturan K3; Identifikasi Bahaya&#10;Keselamatan Konstruksi | Alat Pelindung Diri; Pengendalian Risiko"
                ><?php echo esc_textarea($modules); ?></textarea>
                <p class="description">
                    Satu modul per baris. Format: <code>Judul Modul | Item 1; Item 2; Item 3</code>
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_requirements">Persyaratan Peserta</label>
            </th>
            <td>
                <textarea
                    id="training_requirements"
                    name="training_requirements"
                    rows="5"
                    class="large-text code"
                    placeholder="Minimal usia 18 tahun&#10;Sehat jasmani dan rohani&#10;Memiliki KTP"
                ><?php echo esc_textarea($requirements); ?></textarea>
                <p class="description">
                    Satu persyaratan per baris.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_facilities">Fasilitas</label>
            </th>
            <td>
                <textarea
                    id="training_facilities"
                    name="training_facilities"
                    rows="5"
                    class="large-text code"
                    placeholder="Modul pelatihan&#10;Sertifikat resmi&#10;Makan siang&#10;Coffee break"
                ><?php echo esc_textarea($facilities); ?></textarea>
                <p class="description">
                    Satu fasilitas per baris.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_learning_methods">Metode Pembelajaran</label>
            </th>
            <td>
                <textarea
                    id="training_learning_methods"
                    name="training_learning_methods"
                    rows="4"
                    class="large-text code"
                    placeholder="My Class&#10;Presentasi&#10;Diskusi&#10;Studi Kasus&#10;Praktek"
                ><?php echo esc_textarea($learning_methods); ?></textarea>
                <p class="description">
                    Satu metode per baris. Ditampilkan pada bagian Metode Pembelajaran.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_faq">Pertanyaan Umum</label>
            </th>
            <td>
                <textarea
                    id="training_faq"
                    name="training_faq"
                    rows="5"
                    class="large-text code"
                    placeholder="Apakah pelatihan ini bersertifikat? | Ya, peserta mendapatkan sertifikat resmi.&#10;Berapa lama proses pendaftaran? | Konfirmasi dalam 1x24 jam kerja."
                ><?php echo esc_textarea($faq); ?></textarea>
                <p class="description">
                    Satu FAQ per baris. Format: <code>Pertanyaan | Jawaban</code>
                </p>
            </td>
        </tr>
    </table>
    <?php
}


function fresh_consultant_render_training_meta($post) {
    wp_nonce_field(
        'fresh_consultant_save_training',
        'fresh_consultant_training_nonce'
    );

    $quota = get_post_meta($post->ID, 'training_quota', true);

    $category = get_post_meta($post->ID, 'training_category', true);
    $method = get_post_meta($post->ID, 'training_method', true);
    $certification = get_post_meta($post->ID, 'training_certification', true);

    $level = get_post_meta($post->ID, 'training_level', true);
    $duration = get_post_meta($post->ID, 'training_duration', true);
    $certification_body = get_post_meta($post->ID, 'training_certification_body', true);

    $category = $category ?: 'K3 & Safety';
    $method = $method ?: 'Online';
    $certification = $certification ?: 'Sertifikasi';
    $level = $level ?: 'Menengah';
    $duration = $duration ?: '3 Hari';
    $certification_body = $certification_body ?: 'KEMNAKER RI';
    ?>

    <table class="form-table">
        <tr>
            <th>
                <label for="training_quota">Kuota Peserta</label>
            </th>
            <td>
                <input type="number"
                    id="training_quota"
                    name="training_quota"
                    value="<?php echo esc_attr($quota); ?>"
                    min="1"
                    step="1"
                    class="regular-text"
                    placeholder="Contoh: 30"
                    required>
                <p class="description">
                    Tentukan jumlah maksimal peserta pelatihan.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_category">Kategori Pelatihan</label>
            </th>
            <td>
                <input type="text"
                    id="training_category"
                    name="training_category"
                    value="<?php echo esc_attr($category); ?>"
                    class="regular-text"
                    placeholder="Contoh: K3 &amp; Safety">
                <p class="description">
                    Kategori ini tampil pada kartu pelatihan dan digunakan untuk filter katalog.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_method">Metode Pelatihan</label>
            </th>
            <td>
                <select id="training_method" name="training_method">
                    <?php foreach (['Online', 'Offline', 'Hybrid'] as $method_option) : ?>
                        <option value="<?php echo esc_attr($method_option); ?>" <?php selected($method, $method_option); ?>>
                            <?php echo esc_html($method_option); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="description">
                    Metode pelaksanaan pelatihan (Online, Offline, atau Hybrid).
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_certification">Status Sertifikasi</label>
            </th>
            <td>
                <select id="training_certification" name="training_certification">
                    <?php foreach (['Sertifikasi', 'Non Sertifikasi'] as $certification_option) : ?>
                        <option value="<?php echo esc_attr($certification_option); ?>" <?php selected($certification, $certification_option); ?>>
                            <?php echo esc_html($certification_option); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="description">
                    Menentukan pelatihan tampil pada section Sertifikasi atau Non Sertifikasi.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_level">Tingkat Pelatihan</label>
            </th>
            <td>
                <input type="text"
                    id="training_level"
                    name="training_level"
                    value="<?php echo esc_attr($level); ?>"
                    class="regular-text"
                    placeholder="Contoh: Menengah">
                <p class="description">
                    Ditampilkan pada halaman detail pelatihan.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_duration">Durasi Pelatihan</label>
            </th>
            <td>
                <input type="text"
                    id="training_duration"
                    name="training_duration"
                    value="<?php echo esc_attr($duration); ?>"
                    class="regular-text"
                    placeholder="Contoh: 3 Hari">
                <p class="description">
                    Contoh: 3 Hari, 2 Hari, atau 16 Jam Pelajaran.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_certification_body">Lembaga Sertifikasi</label>
            </th>
            <td>
                <input type="text"
                    id="training_certification_body"
                    name="training_certification_body"
                    value="<?php echo esc_attr($certification_body); ?>"
                    class="regular-text"
                    placeholder="Contoh: KEMNAKER RI">
                <p class="description">
                    Nama lembaga yang menerbitkan sertifikasi, ditampilkan pada badge detail.
                </p>
            </td>
        </tr>
    </table>
    <?php
}

/** Menyimpan informasi pelatihan */
function fresh_consultant_save_training_meta($post_id) {

    if (
        !isset($_POST['fresh_consultant_training_nonce']) ||
        !wp_verify_nonce(
            $_POST['fresh_consultant_training_nonce'],
            'fresh_consultant_save_training'
        )
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (get_post_type($post_id) !== 'pelatihan') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $quota = absint($_POST['training_quota'] ?? 0);

    $category = sanitize_text_field($_POST['training_category'] ?? '');
    $method = sanitize_text_field($_POST['training_method'] ?? 'Online');
    $certification = sanitize_text_field($_POST['training_certification'] ?? 'Sertifikasi');

    if ($category === '') {
        $category = 'K3 & Safety';
    }

    if (!in_array($method, ['Online', 'Offline', 'Hybrid'], true)) {
        $method = 'Online';
    }

    if (!in_array($certification, ['Sertifikasi', 'Non Sertifikasi'], true)) {
        $certification = 'Sertifikasi';
    }

    // Simpan data inti pelatihan.
    update_post_meta($post_id, 'training_quota', $quota);
    update_post_meta($post_id, 'training_category', $category);
    update_post_meta($post_id, 'training_method', $method);
    update_post_meta($post_id, 'training_certification', $certification);

    // Simpan jadwal berulang.
    if (isset($_POST['training_schedule'])) {
        $posted = wp_unslash($_POST['training_schedule']);

        $dates     = is_array($posted['date'] ?? null) ? $posted['date'] : [];
        $locations = is_array($posted['location'] ?? null) ? $posted['location'] : [];
        $prices    = is_array($posted['price'] ?? null) ? $posted['price'] : [];

        $schedule_rows = [];

        foreach ($dates as $index => $raw_date) {
            $date     = sanitize_text_field($raw_date);
            $location = sanitize_text_field($locations[$index] ?? '');
            $price    = sanitize_text_field($prices[$index] ?? '');

            if ($date === '' && $location === '') {
                continue;
            }

            if ($date !== '') {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    $timestamp = strtotime($date);

                    if ($timestamp) {
                        $date = date('Y-m-d', $timestamp);
                    }
                }

                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                    continue;
                }
            }

            $schedule_rows[] = [
                'date'     => $date,
                'location' => $location,
                'price'    => $price === '' ? '' : (string) absint($price),
            ];
        }

        update_post_meta($post_id, 'training_schedule', $schedule_rows);

        // Sinkronkan jadwal terdekat untuk kartu, filter, dan sorting.
        if ($schedule_rows) {
            $next_schedule = fresh_consultant_get_training_next_schedule($post_id);

            update_post_meta($post_id, 'training_date', $next_schedule['date_raw'] ?? '');
            update_post_meta($post_id, 'training_location', $next_schedule['location'] ?? '');
            update_post_meta($post_id, 'training_price', $next_schedule['price_raw'] ?? '');
        } else {
            update_post_meta($post_id, 'training_date', '');
            update_post_meta($post_id, 'training_location', '');
            update_post_meta($post_id, 'training_price', '');
        }
    }

    $level = sanitize_text_field($_POST['training_level'] ?? '');
    $duration = sanitize_text_field($_POST['training_duration'] ?? '');
    $certification_body = sanitize_text_field($_POST['training_certification_body'] ?? '');

    update_post_meta($post_id, 'training_level', $level ?: 'Menengah');
    update_post_meta($post_id, 'training_duration', $duration ?: '3 Hari');
    update_post_meta($post_id, 'training_certification_body', $certification_body ?: 'KEMNAKER RI');

    $content_fields = [
        'training_modules',
        'training_requirements',
        'training_facilities',
        'training_learning_methods',
        'training_faq',
    ];

    foreach ($content_fields as $field) {
        $value = isset($_POST[$field])
            ? sanitize_textarea_field(wp_unslash($_POST[$field]))
            : '';

        update_post_meta($post_id, $field, $value);
    }
}
add_action('save_post_pelatihan', 'fresh_consultant_save_training_meta');

/** Menambahkan kolom informasi pada daftar Pelatihan */
function fresh_consultant_training_columns($columns) {

    $new_columns = [];

    if (isset($columns['cb'])) {
        $new_columns['cb'] = $columns['cb'];
    }

    $new_columns['title'] = 'Nama Pelatihan';
    $new_columns['training_date'] = 'Tanggal Pelatihan';
    $new_columns['training_location'] = 'Lokasi';
    $new_columns['training_category'] = 'Kategori';
    $new_columns['training_method'] = 'Metode';
    $new_columns['training_certification'] = 'Sertifikasi';
    $new_columns['training_price'] = 'Biaya';
    $new_columns['training_quota'] = 'Kuota Peserta';

    if (isset($columns['date'])) {
        $new_columns['date'] = 'Tanggal Publikasi';
    }

    return $new_columns;
}
add_filter('manage_pelatihan_posts_columns', 'fresh_consultant_training_columns');

/** Menampilkan informasi pada setiap kolom Pelatihan */
function fresh_consultant_training_column_content($column, $post_id) {
    switch ($column) {
        case 'training_date':
            $date = get_post_meta($post_id, 'training_date', true);

            echo $date
                ? esc_html(fresh_consultant_format_date(strtotime($date)))
                : '-';
            break;

        case 'training_location':
            echo esc_html(
                get_post_meta($post_id, 'training_location', true) ?: '-'
            );
            break;

        case 'training_category':
            echo esc_html(
                get_post_meta($post_id, 'training_category', true) ?: 'K3 & Safety'
            );
            break;

        case 'training_method':
            echo esc_html(
                get_post_meta($post_id, 'training_method', true) ?: 'Online'
            );
            break;

        case 'training_certification':
            echo esc_html(
                get_post_meta($post_id, 'training_certification', true) ?: 'Sertifikasi'
            );
            break;

        case 'training_price':
            $price = get_post_meta($post_id, 'training_price', true);

            echo $price !== ''
                ? 'Rp ' . esc_html(number_format((int) $price, 0, ',', '.'))
                : '-';
            break;

        case 'training_quota':
            $quota = get_post_meta($post_id, 'training_quota', true);

            echo $quota !== ''
                ? esc_html(number_format_i18n((int) $quota)) . ' Peserta'
                : '-';
            break;
    }
}
add_action('manage_pelatihan_posts_custom_column','fresh_consultant_training_column_content',10,2);

/** Filter lokasi Data Pelatihan */
function fresh_consultant_training_location_filter() {
    global $typenow;

    if ($typenow !== 'pelatihan') {
        return;
    }

    $trainings = get_posts([
        'post_type' => 'pelatihan',
        'posts_per_page' => -1,
    ]);

    $locations = [];

    foreach ($trainings as $training) {
        $location = get_post_meta(
            $training->ID,
            'training_location',
            true
        );

        if ($location) {
            $locations[] = $location;
        }
    }

    $locations = array_unique($locations);
    sort($locations);

    $selected = $_GET['training_location'] ?? '';

    echo '<select name="training_location">';
    echo '<option value="">Semua Lokasi</option>';

    foreach ($locations as $location) {
        echo '<option value="' . esc_attr($location) . '" ' .
            selected($selected, $location, false) . '>' .
            esc_html($location) . '</option>';
    }

    echo '</select>';
}
add_action('restrict_manage_posts', 'fresh_consultant_training_location_filter');

/** Menjalankan filter lokasi */
function fresh_consultant_apply_location_filter($query) {

    if (
        !is_admin() ||
        !$query->is_main_query() ||
        $query->get('post_type') !== 'pelatihan'
    ) {
        return;
    }

    if (!empty($_GET['training_location'])) {
        $query->set('meta_query', [
            [
                'key' => 'training_location',
                'value' => sanitize_text_field($_GET['training_location']),
                'compare' => '=',
            ]
        ]);
    }
}
add_action('pre_get_posts', 'fresh_consultant_apply_location_filter');
