// public/js/drama.js

const modalOverlay = document.getElementById('modalOverlay');
const dramaForm    = document.getElementById('dramaForm');
const dramaText    = document.getElementById('dramaText');
const charCount    = document.getElementById('charCount');
const modalTitle   = document.getElementById('modalTitle');
const delOverlay   = document.getElementById('delOverlay');

let pendingDeleteForm = null;


document.querySelectorAll('.btn-open-modal').forEach(btn => {
    btn.addEventListener('click', () => {
        modalTitle.textContent = 'novo drama 🔥';
        dramaForm.action = '/drama';
        document.getElementById('formMethod').value = 'POST';

        if (dramaText) dramaText.value = '';
        if (charCount) charCount.textContent = '0';

        modalOverlay?.classList.add('open');
    });
});


document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-edit');
    if (!btn) return;

    const { id, content, badge } = btn.dataset;

    modalTitle.textContent = 'editar drama ✏️';
    dramaForm.action = `/drama/${id}`;
    document.getElementById('formMethod').value = 'PUT';

    if (dramaText) dramaText.value = content;
    document.getElementById('dramaLevel').value = badge;

    if (charCount) charCount.textContent = content.length;

    modalOverlay.classList.add('open');
});


['btnCloseModal','btnCancelModal'].forEach(id => {
    document.getElementById(id)?.addEventListener('click', () => {
        modalOverlay?.classList.remove('open');
    });
});

modalOverlay?.addEventListener('click', e => {
    if (e.target === modalOverlay) {
        modalOverlay.classList.remove('open');
    }
});


dramaText?.addEventListener('input', () => {
    if (charCount) charCount.textContent = dramaText.value.length;
});


document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-del-trigger');
    if (!btn) return;

    pendingDeleteForm = btn.closest('form');
    delOverlay.classList.add('open');
});

document.getElementById('btnDelCancel')?.addEventListener('click', () => {
    delOverlay?.classList.remove('open');
    pendingDeleteForm = null;
});

document.getElementById('btnDelConfirm')?.addEventListener('click', () => {
    pendingDeleteForm?.submit();
});


document.querySelectorAll('.btn-react').forEach(btn => {
    btn.addEventListener('click', async () => {
        const { id, type } = btn.dataset;

        try {
                  const res = await fetch(`/drama/${id}/react`, {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document
                  .querySelector('meta[name="csrf-token"]')
                  ?.getAttribute('content'),
          },
          body: JSON.stringify({ type }),
      });

            const data = await res.json();
            btn.querySelector('span').textContent = data.count;
        } catch (err) {
            console.error('Erro ao reagir:', err);
        }
    });
});


function showToast(msg) {
    const t = document.getElementById('toast');
    if (!t) return;

    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');

    setTimeout(() => t.classList.remove('show'), 2800);
}