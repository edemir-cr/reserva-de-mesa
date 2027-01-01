const pedido = document.getElementById('pedido');
if (pedido) {
  const somar = () => { let t = 0; pedido.querySelectorAll('[data-preco]').forEach(i => t += (+i.value || 0) * i.dataset.preco);
    document.getElementById('total').textContent = t.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'}); };
  pedido.addEventListener('click', e => { const p = e.target.dataset.passo; if (!p) return;
    const i = e.target.parentNode.querySelector('input'); i.value = Math.min(+i.max, Math.max(0, (+i.value || 0) + +p)); somar(); });
  pedido.addEventListener('input', somar); somar();
}
document.querySelectorAll('[data-confirmar]').forEach(b => b.addEventListener('click', e => { if (!confirm(b.dataset.confirmar)) e.preventDefault(); }));
if ('serviceWorker' in navigator) navigator.serviceWorker.register('sw.js').catch(() => {});
