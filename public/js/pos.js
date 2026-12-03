// POS Kasir - Cart logic
const rupiah = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);
let cart = [];
let paymentMethod = 'cash';

const cartItemsEl = document.getElementById('cartItems');
const cartEmptyEl = document.getElementById('cartEmpty');
const cartCountEl = document.getElementById('cartCount');
const subtotalText = document.getElementById('subtotalText');
const totalText = document.getElementById('totalText');
const discountInput = document.getElementById('discountInput');
const paidInput = document.getElementById('paidInput');
const changeText = document.getElementById('changeText');
const checkoutBtn = document.getElementById('checkoutBtn');

let activeCat = 'all';
document.querySelectorAll('.cat-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        activeCat = btn.dataset.cat;
        document.querySelectorAll('.cat-btn').forEach(b => {
            b.className = b.dataset.cat === activeCat
                ? 'cat-btn px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap bg-indigo-600 text-white'
                : 'cat-btn px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap bg-slate-100 text-slate-600 hover:bg-slate-200';
        });
        filterProducts();
    });
});
document.getElementById('searchInput').addEventListener('input', filterProducts);

function filterProducts() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    let visible = 0;
    document.querySelectorAll('.product-card').forEach(card => {
        const matchCat = activeCat === 'all' || card.dataset.cat === activeCat;
        const matchQ = card.dataset.name.toLowerCase().includes(q) || card.dataset.sku.toLowerCase().includes(q);
        const show = matchCat && matchQ;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('emptyState').classList.toggle('hidden', visible > 0);
}

document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', () => {
        const id = card.dataset.id;
        const stock = parseInt(card.dataset.stock);
        const existing = cart.find(i => i.id === id);
        if (existing) {
            if (existing.qty >= stock) return alert('Stok tidak mencukupi.');
            existing.qty++;
        } else {
            cart.push({ id, name: card.dataset.name, price: parseFloat(card.dataset.price), qty: 1, stock });
        }
        renderCart();
    });
});

function renderCart() {
    cartCountEl.textContent = cart.reduce((s, i) => s + i.qty, 0) + ' item';
    cartEmptyEl.style.display = cart.length ? 'none' : 'flex';
    cartItemsEl.querySelectorAll('.cart-row').forEach(el => el.remove());

    cart.forEach((item, idx) => {
        const row = document.createElement('div');
        row.className = 'cart-row flex items-center gap-2 bg-slate-50 rounded-lg p-2';
        row.innerHTML = `
            <div class="flex-1 min-w-0">
                <div class="text-xs font-semibold text-slate-800 truncate">${item.name}</div>
                <div class="text-xs text-slate-500">${rupiah(item.price)}</div>
            </div>
            <div class="flex items-center gap-1">
                <button class="qty-btn w-6 h-6 rounded bg-slate-200 text-slate-700 text-sm font-bold" data-idx="${idx}" data-d="-1">&minus;</button>
                <span class="w-8 text-center text-xs font-bold">${item.qty}</span>
                <button class="qty-btn w-6 h-6 rounded bg-slate-200 text-slate-700 text-sm font-bold" data-idx="${idx}" data-d="1">+</button>
            </div>
            <div class="w-20 text-right text-xs font-bold text-slate-800">${rupiah(item.price * item.qty)}</div>
            <button class="del-btn text-red-400 hover:text-red-600" data-idx="${idx}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>`;
        cartItemsEl.appendChild(row);
    });

    cartItemsEl.querySelectorAll('.qty-btn').forEach(b => b.addEventListener('click', () => {
        const item = cart[+b.dataset.idx];
        const d = parseInt(b.dataset.d);
        if (d > 0 && item.qty >= item.stock) return alert('Stok tidak mencukupi.');
        item.qty += d;
        if (item.qty <= 0) cart.splice(+b.dataset.idx, 1);
        renderCart();
    }));
    cartItemsEl.querySelectorAll('.del-btn').forEach(b => b.addEventListener('click', () => {
        cart.splice(+b.dataset.idx, 1);
        renderCart();
    }));

    updateTotals();
}
function updateTotals() {
    const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
    const discount = Math.min(parseFloat(discountInput.value) || 0, subtotal);
    const total = Math.max(0, subtotal - discount);
    const paid = parseFloat(paidInput.value) || 0;

    subtotalText.textContent = rupiah(subtotal);
    totalText.textContent = rupiah(total);
    changeText.textContent = rupiah(Math.max(0, paid - total));
    checkoutBtn.disabled = cart.length === 0 || paid < total || paid <= 0;
}

discountInput.addEventListener('input', updateTotals);
paidInput.addEventListener('input', updateTotals);

document.querySelectorAll('.method-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        paymentMethod = btn.dataset.method;
        document.querySelectorAll('.method-btn').forEach(b => {
            b.className = b.dataset.method === paymentMethod
                ? 'method-btn px-2 py-2 rounded-lg text-xs font-semibold bg-indigo-600 text-white'
                : 'method-btn px-2 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600';
        });
    });
});

checkoutBtn.addEventListener('click', async () => {
    checkoutBtn.disabled = true;
    checkoutBtn.textContent = 'Memproses...';

    try {
        const res = await fetch('/pos', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                items: cart.map(i => ({ product_id: i.id, qty: i.qty })),
                discount: parseFloat(discountInput.value) || 0,
                paid: parseFloat(paidInput.value) || 0,
                payment_method: paymentMethod,
                customer_name: document.getElementById('customerInput').value || null,
            }),
        });

        const data = await res.json();
        if (data.success) {
            document.getElementById('successCode').textContent = 'No. Struk: ' + data.code;
            document.getElementById('successChange').textContent = 'Kembalian: ' + rupiah(data.change);
            document.getElementById('receiptLink').href = data.receipt_url;
            document.getElementById('successModal').classList.remove('hidden');

            cart = [];
            discountInput.value = 0;
            paidInput.value = '';
            document.getElementById('customerInput').value = '';
            renderCart();
        } else {
            alert(data.message || 'Transaksi gagal.');
        }
    } catch (e) {
        alert('Terjadi kesalahan jaringan.');
    }

    checkoutBtn.textContent = 'Bayar Sekarang';
    updateTotals();
});

function closeModal() {
    document.getElementById('successModal').classList.add('hidden');
    window.location.reload();
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'F9') { e.preventDefault(); paidInput.focus(); }
});
paidInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !checkoutBtn.disabled) checkoutBtn.click();
});

