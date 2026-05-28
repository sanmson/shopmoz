/**
 * ShopMoz — script.js
 * Integrado com o backend PHP via fetch AJAX
 */

'use strict';

// ── Toast ──────────────────────────────────────────────
function mostrarToast(msg, tipo) {
    const antigo = document.getElementById('toast-cart');
    if (antigo) antigo.remove();

    const icone = tipo === 'success' ? '✅' : '❌';

    const toast = document.createElement('div');
    toast.id        = 'toast-cart';
    toast.className = `toast-cart toast-${tipo}`;
    toast.innerHTML = `<span class="toast-icon">${icone}</span><span>${msg}</span>`;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function showToast(msg) {
    mostrarToast(msg, 'success');
}

// ── Carrinho ────────────────────────────────────────────
function addToCart(id, nome, preco, btnEl) {
    if (!id || !nome) {
        mostrarToast('Produto inválido.', 'error');
        return;
    }

    if (btnEl && btnEl.classList.contains('loading')) return;
    if (btnEl) btnEl.classList.add('loading');

    const precoNum = parseFloat(preco) || 0;

    console.log('[ShopMoz] A adicionar:', { id, nome, preco: precoNum });

    fetch('/shopmoz/pages/cart-action.php', {
        method: 'POST',
        headers: {
            'Content-Type':     'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({ action: 'add', id, nome, preco: precoNum })
    })
    .then(r => {
        console.log('[ShopMoz] HTTP status:', r.status);
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.text();
    })
    .then(text => {
        console.log('[ShopMoz] Resposta raw:', text);
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('[ShopMoz] Resposta não é JSON:', text);
            throw new Error('Resposta inválida do servidor');
        }

        const badge = document.getElementById('cart-badge');
        if (badge && data.cart_count !== undefined) {
            badge.textContent = data.cart_count > 0 ? data.cart_count : '';
            badge.classList.remove('bump');
            void badge.offsetWidth;
            badge.classList.add('bump');
            setTimeout(() => badge.classList.remove('bump'), 350);
        }

        if (data.success) {
            mostrarToast(data.msg || nome + ' adicionado ao carrinho!', 'success');
        } else {
            mostrarToast(data.msg || 'Erro ao adicionar.', 'error');
        }
    })
    .catch(err => {
        console.error('[ShopMoz] addToCart error:', err);
        mostrarToast('Erro de ligação ao servidor. Tente novamente.', 'error');
    })
    .finally(() => {
        if (btnEl) setTimeout(() => btnEl.classList.remove('loading'), 600);
    });
}

// ── Remover do carrinho ─────────────────────────────────
function removeFromCart(key) {
    const row = document.getElementById('row-' + key)
             || document.querySelector(`[data-key="${key}"]`);

    if (row) row.style.opacity = '0.4';

    fetch('/shopmoz/pages/cart-action.php', {
        method: 'POST',
        headers: {
            'Content-Type':     'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({ action: 'remove', key })
    })
    .then(r => r.text())
    .then(text => {
        let data;
        try { data = JSON.parse(text); } catch(e) { data = { success: true }; }

        if (row) {
            row.style.transition = 'all .3s ease';
            row.style.transform  = 'translateX(20px)';
            row.style.opacity    = '0';
            setTimeout(() => {
                row.remove();
                const tbody = document.getElementById('cart-tbody');
                if (tbody && tbody.children.length === 0) {
                    location.reload();
                }
            }, 300);
        }

        _actualizarBadge(data.cart_count ?? 0);
        mostrarToast('Produto removido.', 'success');
    })
    .catch(() => {
        if (row) row.style.opacity = '1';
        mostrarToast('Erro ao remover produto.', 'error');
    });
}

// ── Actualizar quantidade ───────────────────────────────
function updateCartQty(key, qty) {
    qty = parseInt(qty);
    if (isNaN(qty) || qty < 1) qty = 1;

    fetch('/shopmoz/pages/cart-action.php', {
        method: 'POST',
        headers: {
            'Content-Type':     'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({ action: 'update', key, qty })
    })
    .then(r => r.text())
    .then(text => {
        let data;
        try { data = JSON.parse(text); } catch(e) { data = { success: true }; }
        _actualizarBadge(data.cart_count ?? 0);
    })
    .catch(err => console.error('[ShopMoz] updateCartQty error:', err));
}

// ── Actualiza badge com animação ────────────────────────
function _actualizarBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    badge.textContent = count > 0 ? count : '';
    badge.classList.remove('bump');
    void badge.offsetWidth;
    badge.classList.add('bump');
    setTimeout(() => badge.classList.remove('bump'), 350);
}

// ── Adicionar com Tamanho ───────────────────────────────
function adicionarComTamanho(id, nome, preco, precisaTamanho, btnEl) {
    if (!precisaTamanho) {
        addToCart(id, nome, preco, btnEl);
        return;
    }

    const tipo = id[0] === 'c' ? 'calcado' : id[0] === 'v' ? 'vestuario' : null;

    if (!tipo) {
        addToCart(id, nome, preco, btnEl);
        return;
    }

    _abrirModalTamanho(tipo, (tamanho) => {
        const nomeCompleto = nome + ' (Tam. ' + tamanho + ')';
        addToCart(id, nomeCompleto, preco, btnEl);
    });
}

// ── Modal de Tamanhos ───────────────────────────────────
const _tamanhos = {
    calcado:   ['36','37','38','39','40','41','42','43','44','45'],
    vestuario: ['XS','S','M','L','XL','XXL']
};

function _abrirModalTamanho(tipo, callback) {
    const anterior = document.getElementById('modal-tamanho');
    if (anterior) anterior.remove();

    const opcoes = _tamanhos[tipo] || [];
    const titulo = tipo === 'calcado' ? 'Seleccione o Número' : 'Seleccione o Tamanho';

    const modal = document.createElement('div');
    modal.id        = 'modal-tamanho';
    modal.className = 'modal-tamanho-overlay';
    modal.innerHTML = `
        <div class="modal-tamanho-box">
            <button class="modal-tamanho-fechar" onclick="fecharModalTamanho()">✕</button>
            <h3>${titulo}</h3>
            <div class="modal-tamanho-opcoes">
                ${opcoes.map(t =>
                    `<button class="btn-tamanho" onclick="_seleccionarTamanho('${t}')">${t}</button>`
                ).join('')}
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) fecharModalTamanho();
    });

    window._tamanhoCallback = callback;
}

function _seleccionarTamanho(tamanho) {
    fecharModalTamanho();
    if (typeof window._tamanhoCallback === 'function') {
        window._tamanhoCallback(tamanho);
        window._tamanhoCallback = null;
    }
}

function fecharModalTamanho() {
    const modal = document.getElementById('modal-tamanho');
    if (modal) {
        modal.style.opacity = '0';
        setTimeout(() => modal.remove(), 250);
    }
    window._tamanhoCallback = null;
}

// ── CSS do Modal injectado dinamicamente ────────────────
(function _injectModalStyles() {
    if (document.getElementById('style-modal-tamanho')) return;
    const style = document.createElement('style');
    style.id = 'style-modal-tamanho';
    style.textContent = `
        .modal-tamanho-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.55);
            display: flex; align-items: center; justify-content: center;
            z-index: 99998;
            transition: opacity .25s;
        }
        .modal-tamanho-box {
            background: #fff;
            border-radius: 16px;
            padding: 32px 28px 24px;
            max-width: 360px;
            width: 90%;
            position: relative;
            box-shadow: 0 12px 40px rgba(0,0,0,0.2);
            font-family: 'Poppins', sans-serif;
        }
        .modal-tamanho-box h3 {
            margin: 0 0 20px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a2e;
            text-align: center;
        }
        .modal-tamanho-fechar {
            position: absolute; top: 14px; right: 16px;
            background: none; border: none;
            font-size: 1.1rem; cursor: pointer; color: #888;
        }
        .modal-tamanho-fechar:hover { color: #e8001d; }
        .modal-tamanho-opcoes {
            display: flex; flex-wrap: wrap;
            gap: 10px; justify-content: center;
        }
        .btn-tamanho {
            width: 58px; height: 48px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: .9rem;
            cursor: pointer;
            transition: all .15s ease;
            color: #1a1a2e;
        }
        .btn-tamanho:hover {
            border-color: #e8001d;
            background: #e8001d;
            color: #fff;
            transform: scale(1.05);
        }
    `;
    document.head.appendChild(style);
})();

// ── Pesquisa ────────────────────────────────────────────
function handleSearch(e) {
    e.preventDefault();
    const input = document.querySelector('.search-input')
               || document.getElementById('search-input');
    const q = input?.value?.trim();
    if (q) {
        window.location.href = '/shopmoz/pages/pesquisa.php?q=' + encodeURIComponent(q);
    }
}

// ── Modal Auth (compatibilidade) ────────────────────────
function openModal(type) {
    if (type === 'login')    window.location.href = '/shopmoz/pages/login.php';
    if (type === 'register') window.location.href = '/shopmoz/pages/register.php';
}
function closeModal()        {}
function showRegister()      { window.location.href = '/shopmoz/pages/register.php'; }
function handleAuthSubmit(e) { e.preventDefault(); }

// ── Tudo dentro do DOMContentLoaded ────────────────────
document.addEventListener('DOMContentLoaded', function () {

    // ── Dropdown Categorias ──────────────────────────────
    const btnCat  = document.querySelector('.nav-categories');
    const menuCat = document.querySelector('.nav-dropdown-menu');

    if (btnCat && menuCat) {
        btnCat.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = menuCat.classList.contains('open');
            menuCat.classList.toggle('open', !isOpen);
            btnCat.classList.toggle('open', !isOpen);
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.nav-dropdown')) {
                menuCat.classList.remove('open');
                btnCat.classList.remove('open');
            }
        });
    }

    // ── Hero Slider ──────────────────────────────────────
    var slides  = document.querySelectorAll('.slide');
    var dots    = document.querySelectorAll('.dot');
    var btnPrev = document.getElementById('sliderPrev');
    var btnNext = document.getElementById('sliderNext');

    console.log('[Slider] slides encontrados:', slides.length);
    console.log('[Slider] dots encontrados:', dots.length);
    console.log('[Slider] btnPrev:', btnPrev);
    console.log('[Slider] btnNext:', btnNext);

    if (slides.length === 0) {
        console.warn('[Slider] Nenhum slide encontrado — verifica o HTML.');
        return;
    }

    var atual = 0;
    var timer = null;

    function irPara(index) {
        // Remove active do slide e dot actuais
        slides[atual].classList.remove('active');
        if (dots[atual]) dots[atual].classList.remove('active');

        // Novo índice circular
        atual = ((index % slides.length) + slides.length) % slides.length;

        // Activa novo slide e dot
        slides[atual].classList.add('active');
        if (dots[atual]) dots[atual].classList.add('active');

        console.log('[Slider] A mostrar slide:', atual);
    }

    function reiniciarTimer() {
        clearInterval(timer);
        timer = setInterval(function () {
            irPara(atual + 1);
        }, 10000);
    }

    // Botão seguinte
    if (btnNext) {
        btnNext.addEventListener('click', function (e) {
            e.stopPropagation();
            irPara(atual + 1);
            reiniciarTimer();
        });
    }

    // Botão anterior
    if (btnPrev) {
        btnPrev.addEventListener('click', function (e) {
            e.stopPropagation();
            irPara(atual - 1);
            reiniciarTimer();
        });
    }

    // Dots clicáveis
    dots.forEach(function (dot) {
        dot.addEventListener('click', function (e) {
            e.stopPropagation();
            irPara(parseInt(dot.dataset.index));
            reiniciarTimer();
        });
    });

    // Arrancar
    reiniciarTimer();
    console.log('[Slider] Iniciado com sucesso.');
});