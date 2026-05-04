document.addEventListener('submit', (event) => {
  const form = event.target;
  const message = form.dataset.confirm;

  if (message && !window.confirm(message)) {
    event.preventDefault();
  }
});

const filterForm = document.querySelector('.filters');
if (filterForm) {
  const controls = filterForm.querySelectorAll('input[name="search"], select[name="department"]');
  controls.forEach((control) => {
    control.addEventListener('change', () => filterForm.requestSubmit());
  });
}
