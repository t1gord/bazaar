document.addEventListener('DOMContentLoaded', function() {

    const uniqueElement = document.getElementById('sale_price_discount');

    if (!uniqueElement) return;

    const saveButton = document.querySelector('.btn-primary.form_submit_button');
    const isSaleCheckbox = document.getElementById('is_sale');
    const errorContainer = document.querySelector('.precognition_errors');
    let salePriceInput = document.getElementById('sale_price_discount');

    function updateSaleSwitch() {
        const isSalePriceSet = salePriceInput && salePriceInput.value !== '' && parseFloat(salePriceInput.value) > 0;
        if (isSaleCheckbox) {
            isSaleCheckbox.checked = isSalePriceSet;
        }
    }

    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                salePriceInput = document.getElementById('sale_price_discount');
                if (salePriceInput) {
                    salePriceInput.addEventListener('change', updateSaleSwitch);
                    updateSaleSwitch();
                }
            }
        });
    });

    observer.observe(document.body, { childList: true, subtree: true });

    if (salePriceInput) {
        salePriceInput.addEventListener('change', updateSaleSwitch);
    }

    saveButton.addEventListener('click', function(event) {
        const isSaleActive = isSaleCheckbox && isSaleCheckbox.checked;
        const isSalePriceSet = salePriceInput && salePriceInput.value !== '' && parseFloat(salePriceInput.value) > 0;

        if (isSaleActive && !isSalePriceSet) {
            event.preventDefault();
            if (errorContainer) {
                errorContainer.style.display = 'block';
                errorContainer.style.color = 'red';
                errorContainer.textContent = 'Установите цену для распродажи.';
            }
        } else {
            if (errorContainer) {
                errorContainer.style.display = 'none';
                errorContainer.textContent = '';
            }
        }
    });

    updateSaleSwitch();
});

