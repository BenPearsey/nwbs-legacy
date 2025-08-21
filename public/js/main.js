document.addEventListener('DOMContentLoaded', function () {
    // Sidebar toggle functionality
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('hidden');
        });
    }

    // Mark notification as read and optionally redirect
window.markAsRead = function (notificationId, link) {
    fetch(`/notifications/${notificationId}/markAsRead`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.csrfToken,
            'Content-Type': 'application/json',
        },
    })
        .then(response => {
            if (response.ok) {
                console.log('Notification marked as read successfully.');

                // Find and update the notification element
                const notificationElement = document.querySelector(`li[data-notification-id="${notificationId}"]`);
                if (notificationElement) {
                    notificationElement.classList.add('notification-read');

                    // Optionally remove the notification element
                    if (!link || link === '#') {
                        notificationElement.remove();
                    }
                }

                // Redirect to the link if it's valid
                if (link && link !== '#') {
                    window.location.href = link;
                }
            } else {
                console.error('Failed to mark notification as read.');
            }
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
        });
};

window.deleteNotification = function (notificationId) {
    fetch(`/notifications/${notificationId}/delete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.csrfToken,
            'Content-Type': 'application/json',
        },
    })
        .then(response => {
            if (response.ok) {
                console.log('Notification deleted successfully.');
                const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
                if (notificationElement) {
                    notificationElement.remove(); // Remove the notification from the list
                }
            } else {
                console.error('Failed to delete notification.');
            }
        })
        .catch(error => {
            console.error('Error deleting notification:', error);
        });
};




    // Update commission calculation
    const basePriceInput = document.getElementById('basePriceInput');
    const shippingFeeInput = document.getElementById('shippingFeeInput');
    const processingFeeInput = document.getElementById('processingFeeInput');
    const calculatedCommissionElement = document.getElementById('calculatedCommission');

    if (basePriceInput && shippingFeeInput && processingFeeInput && calculatedCommissionElement) {
        const updateCommission = () => {
            // Parse input values or default to 0
            const basePrice = parseFloat(basePriceInput.value) || 0;
            const shippingFee = parseFloat(shippingFeeInput.value) || 0;
            const processingFee = parseFloat(processingFeeInput.value) || 0;

            // Calculate commission
            const commissionAmount = basePrice - shippingFee - processingFee;

            // Update displayed commission
            calculatedCommissionElement.textContent = commissionAmount.toFixed(2);
        };

        // Add event listeners for input changes
        basePriceInput.addEventListener('input', updateCommission);
        shippingFeeInput.addEventListener('input', updateCommission);
        processingFeeInput.addEventListener('input', updateCommission);
    }

    // Debug message to confirm the script is loaded
    console.log('main.js loaded successfully.');
});
