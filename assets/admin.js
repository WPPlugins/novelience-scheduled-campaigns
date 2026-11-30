/**
 * Checks the campaign period while it is typed: the end must be after the start. In the block editor, saving is locked
 * and an error notice is shown until the dates are corrected; an empty period stays allowed (the campaign is then inactive).
 *
 * @author Novelience
 */
(function () {
  'use strict';

  const starts = document.getElementById('novelience-campaign-starts');
  const ends = document.getElementById('novelience-campaign-ends');
  const error = document.getElementById('novelience-campaign-schedule-error');
  if (!starts || !ends || !error) return;
  const editor = window.wp && window.wp.data && typeof window.wp.data.dispatch === 'function' ? window.wp.data : null;

  function check() {
    ends.min = starts.value;
    const invalid = starts.value !== '' && ends.value !== '' && ends.value <= starts.value;
    error.hidden = !invalid;
    ends.setAttribute('aria-invalid', invalid ? 'true' : 'false');
    let posts = null;
    let notices = null;
    try {
      posts = editor ? editor.dispatch('core/editor') : null;
      notices = editor ? editor.dispatch('core/notices') : null;
    } catch (unavailable) {
      // Classic editor: the inline message and the server-side check are enough.
    }
    if (!posts) return;
    if (invalid) {
      if (posts.lockPostSaving) posts.lockPostSaving('novelience-scheduled-campaigns-schedule');
      if (notices && notices.createNotice) notices.createNotice('error', error.textContent, {id: 'novelience-scheduled-campaigns-schedule', isDismissible: false});
    } else {
      if (posts.unlockPostSaving) posts.unlockPostSaving('novelience-scheduled-campaigns-schedule');
      if (notices && notices.removeNotice) notices.removeNotice('novelience-scheduled-campaigns-schedule');
    }
  }

  starts.addEventListener('input', check);
  ends.addEventListener('input', check);
  starts.addEventListener('change', check);
  ends.addEventListener('change', check);
  check();
})();
