/* =====================================================================
   Book a service: the date picker does not offer times in the past.
   (The server checks this again, so it is only a convenience.)
   ===================================================================== */

'use strict';

/**
 * Current local date and time in the format used by <input type="datetime-local">,
 * for example "2026-12-20T14:30".
 */
function nowForDateTimeInput() {
    const now = new Date();
    const pad = (number) => String(number).padStart(2, '0');

    return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`
        + `T${pad(now.getHours())}:${pad(now.getMinutes())}`;
}

document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('appointment_date');

    if (dateInput) {
        dateInput.min = nowForDateTimeInput();
    }
});
