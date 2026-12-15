{{-- A local checkout without Algolia credentials can still search the guide titles. --}}
<button class="DocSearch-Button" aria-label="Search documentation" aria-keyshortcuts="Control+k Meta+k /">
    <span class="DocSearch-Button-Container"><x-icon name="search"/></span>
    <span class="DocSearch-Button-Placeholder">Search documentation</span>
</button>
<dialog id="guide-search" aria-label="Search documentation">
    <form method="dialog">
        <x-icon name="search"/>
        <input type="search" autofocus placeholder="Search guides" aria-label="Search guides">
        <button aria-label="Close search" type="submit"><x-icon name="close"/></button>
    </form>
    <div aria-live="polite"></div>
</dialog>
