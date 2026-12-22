const burger = document.querySelector('.burger');
const nav = document.querySelector('nav');
burger.addEventListener('click', () => burger.setAttribute('aria-expanded', nav.classList.toggle('open')));

document.querySelector('#search')?.addEventListener('input', (e) => {
  const value = e.target.value.toLowerCase();
  document.querySelectorAll('.item').forEach((card) => { card.hidden = !card.textContent.toLowerCase().includes(value); });
});

document.querySelectorAll('[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => {
  if (!confirm(form.dataset.confirm)) e.preventDefault();
}));
