/* =====================================================================
   Admin reports: the "Print report" button opens the browser's print dialog.
   The print layout itself is in assets/css/pages/reports.css.
   ===================================================================== */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const printButton = document.getElementById('print-report-button');

    if (printButton) {
        printButton.addEventListener('click', () => window.print());
    }
});
