// Confirmation avant suppression
document.querySelectorAll('form.delete').forEach(f => {
  f.addEventListener('submit', e => {
    if (!confirm('Vraiment supprimer ?')) e.preventDefault();
  });
});
// Recherche dans le tableau
const search = document.getElementById('search');
if (search) {
  search.addEventListener('input', () => {
    const q = search.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(tr => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}
