(function () {
    const form = document.querySelector('.contact-form');
    const button = form.querySelector('button[type="submit"]');
    const status = form.querySelector('.contact-status');
    const success = document.querySelector('.contact-success');
    const fields = Array.from(form.querySelectorAll('[required]'));
    const { name, mail, text } = form.elements;
    const maxLength = Number(text.dataset.maxLength);

    function showError(field, message) {
        document.getElementById(field.id + '-error').textContent = message;
        if (message) field.setAttribute('aria-invalid', 'true');
        else field.removeAttribute('aria-invalid');
    }

    function showErrors(errors) {
        fields.forEach(field => showError(field, errors[field.name] || ''));
        const first = fields.find(field => errors[field.name]);
        if (first) first.focus();
        return Boolean(first);
    }

    // Обычный maxlength молча обрезает вставленный из буфера текст.
    function lengthError() {
        if (text.value.length > maxLength && Array.from(text.value).length > maxLength) {
            return 'Сократите сообщение до ' + maxLength + ' символов.';
        }
        return '';
    }

    function validate() {
        const errors = {};
        if (!/\p{L}/u.test(name.value)) errors.name = 'Укажите ваше имя.';
        if (!mail.validity.valid || !/@[^@]+\.[^@]+$/.test(mail.value)) {
            errors.mail = 'Укажите корректный адрес электронной почты.';
        }
        errors.text = /[^\p{Z}\p{C}]/u.test(text.value) ? lengthError() : 'Напишите сообщение.';
        return errors;
    }

    function sending(active) {
        button.disabled = active;
        button.setAttribute('aria-busy', String(active));
        fields.forEach(field => { field.readOnly = active; });
    }

    fields.forEach(field => field.addEventListener('input', () => {
        status.textContent = '';
        showError(field, field === text ? lengthError() : '');
    }));
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (button.disabled || form.hidden) return;
        status.textContent = '';
        if (showErrors(validate())) return;

        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 20000);
        sending(true);
        status.textContent = 'Отправляем сообщение…';
        try {
            const response = await fetch(form.action, {
                method: form.method,
                body: new FormData(form),
                signal: controller.signal,
                mode: 'same-origin'
            });
            const result = await response.json();
            if (response.ok && result.ok === true) {
                status.textContent = '';
                form.reset();
                form.hidden = true;
                success.hidden = false;
                success.focus();
            } else {
                status.textContent = result.message || 'Не удалось отправить сообщение. Попробуйте позже.';
                if (result.errors) showErrors(result.errors);
            }
        } catch {
            status.textContent = 'Не удалось подтвердить отправку. Проверьте соединение и попробуйте ещё раз.';
        } finally {
            clearTimeout(timeout);
            sending(false);
        }
    });

    form.noValidate = true;
    button.disabled = false;
})();
