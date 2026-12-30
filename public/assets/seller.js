(function () {
    const modal = document.getElementById('seller-confirm-modal');
    if (!modal) return;

    const message = document.getElementById('seller-confirm-message');
    const cancelButton = modal.querySelector('[data-confirm-cancel]');
    const acceptButton = modal.querySelector('[data-confirm-accept]');
    let pendingForm = null;
    let pendingSubmitter = null;
    let approvedSubmitter = null;
    let closing = false;
    let closingTimer = null;

    function closeModal(restoreFocus, afterClose) {
        if (modal.hidden || closing) return;

        closing = true;
        modal.classList.add('is-closing');

        function finishClosing() {
            window.clearTimeout(closingTimer);
            modal.removeEventListener('animationend', handleAnimationEnd);
            modal.hidden = true;
            modal.classList.remove('is-closing');
            closing = false;
            if (restoreFocus && pendingSubmitter) pendingSubmitter.focus();
            pendingForm = null;
            pendingSubmitter = null;
            if (afterClose) afterClose();
        }

        function handleAnimationEnd(event) {
            if (event.target === modal && event.animationName === 'seller-confirm-fade-out') {
                finishClosing();
            }
        }

        modal.addEventListener('animationend', handleAnimationEnd);
        closingTimer = window.setTimeout(finishClosing, 240);
    }

    document.addEventListener('submit', function (event) {
        const submitter = event.submitter;
        if (!submitter || !submitter.dataset.confirmMessage) return;
        if (submitter === approvedSubmitter) {
            approvedSubmitter = null;
            return;
        }

        event.preventDefault();
        pendingForm = event.target;
        pendingSubmitter = submitter;
        message.textContent = submitter.dataset.confirmMessage;
        modal.hidden = false;
        modal.classList.remove('is-closing');
        cancelButton.focus();
    });

    cancelButton.addEventListener('click', function () {
        closeModal(true);
    });

    acceptButton.addEventListener('click', function () {
        if (!pendingForm || !pendingSubmitter) return;

        const form = pendingForm;
        const submitter = pendingSubmitter;
        closeModal(false, function () {
            approvedSubmitter = submitter;
            form.requestSubmit(submitter);
            if (approvedSubmitter === submitter) approvedSubmitter = null;
        });
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal(true);
    });

    document.addEventListener('keydown', function (event) {
        if (modal.hidden) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal(true);
        } else if (event.key === 'Tab') {
            event.preventDefault();
            (event.shiftKey ? acceptButton : cancelButton).focus();
        }
    });
})();
