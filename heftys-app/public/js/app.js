// Menu mobile
const toggle = document.querySelector('.menu-toggle');
const nav = document.getElementById('main-nav');

if (toggle && nav) {
    toggle.addEventListener('click', () => {
        const isOpen = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen);
    });
}

// Les messages flash disparaissent après 4 secondes
document.querySelectorAll('[data-flash]').forEach((flash) => {
    setTimeout(() => flash.remove(), 4000);
});

// Commande : l'adresse n'est utile qu'en livraison
const addressField = document.getElementById('address-field');

if (addressField) {
    const radios = document.querySelectorAll('input[name="mode"]');
    const update = () => {
        const mode = document.querySelector('input[name="mode"]:checked')?.value;
        addressField.hidden = mode !== 'livraison';
    };
    radios.forEach((radio) => radio.addEventListener('change', update));
    update();
}

// Confirmation avant une suppression
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
