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

add_action(
    'init',
    'fresh_consultant_register_post_types'
);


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

    $allowed_statuses = ['Menunggu', 'Diproses', 'Diterima'];

    $status = isset($_POST['registration_status'])
        ? sanitize_text_field(wp_unslash($_POST['registration_status']))
        : '';

    if (in_array($status, $allowed_statuses, true)) {
        update_post_meta($post_id, 'registration_status', $status);
    }
}
add_action('save_post_pendaftaran', 'fresh_consultant_save_registration_status');
