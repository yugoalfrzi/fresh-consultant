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


function fresh_consultant_render_training_meta($post) {
    wp_nonce_field(
        'fresh_consultant_save_training',
        'fresh_consultant_training_nonce'
    );

    $date = get_post_meta($post->ID, 'training_date', true);
    $location = get_post_meta($post->ID, 'training_location', true);
    $price = get_post_meta($post->ID, 'training_price', true);
    $quota = get_post_meta($post->ID, 'training_quota', true);
    ?>

    <table class="form-table">
        <tr>
            <th>
                <label for="training_date">Tanggal Pelatihan</label>
            </th>
            <td>
                <input type="date"
                    id="training_date"
                    name="training_date"
                    value="<?php echo esc_attr($date); ?>"
                    required>
                <p class="description">
                    Tentukan tanggal pelaksanaan pelatihan.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_location">Lokasi Pelatihan</label>
            </th>
            <td>
                <input type="text"
                    id="training_location"
                    name="training_location"
                    value="<?php echo esc_attr($location); ?>"
                    class="regular-text"
                    placeholder="Contoh: Bandung, Jawa Barat"
                    required>
                <p class="description">
                    Masukkan kota atau lokasi pelaksanaan pelatihan.
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="training_price">Biaya Pelatihan</label>
            </th>
            <td>
                <input type="number"
                    id="training_price"
                    name="training_price"
                    value="<?php echo esc_attr($price); ?>"
                    min="0"
                    step="1"
                    class="regular-text"
                    placeholder="Contoh: 1500000"
                    required>
                <p class="description">
                    Masukkan biaya dalam Rupiah. Isi 0 jika gratis.
                </p>
            </td>
        </tr>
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

    $date = sanitize_text_field($_POST['training_date'] ?? '');
    $location = sanitize_text_field($_POST['training_location'] ?? '');
    $price = absint($_POST['training_price'] ?? 0);
    $quota = absint($_POST['training_quota'] ?? 0);

    // Validasi data
    if (empty($date) || empty($location) || $quota < 1) {
        return;
    }

    // Simpan data
    update_post_meta($post_id, 'training_date', $date);
    update_post_meta($post_id, 'training_location', $location);
    update_post_meta($post_id, 'training_price', $price);
    update_post_meta($post_id, 'training_quota', $quota);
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
                ? esc_html(wp_date('d M Y', strtotime($date)))
                : '-';
            break;

        case 'training_location':
            echo esc_html(
                get_post_meta($post_id, 'training_location', true) ?: '-'
            );
            break;

        case 'training_price':
            $price = get_post_meta($post_id, 'training_price', true);

            echo $price !== ''
                ? 'Rp ' . esc_html(number_format_i18n((int) $price))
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
