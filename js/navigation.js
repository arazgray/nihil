const button = document.querySelector('#sidebarnav button');
const panel = document.getElementById('pageslide');
const sidebar = document.getElementById('sidebar');

if (button && panel && sidebar) {
    function setOpen(open) {
        button.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        panel.style.display = open ? 'block' : 'none';
        panel.style.left = '0';
        sidebar.style.display = open ? 'block' : 'none';
        document.body.style.position = open ? 'relative' : '';
        document.body.style.left = open ? `${panel.offsetWidth}px` : '';
    }
    button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            button.focus();
        }
    });
}
