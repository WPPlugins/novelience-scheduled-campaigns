/**
 * Opens eligible campaign dialogs once per browser session; an editor preview opens every time and is not counted.
 *
 * @author Novelience
 */
(function () {
  'use strict';

  document.querySelectorAll('dialog[data-novelience-campaign]').forEach(function (dialog) {
    if (!dialog.hasAttribute('data-novelience-campaign-preview')) {
      const key = dialog.getAttribute('data-novelience-campaign');
      try {
        if (window.sessionStorage.getItem(key)) return;
        window.sessionStorage.setItem(key, '1');
      } catch (error) {
        // Storage can be disabled; showing the campaign remains safe.
      }
    }

    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
      // Only a dialog opened with showModal() is modal; the fallback below leaves the page usable.
      dialog.setAttribute('aria-modal', 'true');
    } else {
      dialog.setAttribute('open', '');
    }
    dialog.dispatchEvent(new CustomEvent('novelience-campaign:opened', {bubbles: true}));
  });
})();
