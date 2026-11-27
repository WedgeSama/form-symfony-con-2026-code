import { Controller } from '@hotwired/stimulus';

/*
 * Removes an entry of a collection from the page, with its button (the "removable_entry" blocks of the form theme).
 * The field is not submitted any more, and CollectionType (with "allow_delete") removes the entry from the data.
 */
export default class extends Controller {
    remove(event) {
        event.currentTarget.closest('[data-collection-entry]').remove();
    }
}
