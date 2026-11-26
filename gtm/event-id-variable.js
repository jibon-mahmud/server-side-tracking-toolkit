// GTM Custom JavaScript Variable: "JS - Event ID"
// Returns the event_id pushed to the dataLayer when there is one (e.g. "wc_1234" for purchases).
// Otherwise it creates a random ID and reuses it for the rest of this dataLayer event,
// so the Pixel tag and the server-side tag send the same value.
function () {
  var dlEventId = {{DLV - event_id}}; // Data Layer Variable reading "event_id"
  if (dlEventId) {
    return dlEventId;
  }
  var gtmEventId = {{Event ID}} || ''; // Built-in GTM variable (enable it under Variables)
  window.__jmEventIds = window.__jmEventIds || {};
  if (!window.__jmEventIds[gtmEventId]) {
    window.__jmEventIds[gtmEventId] =
      Date.now().toString(36) + '.' + Math.random().toString(36).slice(2, 10);
  }
  return window.__jmEventIds[gtmEventId];
}
