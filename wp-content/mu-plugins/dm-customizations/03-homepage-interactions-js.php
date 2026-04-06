<?php
/**
 * Diesel Marketplace - Homepage Interactions JS
 * Migrated from WPCode Snippet #33
 */
if (!defined('ABSPATH')) exit;

add_action('wp_footer', function() {
?>
<script id="dm-homepage-interactions">
// Diesel Marketplace - Homepage Interactions
// Wrapped in DOMContentLoaded since WPCode loads in <head>
document.addEventListener('DOMContentLoaded', function() {

  // Scroll Reveal Animation
  var reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function(el) { observer.observe(el); });
  }

  // Header scroll effect
  var header = document.querySelector('header');
  if (header) {
    window.addEventListener('scroll', function() {
      header.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  // Live activity bar text rotation
  var messages = [
    '<strong>2,847</strong> diesel trucks listed nationwide',
    '<strong>Jake from Houston</strong> just listed a 2022 F-350',
    '<strong>127</strong> new listings this week',
    '<strong>Sarah from Phoenix</strong> saved a RAM 3500 to favorites',
    '<strong>$67,500</strong> — average listing sold this month'
  ];
  var idx = 0;
  var liveEl = document.querySelector('.live-scroll');
  if (liveEl) {
    setInterval(function() {
      idx = (idx + 1) % messages.length;
      liveEl.style.opacity = '0';
      setTimeout(function() {
        liveEl.innerHTML = messages[idx];
        liveEl.style.opacity = '1';
      }, 400);
    }, 4000);
  }

  // Advanced Filters Toggle
  var advBtn = document.querySelector('.advanced-toggle-btn');
  if (advBtn) {
    advBtn.addEventListener('click', function() {
      this.classList.toggle('open');
      var filters = document.getElementById('advFilters');
      if (filters) filters.classList.toggle('show');
    });
  }

  // Favorites toggle on listing cards
  document.querySelectorAll('.card-save').forEach(function(el) {
    el.addEventListener('click', function() {
      this.classList.toggle('active');
    });
  });

  // VIN input formatting
  var vinInput = document.querySelector('.vin-search-row input');
  if (vinInput) {
    vinInput.addEventListener('input', function() {
      this.value = this.value.replace(/[^A-HJ-NPR-Z0-9]/gi, '').toUpperCase();
    });
  }

  // Zip code input (numbers only)
  var zipInput = document.querySelector('.search-field input[maxlength="5"]');
  if (zipInput) {
    zipInput.addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
  }

});
</script>
<?php
}, 20);
