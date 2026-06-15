/**
 * Devify Sections — sections.js
 *
 * Progressive enhancement for the FAQ accordion. Markup is fully readable
 * without JS; this adds open/close behaviour and keeps aria-expanded synced.
 * Event delegation means it covers any number of accordions, including ones
 * rendered live in the Elementor editor preview.
 *
 * Author: Saad Sohail · https://devify.digital · GPL-2.0-or-later
 */
(function () {
  'use strict';

  function toggle(trigger) {
    var item = trigger.closest('.dvs-faq__item');
    if (!item) {
      return;
    }
    var open = item.classList.toggle('is-open');
    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('.dvs-faq__trigger');
    if (trigger) {
      toggle(trigger);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' && e.key !== ' ' && e.key !== 'Spacebar') {
      return;
    }
    var trigger = e.target.closest('.dvs-faq__trigger');
    if (trigger) {
      e.preventDefault();
      toggle(trigger);
    }
  });
})();
