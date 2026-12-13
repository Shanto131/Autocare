/* =====================================================================
   Contact page: shows how many characters the message has, e.g. "125 / 2000".
   ===================================================================== */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const message = document.getElementById('message');
    const counter = document.getElementById('message-counter');

    if (!message || !counter) {
        return;
    }

    const maxLength = Number(message.getAttribute('maxlength')) || 2000;

    function updateCounter() {
        counter.textContent = `${message.value.length} / ${maxLength} characters`;
    }

    message.addEventListener('input', updateCounter);
    updateCounter();
});
