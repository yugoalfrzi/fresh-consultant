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
        '1.0.1'
    );

    wp_enqueue_script(
        'fresh-consultant-main',
        get_theme_file_uri('/assets/js/main.js'),
        [],
        '1.0.0',
        true
    );

    wp_localize_script(
        'fresh-consultant-main',
        'freshConsultantAjax',
        [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('fresh_consultant_registration')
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
