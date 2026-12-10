const knapp = document.querySelector('.menyknapp');
const meny = document.getElementById('huvudmeny');
knapp.addEventListener('click', () => {
  const oppen = meny.classList.toggle('oppen');
  knapp.setAttribute('aria-expanded', oppen);
});
