<?php
/*
Template Name: Formulir Pendaftaran
*/

get_header();

$contact = fresh_consultant_contact_info();
?>

<main class="registration-page">
    <div class="container">
        <div class="registration-shell">

            <aside class="registration-visual">
                <div class="registration-visual-content">
                    <span class="registration-eyebrow">FORMULIR PENDAFTARAN</span>
                    <h1>Pendaftaran Pelatihan</h1>
                    <p>
                        Lengkapi data secara bertahap. Tim kami akan menghubungi
                        Anda untuk konfirmasi jadwal dan kebutuhan pelatihan.
                    </p>

                    <ol class="registration-steps">
                        <li class="is-active">
                            <span>1</span>
                            <div>
                                <strong>Kebutuhan Pelatihan</strong>
                                <small>Pilih program dan jumlah peserta</small>
                            </div>
                        </li>
                        <li>
                            <span>2</span>
                            <div>
                                <strong>Data Peserta</strong>
                                <small>Informasi penanggung jawab</small>
                            </div>
                        </li>
                        <li>
                            <span>3</span>
                            <div>
                                <strong>Konfirmasi</strong>
                                <small>Periksa dan kirim pendaftaran</small>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="registration-visual-image">
                    <img
                        src="<?php echo esc_url(get_theme_file_uri('/assets/images/hero-k3.png')); ?>"
                        alt="Peserta pelatihan K3 konstruksi"
                        loading="lazy"
                    >
                </div>
            </aside>

            <section class="registration-panel">
                <div class="registration-panel-header">
                    <div>
                        <h2>Daftarkan kebutuhan pelatihan Anda</h2>
                        <p class="form-description">
                            Isi formulir berikut untuk memulai pendaftaran.
                        </p>
                    </div>
                    <span class="step-counter" id="step-counter">Langkah 1 dari 3</span>
                </div>

                <div class="registration-progress-bar" aria-hidden="true">
                    <span class="progress-segment is-active"></span>
                    <span class="progress-segment"></span>
                    <span class="progress-segment"></span>
                </div>

                <div class="progress-labels">
                    <span class="progress-label is-active">Kebutuhan Pelatihan</span>
                    <span class="progress-label">Data Peserta</span>
                    <span class="progress-label">Konfirmasi</span>
                </div>

                <form id="registration-form">
                    <!-- LANGKAH 1 -->
                    <div class="form-step active" data-step="1">
                        <h3 class="form-section-title">Informasi Pelatihan</h3>

                        <div class="form-group">
                            <label for="training">Program Pelatihan</label>
                            <select id="training" name="training" required>
                                <option value="">Pilih program pelatihan</option>

                                <?php
                                $selected_training = isset($_GET['training_id'])
                                    ? absint($_GET['training_id'])
                                    : 0;

                                $trainings = new WP_Query([
                                    'post_type'      => 'pelatihan',
                                    'post_status'    => 'publish',
                                    'posts_per_page' => -1,
                                    'orderby'        => 'title',
                                    'order'          => 'ASC',
                                ]);

                                while ($trainings->have_posts()) :
                                    $trainings->the_post();
                                ?>
                                    <option
                                        value="<?php echo esc_attr(get_the_ID()); ?>"
                                        <?php selected($selected_training, get_the_ID()); ?>
                                    >
                                        <?php the_title(); ?>
                                    </option>
                                <?php
                                endwhile;
                                wp_reset_postdata();
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="participant-count">Jumlah Peserta</label>
                            <input
                                type="number"
                                id="participant-count"
                                name="participant_count"
                                min="1"
                                placeholder="Contoh: 10 peserta"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="company">Nama Perusahaan / Instansi</label>
                            <input
                                type="text"
                                id="company"
                                name="company"
                                placeholder="Masukkan nama perusahaan"
                                required
                            >
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-primary next-step">
                                Selanjutnya
                                <?php echo fresh_consultant_icon('chevron', 14); ?>
                            </button>
                        </div>
                    </div>

                    <!-- LANGKAH 2 -->
                    <div class="form-step" data-step="2">
                        <h3 class="form-section-title">Data Penanggung Jawab</h3>

                        <div class="form-group">
                            <label for="contact-name">Nama Penanggung Jawab</label>
                            <input
                                type="text"
                                id="contact-name"
                                name="contact_name"
                                placeholder="Nama lengkap"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact-email">Email</label>
                            <input
                                type="email"
                                id="contact-email"
                                name="contact_email"
                                placeholder="nama@email.com"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact-phone">Nomor Telepon</label>
                            <input
                                type="tel"
                                id="contact-phone"
                                name="contact_phone"
                                placeholder="Contoh: 081234567890"
                                required
                            >
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline prev-step">
                                Kembali
                            </button>
                            <button type="button" class="btn btn-primary next-step">
                                Selanjutnya
                                <?php echo fresh_consultant_icon('chevron', 14); ?>
                            </button>
                        </div>
                    </div>

                    <!-- LANGKAH 3 -->
                    <div class="form-step" data-step="3">
                        <h3 class="form-section-title">Konfirmasi Pendaftaran</h3>

                        <p class="form-description">
                            Periksa kembali informasi sebelum menyelesaikan pendaftaran.
                        </p>

                        <div class="registration-summary">
                            <div>
                                <span>Program Pelatihan</span>
                                <strong id="summary-training">-</strong>
                            </div>
                            <div>
                                <span>Jumlah Peserta</span>
                                <strong id="summary-count">-</strong>
                            </div>
                            <div>
                                <span>Perusahaan / Instansi</span>
                                <strong id="summary-company">-</strong>
                            </div>
                            <div>
                                <span>Penanggung Jawab</span>
                                <strong id="summary-name">-</strong>
                            </div>
                            <div>
                                <span>Email</span>
                                <strong id="summary-email">-</strong>
                            </div>
                            <div>
                                <span>Nomor Telepon</span>
                                <strong id="summary-phone">-</strong>
                            </div>
                        </div>

                        <p id="registration-message" role="status" aria-live="polite"></p>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline prev-step">Kembali</button>
                            <button type="submit" class="btn btn-primary">Konfirmasi</button>
                        </div>
                    </div>
                </form>

                <p class="registration-help">
                    Butuh bantuan? Hubungi
                    <a href="tel:<?php echo esc_attr($contact['phone_href']); ?>"><?php echo esc_html($contact['phone']); ?></a>
                    atau
                    <a href="mailto:<?php echo esc_attr($contact['email']); ?>"><?php echo esc_html($contact['email']); ?></a>.
                </p>
            </section>

        </div>
    </div>
</main>

<?php get_footer(); ?>
