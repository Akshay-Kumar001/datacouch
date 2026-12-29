const menuButton = document.querySelector('.menu-btn');
const nav = document.querySelector('#nav');
const dropdowns = Array.from(nav.querySelectorAll('.dropdown'));
const desktopHover = window.matchMedia('(min-width: 992px) and (hover: hover)');

function setDropdown(dropdown, open) {
    const toggle = dropdown.querySelector('.dropdown-toggle');

    dropdown.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
}

function closeDropdown(dropdown) {
    dropdown.querySelectorAll('.dropdown').forEach(child => setDropdown(child, false));
    setDropdown(dropdown, false);
}

function closeDropdowns() {
    dropdowns.forEach(dropdown => setDropdown(dropdown, false));
}

function closeSiblingDropdowns(dropdown) {
    Array.from(dropdown.parentElement.children)
        .filter(sibling => sibling !== dropdown && sibling.classList.contains('dropdown'))
        .forEach(closeDropdown);
}

function setMenu(open) {
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menuButton.textContent = open ? '×' : '☰';
    nav.classList.toggle('open', open);
    document.body.classList.toggle('menu-open', open);

    if (!open) {
        closeDropdowns();
    }
}

menuButton.addEventListener('click', () => {
    setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
});

nav.addEventListener('click', event => {
    if (event.target.closest('a')) {
        setMenu(false);
    }
});

dropdowns.forEach(dropdown => {
    const toggle = dropdown.querySelector('.dropdown-toggle');

    toggle.addEventListener('click', () => {
        if (dropdown.classList.contains('is-open')) {
            closeDropdown(dropdown);
            return;
        }

        closeSiblingDropdowns(dropdown);
        setDropdown(dropdown, true);
    });

    dropdown.addEventListener('mouseenter', () => {
        if (!desktopHover.matches) {
            return;
        }

        closeSiblingDropdowns(dropdown);
        setDropdown(dropdown, true);
    });

    dropdown.addEventListener('mouseleave', () => {
        if (desktopHover.matches && !dropdown.contains(document.activeElement)) {
            closeDropdown(dropdown);
        }
    });
});

document.addEventListener('click', event => {
    if (!event.target.closest('.dropdown')) {
        closeDropdowns();
    }
});

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') {
        return;
    }

    if (nav.classList.contains('open')) {
        setMenu(false);
        menuButton.focus();
        return;
    }

    closeDropdowns();
});
