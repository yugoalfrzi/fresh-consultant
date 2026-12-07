document.addEventListener('DOMContentLoaded', function () {
    console.log('Fresh Consultant theme berhasil dimuat.');
});


document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registration-form');

    if (!form) return;

    const steps = form.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.progress-step');

    let currentStep = 0;

    function showStep(index) {
        steps.forEach((step, i) => {
            step.classList.toggle('active', i === index);
        });

        progressSteps.forEach((step, i) => {
            step.classList.toggle('active', i <= index);
        });

        currentStep = index;
    }

    function validateCurrentStep() {
        const fields = steps[currentStep].querySelectorAll(
            'input, select, textarea'
        );

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        return true;
    }

    function updateSummary() {
        const training = document.querySelector('#training');
        const selectedTraining =
            training.options[training.selectedIndex];

        document.querySelector('#summary-training').textContent =
            selectedTraining.text;

        document.querySelector('#summary-count').textContent =
            document.querySelector('#participant-count').value;

        document.querySelector('#summary-company').textContent =
            document.querySelector('#company').value;

        document.querySelector('#summary-name').textContent =
            document.querySelector('#contact-name').value;

        document.querySelector('#summary-email').textContent =
            document.querySelector('#contact-email').value;

        document.querySelector('#summary-phone').textContent =
            document.querySelector('#contact-phone').value;
    }

    form.querySelectorAll('.next-step').forEach(button => {
        button.addEventListener('click', function () {
            if (!validateCurrentStep()) return;

            if (currentStep < steps.length - 1) {
                if (currentStep === 1) {
                    updateSummary();
                }

                showStep(currentStep + 1);
            }
        });
    });

    form.querySelectorAll('.prev-step').forEach(button => {
        button.addEventListener('click', function () {
            if (currentStep > 0) {
                showStep(currentStep - 1);
            }
        });
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        
        if (!validateCurrentStep()) return;
        
        const submitButton = form.querySelector('button[type="submit"]');
        const message = document.getElementById('registration-message');
        
        const formData = new FormData(form);
        
        formData.append('action', 'fresh_consultant_save_registration');
        formData.append('nonce', freshConsultantAjax.nonce);
        
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
        message.textContent = '';
        
        try {
            const response = await fetch(freshConsultantAjax.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
        
            const result = await response.json();
        
            if (!result.success) {
                throw new Error(
                    result.data?.message || 'Pendaftaran gagal disimpan.'
                );
            }
        
            message.textContent = result.data.message;
            message.style.color = '#16803c';
        
            submitButton.textContent = 'Berhasil Dikirim';
        
        } catch (error) {
            message.textContent = error.message || 'Terjadi kesalahan. Silakan coba kembali.';
            message.style.color = '#dc2626';
        
            submitButton.disabled = false;
            submitButton.textContent = 'Konfirmasi';
        }
    });

    showStep(0);
});
