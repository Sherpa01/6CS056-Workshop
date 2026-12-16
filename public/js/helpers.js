// Small helpers shared by the pages that build table rows with JavaScript.

// Escape text before putting it inside HTML, so a value such as
// "<script>" is shown as text instead of being run by the browser.
function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

// The CSRF token from <meta name="csrf-token">, needed by POST/DELETE forms.
function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

// A delete button that works like the <x-delete-form> Blade component.
function deleteForm(action) {
    return `
        <form action="${action}" method="POST" class="inline-form"
              onsubmit="return confirm('Are you sure you want to delete this record?')">
            <input type="hidden" name="_token" value="${escapeHtml(csrfToken())}" autocomplete="off">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="btn">Delete</button>
        </form>
    `;
}
