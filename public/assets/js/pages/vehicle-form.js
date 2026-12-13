/* =====================================================================
   Add / Edit vehicle: writes the registration number in capital letters
   while the user types (the server saves it in capitals too).
   ===================================================================== */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const registration = document.getElementById('registration_number');

    if (!registration) {
        return;
    }

    registration.addEventListener('input', () => {
        const cursor = registration.selectionStart;
        registration.value = registration.value.toUpperCase();
        registration.setSelectionRange(cursor, cursor);
    });
});
