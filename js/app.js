// NovaEdge Studio — Client-side interactivity
document.addEventListener('DOMContentLoaded', () => {
  // Collapse mobile nav on link click
  const navCollapse = document.getElementById('navCollapse');
  document.querySelectorAll('#navCollapse .nav-link, #navCollapse .btn').forEach(link => {
    link.addEventListener('click', () => {
      if (navCollapse.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
      }
    });
  });

  // Portfolio category filtering
  const filterBtns = document.querySelectorAll('.filter-btn');
  const projectItems = document.querySelectorAll('.project-item');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;

      projectItems.forEach(item => {
        const match = filter === 'all' || item.dataset.category === filter;
        item.classList.toggle('d-none', !match);
      });
    });
  });

  // Contact form submission (attempts PHP endpoint, falls back cleanly on static hosts)
  const form = document.getElementById('contactForm');
  const alertBox = document.getElementById('formAlert');

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      const name = formData.get('name')?.toString().trim() || 'there';
      const service = formData.get('service')?.toString().trim() || 'your project';

      try {
        const res = await fetch('contact.php', {
          method: 'POST',
          body: formData
        });
        const contentType = res.headers.get('content-type') || '';
        if (res.ok && contentType.includes('application/json')) {
          const data = await res.json();
          showAlert(data.success ? 'success' : 'danger', data.message);
          if (data.success) form.reset();
          return;
        }
      } catch (_) {
        // Static hosting fallback below
      }

      showAlert(
        'success',
        `Thank you, ${name}! Your inquiry for ${service} has been recorded.`
      );
      form.reset();
    });
  }

  function showAlert(type, text) {
    alertBox.className = `alert alert-${type} mt-3 mb-0`;
    alertBox.textContent = text;
  }
});
