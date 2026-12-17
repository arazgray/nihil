const button = document.querySelector('#sidebarnav button');
const panel = document.getElementById('pageslide');
const close = document.getElementById('close-panel');

if (button && panel && close) {
    function setOpen(open) {
        button.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        panel.inert = !open;
        if (open) close.focus();
        else button.focus();
    }
    button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
    close.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
        }
    });
    document.addEventListener('click', event => {
        if (!panel.inert && !panel.contains(event.target) && !button.contains(event.target)) setOpen(false);
    });
    matchMedia('(min-width: 992px)').addEventListener('change', event => {
        if (event.matches && !panel.inert) setOpen(false);
    });
}
