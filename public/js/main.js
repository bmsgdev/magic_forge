// Frontend interactions for the MVC project
console.log('Project MVC Loaded Successfully!');

// Add simple tooltips activation (if needed) or Bootstrap specific JS
document.addEventListener('DOMContentLoaded', function () {
    // Initializing tooltips if any
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
