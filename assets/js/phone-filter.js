(function () {
  'use strict';

  function initPhoneFilter() {
    var toggleBtn = document.getElementById('phone-filter-toggle-btn');
    var filterPanel = document.getElementById('phone-filter-card-panel');
    var caret = document.getElementById('phone-filter-caret');
    var closeBtn = document.getElementById('btn-phone-filter-close');

    if (!toggleBtn || !filterPanel) {
      console.warn('Phone filter elements not found in DOM.');
      return;
    }

    // Move filter panel into target element if target exists in DOM
    var targetContainer = document.getElementById('phone-filter-panel-target');
    if (targetContainer && filterPanel.parentElement !== targetContainer) {
      targetContainer.appendChild(filterPanel);
    }

    // Toggle filter panel expand/collapse
    function togglePanel(open) {
      var isHidden = filterPanel.style.display === 'none' || getComputedStyle(filterPanel).display === 'none';
      var shouldOpen = typeof open === 'boolean' ? open : isHidden;

      if (shouldOpen) {
        filterPanel.style.display = 'block';
        toggleBtn.classList.add('is-open');
        toggleBtn.setAttribute('aria-expanded', 'true');
        if (caret) caret.textContent = '▲';
      } else {
        filterPanel.style.display = 'none';
        toggleBtn.classList.remove('is-open');
        toggleBtn.setAttribute('aria-expanded', 'false');
        if (caret) caret.textContent = '▼';
      }
    }

    toggleBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      togglePanel();
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        togglePanel(false);
      });
    }

    // Handle Chip selections
    var chips = filterPanel.querySelectorAll('.filter-chip');
    chips.forEach(function (chip) {
      chip.addEventListener('click', function (e) {
        e.preventDefault();
        var rawTarget = chip.getAttribute('data-target');
        var cleanTarget = rawTarget.replace('_', '-');
        var value = chip.getAttribute('data-value');

        var hiddenInput = document.getElementById('filter-input-' + cleanTarget) || document.getElementById('filter-input-' + rawTarget);

        if (!hiddenInput) return;

        var isAlreadySelected = chip.classList.contains('is-selected');
        var groupChips = filterPanel.querySelectorAll('.filter-chip[data-target="' + rawTarget + '"]');

        if (isAlreadySelected) {
          chip.classList.remove('is-selected');
          hiddenInput.value = '';
        } else {
          groupChips.forEach(function (c) { c.classList.remove('is-selected'); });
          chip.classList.add('is-selected');
          hiddenInput.value = value;

          // If price range preset selected, clear custom min/max price inputs
          if (rawTarget === 'price_range' || rawTarget === 'price-range') {
            var minInput = filterPanel.querySelector('input[name="price_min"]');
            var maxInput = filterPanel.querySelector('input[name="price_max"]');
            if (minInput) minInput.value = '';
            if (maxInput) maxInput.value = '';
          }
        }
      });
    });

    // If user types in custom price min/max, deselect price range preset chips
    var priceMinInput = filterPanel.querySelector('input[name="price_min"]');
    var priceMaxInput = filterPanel.querySelector('input[name="price_max"]');

    function onCustomPriceInput() {
      var hiddenPriceRange = document.getElementById('filter-input-price-range') || document.getElementById('filter-input-price_range');
      if (hiddenPriceRange) hiddenPriceRange.value = '';
      var priceChips = filterPanel.querySelectorAll('.filter-chip[data-target="price_range"], .filter-chip[data-target="price-range"]');
      priceChips.forEach(function (c) { c.classList.remove('is-selected'); });
    }

    if (priceMinInput) priceMinInput.addEventListener('input', onCustomPriceInput);
    if (priceMaxInput) priceMaxInput.addEventListener('input', onCustomPriceInput);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPhoneFilter);
  } else {
    // Run after current execution stack so full DOM tree is rendered
    setTimeout(initPhoneFilter, 0);
  }
})();
