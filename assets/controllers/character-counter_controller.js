import { Controller } from '@hotwired/stimulus';
import { characterLength, counterState } from '../lib/counter_state.js';

/*
 * Updates the character counter of a form row while the user types.
 * The markup comes from the form theme (templates/form/theme.html.twig).
 */
export default class extends Controller {
    static targets = ['input', 'counter', 'current', 'status'];
    static values = {
        min: Number,
        max: Number,
        validLabel: String,
        shortLabel: String,
        longLabel: String,
    };

    connect() {
        this.update();
    }

    update() {
        const length = characterLength(this.inputTarget.value);
        const state = counterState(
            length,
            this.hasMinValue ? this.minValue : null,
            this.hasMaxValue ? this.maxValue : null,
        );

        this.currentTarget.textContent = length;
        this.counterTarget.dataset.state = state;
        // The status is read by screen readers only when it changes, so not after each key.
        this.statusTarget.textContent = {
            valid: this.validLabelValue,
            short: this.shortLabelValue,
            long: this.longLabelValue,
        }[state] ?? '';
    }
}
