
<?php
/*
Template Name: Formulir Pendaftaran
*/

get_header();
?>

<main class="registration-page">

    <section class="registration-header">
        <div class="container">
            <span>FORMULIR PENDAFTARAN</span>
            <h1>Pendaftaran Program Pelatihan</h1>
            <p>
                Lengkapi informasi berikut untuk mendaftarkan
                peserta pada program pelatihan kami.
            </p>
        </div>
    </section>
    <section class="registration-content">
        <div class="container">
            <div class="registration-progress">
                <div class="progress-step active">
                    <span>1</span>
                    <p>Informasi Pelatihan</p>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step">
                    <span>2</span>
                    <p>Data Peserta</p>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step">
                    <span>3</span>
                    <p>Konfirmasi</p>
                </div>
            </div>
            <div class="registration-form-card">
                <h2>Informasi Pelatihan</h2>
                <p class="form-description">
                    Masukkan informasi program dan perusahaan
                    yang akan mengikuti pelatihan.
                </p>
                <form id="registration-form">
                    <!-- LANGKAH 1 -->
                    <div class="form-step active" data-step="1">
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
                            <input type="number" id="participant-count"
                                name="participant_count" min="1"
                                placeholder="Masukkan jumlah peserta" required>
                        </div>
                            
                        <div class="form-group">
                            <label for="company">Nama Perusahaan / Instansi</label>
                            <input type="text" id="company" name="company"
                                placeholder="Masukkan nama perusahaan" required>
                        </div>
                            
                        <div class="form-actions">
                            <button type="button" class="btn-primary next-step">
                                Selanjutnya
                            </button>
                        </div>
                            
                    </div>
                            
                    <!-- LANGKAH 2 -->
                    <div class="form-step" data-step="2">
                        <h2>Data Peserta</h2>
                        <p class="form-description">
                            Masukkan informasi penanggung jawab pendaftaran.
                        </p>
                            
                        <div class="form-group">
                            <label for="contact-name">Nama Penanggung Jawab</label>
                            <input type="text" id="contact-name" name="contact_name"
                                placeholder="Nama lengkap" required>
                        </div>
                            
                        <div class="form-group">
                            <label for="contact-email">Email</label>
                            <input type="email" id="contact-email" name="contact_email"
                                placeholder="nama@email.com" required>
                        </div>
                            
                        <div class="form-group">
                            <label for="contact-phone">Nomor Telepon</label>
                            <input type="tel" id="contact-phone" name="contact_phone"
                                placeholder="Contoh: 081234567890" required>
                        </div>
                            
                        <div class="form-actions">
                            <button type="button" class="btn-secondary prev-step">
                                Kembali
                            </button>
                            
                            <button type="button" class="btn-primary next-step">
                                Selanjutnya
                            </button>
                        </div>
                            
                    </div>
                            
                    <!-- LANGKAH 3 -->
                    <div class="form-step" data-step="3">
                        <h2>Konfirmasi Pendaftaran</h2>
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
                            <button type="button" class="btn-secondary prev-step">Kembali</button>
                            <button type="submit" class="btn-primary">Konfirmasi</button>
                        </div>
                    </div>
                </form>    
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
