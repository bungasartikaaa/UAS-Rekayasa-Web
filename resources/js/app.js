//
import 'bootstrap';


const hamburgerMenu = document.getElementById('hamburgerMenu');
const fashionNavLinks = document.getElementById('fashionNavLinks');

if (hamburgerMenu && fashionNavLinks) {
    hamburgerMenu.addEventListener('click', function () {
        const isOpen = fashionNavLinks.classList.toggle('active');

        hamburgerMenu.classList.toggle('active', isOpen);
        hamburgerMenu.setAttribute('aria-expanded', isOpen);
    });
}
