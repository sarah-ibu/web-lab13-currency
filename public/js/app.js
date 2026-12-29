// The browser calls only our PHP endpoint; PHP calls Frankfurter.
const form = document.getElementById('converter');
const base = document.getElementById('base');
const quote = document.getElementById('quote');
const convertButton = document.getElementById('convert');
const swapButton = document.getElementById('swap');
const result = document.getElementById('result');
const label = document.getElementById('result-label');
const value = document.getElementById('result-value');
const rate = document.getElementById('result-rate');
const date = document.getElementById('result-date');

function showError(message) {
    result.classList.add('error');
    label.textContent = 'Conversion unavailable';
    value.textContent = '—';
    rate.textContent = message;
    date.textContent = '';
}

function showConversion(data) {
    label.textContent = new Intl.NumberFormat('en', { maximumFractionDigits: 2 }).format(data.amount)
        + ' ' + data.base + ' equals';
    value.textContent = new Intl.NumberFormat('en', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    }).format(data.converted) + ' ' + data.quote;
    rate.textContent = '1 ' + data.base + ' = ' + data.rate + ' ' + data.quote;
    date.textContent = 'Rate published: ' + data.date;
}

async function convert() {
    if (!form.reportValidity()) return;
    if (base.value === quote.value) {
        showError('Select two different currencies.');
        return;
    }

    const query = new URLSearchParams(new FormData(form));
    convertButton.disabled = true;
    swapButton.disabled = true;
    for (const field of form.querySelectorAll('input, select')) field.disabled = true;
    result.classList.remove('error');
    label.textContent = 'Converted amount';
    value.textContent = '—';
    rate.textContent = 'Loading exchange rate…';
    date.textContent = '';

    try {
        const response = await fetch('api/convert.php?' + query, { cache: 'no-store' });
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'The server did not answer.');
        showConversion(data);
    } catch (error) {
        showError(error.message || 'The server did not answer.');
    } finally {
        convertButton.disabled = false;
        swapButton.disabled = false;
        for (const field of form.querySelectorAll('input, select')) field.disabled = false;
    }
}

form.addEventListener('submit', (event) => {
    event.preventDefault();
    convert();
});

swapButton.addEventListener('click', () => {
    [base.value, quote.value] = [quote.value, base.value];
    convert();
});

fetch('api/health.php', { cache: 'no-store' })
    .then(response => response.json())
    .then(data => { document.getElementById('version').textContent = data.commit; })
    .catch(() => { document.getElementById('version').textContent = 'unknown'; });

convert();
