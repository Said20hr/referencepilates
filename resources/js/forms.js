/**
 * Sign-in, sign-up and password forms (<form data-rp-form>):
 *  - messages in French under each field, instead of the browser's own bubbles;
 *  - one submission at a time, with a visible waiting state on the button.
 * The server still validates everything; this only gives the answer sooner.
 */
const MESSAGES = {
    valueMissing: 'Ce champ est obligatoire.',
    checkbox: 'Veuillez cocher cette case pour continuer.',
    typeMismatch: 'Veuillez saisir une adresse e-mail valide, par exemple nom@exemple.fr.',
    tooShort: (input) => `${input.minLength} caractères minimum.`,
    mismatch: 'Les deux mots de passe ne correspondent pas.',
};

function messageFor(input) {
    const v = input.validity;
    if (v.valueMissing) return input.dataset.required || (input.type === 'checkbox' ? MESSAGES.checkbox : MESSAGES.valueMissing);
    if (v.typeMismatch || v.badInput || v.patternMismatch) return MESSAGES.typeMismatch;
    if (v.tooShort) return MESSAGES.tooShort(input);
    const other = input.dataset.same && input.form.elements[input.dataset.same];
    if (other && other.value !== input.value) return MESSAGES.mismatch;

    return '';
}

function show(input, text) {
    const id = `${input.id || input.name}-erreur`;
    let line = document.getElementById(id);

    if (!text) {
        input.removeAttribute('aria-invalid');
        if (line) { line.remove(); input.removeAttribute('aria-describedby'); }
        return;
    }
    if (!line) {
        line = document.createElement('p');
        line.id = id;
        line.className = 'rp-field-error';
        (input.closest('[data-field]') || input.parentElement).append(line);
    }
    // The server's answer about this field is replaced by the current one.
    input.closest('[data-field]')?.querySelectorAll('[data-server-error]').forEach((el) => el.remove());
    line.textContent = text;
    input.setAttribute('aria-invalid', 'true');
    input.setAttribute('aria-describedby', id);
}

export function initForms() {
    document.querySelectorAll('form[data-rp-form]').forEach((form) => {
        const button = form.querySelector('button[type="submit"]');
        const fields = () => [...form.elements].filter((el) => el.willValidate && el.name);
        form.noValidate = true;

        const setBusy = (busy) => {
            form.dataset.busy = busy ? '1' : '';
            if (!button) return;
            button.setAttribute('aria-busy', busy);
            button.classList.toggle('is-busy', busy);
            const label = button.querySelector('.rp-btn__main') || button;
            if (busy) { label.dataset.idle = label.textContent; label.textContent = button.dataset.busyText || 'Envoi en cours…'; }
            else if (label.dataset.idle) { label.textContent = label.dataset.idle; delete label.dataset.idle; }
        };

        form.addEventListener('submit', (e) => {
            if (form.dataset.busy) { e.preventDefault(); return; }

            const wrong = fields().filter((el) => { const text = messageFor(el); show(el, text); return text; });
            if (wrong.length) {
                e.preventDefault();
                wrong[0].focus();
                return;
            }
            setBusy(true);
        });

        // Once a field is marked, its message follows what the visitor types.
        ['input', 'change'].forEach((name) => form.addEventListener(name, (e) => {
            if (e.target.getAttribute?.('aria-invalid') === 'true') show(e.target, messageFor(e.target));
        }));

        // Coming back with the browser's "previous" button must not leave the form blocked.
        window.addEventListener('pageshow', (e) => { if (e.persisted) setBusy(false); });
    });
}
