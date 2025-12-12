function formatCarNumber(input) {
    let value = input.value.replace(/[\s-]/g, '').toUpperCase();

    // Yalnız rəqəm və böyük hərflər saxlanılır
    value = value.replace(/[^0-9A-Z]/g, '');

    let formattedValue = '';
    let cursorOffset = 0;

    for (let i = 0; i < value.length; i++) {
        if (i === 2 || i === 4) {
            formattedValue += '-';
            if (input.selectionStart > i) {
                cursorOffset++;
            }
        }
        formattedValue += value[i];
    }

    let cursorPosition = input.selectionStart + cursorOffset;

    input.value = formattedValue;

    // İmlecin mövqeyini saxla
    input.setSelectionRange(cursorPosition, cursorPosition);
}

// Səhifə tam yükləndikdə input sahəsinə dinləyici əlavə edirik
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('carNumber');
    if (input) {
        input.addEventListener('input', function () {
            formatCarNumber(this);
        });
    }
});



document.addEventListener('DOMContentLoaded', function() {
    const serviceCarSelect = document.getElementById('service_car_select');
    const distributionCarSelect = document.getElementById('distribution_car_select');
    const percentageInputs = document.querySelectorAll('.percentage-input');
    const submitBtn = document.getElementById('submitBtn');
    const percentageError = document.getElementById('percentage_error');
    const carNumberInput = document.querySelector('input[name="car_number"]');

    // Xidməti avtomobil seçimi
    serviceCarSelect.addEventListener('change', function() {
        distributionCarSelect.value = this.value;
    });

    // Faiz yoxlaması
    function validatePercentages() {
        let total = 0;
        percentageInputs.forEach(input => {
            total += Number(input.value || 0);
        });

        if (total !== 100) {
            percentageError.classList.remove('d-none');
            submitBtn.disabled = true;
        } else {
            percentageError.classList.add('d-none');
            submitBtn.disabled = false;
        }
    }

    percentageInputs.forEach(input => {
        input.addEventListener('input', validatePercentages);
    });

    // Avtomobil nömrəsini avtomatik formatlama
    carNumberInput.addEventListener('input', function() {
        let value = this.value.replace(/[^A-Z0-9]/gi, ''); // Yalnız hərf və rəqəmlər

        if (value.length > 2) {
            value = value.substring(0, 2) + '-' + value.substring(2);
        }
        if (value.length > 5) {
            value = value.substring(0, 5) + '-' + value.substring(5);
        }

        this.value = value.toUpperCase();
    });




});








