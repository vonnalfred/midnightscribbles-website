$(function() {
    // Add smooth scrolling
    $('a[href*="#"]').on('click', function(e) {
        if (this.hash) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: $(this.hash).offset().top }, 800);
        }
    });
});