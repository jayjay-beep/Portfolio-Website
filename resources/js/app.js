document.addEventListener('DOMContentLoaded', () => {
	const menuButton = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('.main-nav');

	if (menuButton && navigation) {
		menuButton.addEventListener('click', () => {
			const open = menuButton.getAttribute('aria-expanded') === 'true';
			menuButton.setAttribute('aria-expanded', String(!open));
			navigation.classList.toggle('is-open', !open);
			document.body.classList.toggle('menu-open', !open);
		});
		navigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
			menuButton.setAttribute('aria-expanded', 'false');
			navigation.classList.remove('is-open');
			document.body.classList.remove('menu-open');
		}));
	}

	const buttons = document.querySelectorAll('[data-filter]');
	const cards = document.querySelectorAll('.project-card[data-category]');
	buttons.forEach((button) => button.addEventListener('click', () => {
		const filter = button.dataset.filter;
		buttons.forEach((item) => item.classList.toggle('is-active', item === button));
		cards.forEach((card) => { card.hidden = filter !== 'all' && card.dataset.category !== filter; });
	}));
});
