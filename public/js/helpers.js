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

// Tailwind classes shared by rows built in JavaScript, matching the Blade rows.
const tableCell = 'px-4 py-3 whitespace-nowrap text-gray-700';
const tableLink = 'font-medium text-blue-600 hover:text-blue-800 hover:underline';

// A delete button that looks and works like the <x-delete-form> Blade component.
function deleteForm(action) {
    return `
        <form action="${action}" method="POST" class="inline-form inline"
              onsubmit="return confirm('Are you sure you want to delete this record?')">
            <input type="hidden" name="_token" value="${escapeHtml(csrfToken())}" autocomplete="off">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md font-medium whitespace-nowrap transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 px-3 py-1.5 text-xs bg-red-600 text-white shadow-sm hover:bg-red-700 focus-visible:ring-red-500">Delete</button>
        </form>
    `;
}
