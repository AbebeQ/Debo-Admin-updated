
// --- Shared Helper Functions ---

var sharedCreateModal = null; // Store modal instance globally

function getCreateModal() {
    if (!sharedCreateModal) {
        var el = document.getElementById('createConferenceModal');
        if (el) sharedCreateModal = new bootstrap.Modal(el);
    }
    return sharedCreateModal;
}

function openCreateModal() {
    safeLog('Opening create conference modal...');

    // Load form via AJAX
    // Note: URL should be passed from template via data attribute
    const createUrl = document.getElementById('calendar')?.dataset?.createUrl || '/calendar/event/create';
    fetch(createUrl, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (data && data.content) {
                document.getElementById('conferenceModalContent').innerHTML = data.content;
                initializeConferenceForm();
                getCreateModal()?.show();
            }
        })
        .catch(error => {
            console.error('Error loading form:', error);
            showNotification('Error loading form', 'error');
        });
}

function initializeConferenceForm() {
    const form = document.getElementById('conferenceForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(form);

            const createUrl = document.getElementById('calendar')?.dataset?.createUrl || '/calendar/event/create';
            fetch(createUrl, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Refresh calendar logic
                        // If eth calendar:
                        if (window.ethCalendarInstance) {
                            // Ideally re-fetch events or manually add
                            // For simplicity, reload page or re-fetch.
                            // Let's refetch (lazy)
                            window.location.reload();
                        } else {
                            // FullCalendar
                            // Try to find calendar instance if exposed, otherwise reload
                            window.location.reload();
                        }
                        getCreateModal()?.hide();
                        showNotification('Conference created successfully!', 'success');
                    }
                })
                .catch(err => console.error(err));
        });
    }
}

function deleteEvent(eventId) {
    if (!eventId) return;

    fetch(`/calendar/event/${eventId}/delete`, {
        method: 'DELETE',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('Event deleted successfully!', 'success');
                setTimeout(() => window.location.reload(), 500); // Simple refresh
            }
        })
        .catch(err => console.error(err));
}

function showNotification(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alert = document.createElement('div');
    alert.className = `alert ${alertClass} alert-dismissible fade show`;
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    const container = document.querySelector('.calendar-container');
    if (container) {
        container.prepend(alert);
        setTimeout(() => alert.remove(), 5000);
    }
}
