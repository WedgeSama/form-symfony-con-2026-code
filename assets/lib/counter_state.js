/**
 * State of a character counter, the same rules as CharacterCounterExtension::state():
 * - "long": more characters than the maximum;
 * - "short": less characters than the minimum;
 * - "valid": the minimum is reached;
 * - "neutral": no minimum, and the maximum is not exceeded.
 *
 * @param {number} length
 * @param {number|null} min
 * @param {number|null} max
 * @returns {'neutral'|'valid'|'short'|'long'}
 */
export function counterState(length, min, max) {
    if (max !== null && length > max) {
        return 'long';
    }
    if (min !== null && length < min) {
        return 'short';
    }

    return min !== null ? 'valid' : 'neutral';
}

/**
 * Length in characters (code points), like mb_strlen() on the server.
 *
 * @param {string} value
 * @returns {number}
 */
export function characterLength(value) {
    return [...value].length;
}
