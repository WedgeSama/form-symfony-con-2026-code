import { Controller } from '@hotwired/stimulus';

/*
 * Adds an entry to a PolymorphicCollectionType, from the prototype of the type of the button.
 * The markup comes from the "polymorphic_collection_widget" block of the form theme: one "data-prototype-<name>"
 * attribute for each entry type. Removing an entry is done by the "collection-remove" controller.
 */
export default class extends Controller {
    static targets = ['entries'];
    static values = { next: Number };

    add(event) {
        const prototype = this.element.getAttribute(`data-prototype-${event.params.type}`);
        if (prototype === null) {
            return;
        }

        // The index only goes up, so an entry that is removed from the page never gives its name to a new one.
        this.entriesTarget.insertAdjacentHTML('beforeend', prototype.replaceAll('__name__', this.nextValue++));
    }
}
