// ---------- Mobile nav toggle ----------
const navToggle = document.getElementById('navToggle');
const mainNav = document.getElementById('mainNav');
if (navToggle) {
  navToggle.addEventListener('click', () => mainNav.classList.toggle('open'));
}

// ---------- Register page: switch fields based on role ----------
function initRoleToggle() {
  const roleInputs = document.querySelectorAll('input[name="role"]');
  const lawyerFields = document.getElementById('lawyerFields');
  if (!roleInputs.length || !lawyerFields) return;

  function update() {
    const selected = document.querySelector('input[name="role"]:checked');
    if (selected && selected.value === 'lawyer') {
      lawyerFields.classList.add('active');
    } else {
      lawyerFields.classList.remove('active');
    }
  }
  roleInputs.forEach(input => input.addEventListener('change', update));
  update();
}
document.addEventListener('DOMContentLoaded', initRoleToggle);

// ---------- Document search page: live filter ----------
function initDocSearch() {
  const searchInput = document.getElementById('docSearchInput');
  const cards = document.querySelectorAll('.doc-card');
  const chips = document.querySelectorAll('.filter-chips button');
  if (!searchInput && !chips.length) return;

  function applyFilter() {
    const term = (searchInput?.value || '').toLowerCase();
    const activeChip = document.querySelector('.filter-chips button.active');
    const activeCategory = activeChip ? activeChip.dataset.category : 'all';

    cards.forEach(card => {
      const text = card.innerText.toLowerCase();
      const category = card.dataset.category || 'all';
      const matchesText = text.includes(term);
      const matchesCategory = activeCategory === 'all' || category === activeCategory;
      card.style.display = (matchesText && matchesCategory) ? '' : 'none';
    });
  }

  if (searchInput) searchInput.addEventListener('input', applyFilter);
  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
      applyFilter();
    });
  });
}
document.addEventListener('DOMContentLoaded', initDocSearch);

// ---------- Simple client-side form validation feedback ----------
function initFormValidation() {
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', (e) => {
      let valid = true;
      form.querySelectorAll('[required]').forEach(field => {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = '#9E1B32';
        } else {
          field.style.borderColor = '';
        }
      });
      const pass = form.querySelector('input[name="password"]');
      const confirm = form.querySelector('input[name="confirm_password"]');
      if (pass && confirm && confirm.value && pass.value !== confirm.value) {
        valid = false;
        confirm.style.borderColor = '#9E1B32';
        alert('Passwords do not match.');
      }
      if (!valid) e.preventDefault();
    });
  });
}
document.addEventListener('DOMContentLoaded', initFormValidation);
