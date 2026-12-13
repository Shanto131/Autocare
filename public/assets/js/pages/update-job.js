/* =====================================================================
   Mechanic – Update job: updates the labour cost and final cost preview
   while the mechanic types. The server calculates the real final cost.
   ===================================================================== */

'use strict';

/**
 * Formats a number like the PHP function formatCurrency(), e.g. 1250.5 → "1,250.50 EUR".
 */
function formatEuro(amount) {
    return amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' EUR';
}

document.addEventListener('DOMContentLoaded', () => {
    const preview = document.getElementById('cost-preview');
    const labourInput = document.getElementById('labour_cost');
    const labourText = document.getElementById('labour-preview');
    const finalText = document.getElementById('final-cost-preview');

    if (!preview || !labourInput || !labourText || !finalText) {
        return;
    }

    const servicePrice = Number(preview.dataset.servicePrice) || 0;

    function updatePreview() {
        const labour = Number(labourInput.value);
        const validLabour = Number.isFinite(labour) && labour >= 0 ? labour : 0;

        labourText.textContent = formatEuro(validLabour);
        finalText.textContent = formatEuro(servicePrice + validLabour);
    }

    labourInput.addEventListener('input', updatePreview);
});
