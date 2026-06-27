/* ============================================================
   CHRONOS – main.js
   Cart, animations, interactions
   ============================================================ */

'use strict';

// ── State ────────────────────────────────────────────────────
const State = {
  cart: [],
  isCartOpen: false,
};

// ── DOM Refs ─────────────────────────────────────────────────
const $ = id => document.getElementById(id);
const $$ = sel => document.querySelectorAll(sel);

// ── Init ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initCart();
  initProductCards();
  initScrollReveal();
  animateHeroNumbers();
});

// ── Navbar / Mobile Menu ──────────────────────────────────────
function initNavbar() {
  const hamburger  = $('hamburger');
  const mobileNav  = $('mobile-nav');

  if (hamburger && mobileNav) {
    hamburger.addEventListener('click', () => {
      mobileNav.classList.toggle('open');
      const spans = hamburger.querySelectorAll('span');
      spans[0].style.transform = mobileNav.classList.contains('open') ? 'rotate(45deg) translate(5px,5px)' : '';
      spans[1].style.opacity   = mobileNav.classList.contains('open') ? '0' : '1';
      spans[2].style.transform = mobileNav.classList.contains('open') ? 'rotate(-45deg) translate(5px,-5px)' : '';
    });
  }

  // Scroll: navbar border
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.style.boxShadow = window.scrollY > 10 ? '0 2px 20px rgba(0,0,0,.5)' : '';
    });
  }
}

// ── Toast ─────────────────────────────────────────────────────
function showToast(msg, type = 'default') {
  const toast = $('toast');
  if (!toast) return;
  toast.textContent = msg;
  toast.className = `toast ${type} show`;
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => toast.classList.remove('show'), 3000);
}

// ── Cart Sidebar ──────────────────────────────────────────────
function initCart() {
  const cartBtn    = $('cart-btn');
  const closeCart  = $('close-cart');
  const overlay    = $('cart-overlay');

  if (cartBtn)   cartBtn.addEventListener('click', openCartSidebar);
  if (closeCart) closeCart.addEventListener('click', closeCartSidebar);
  if (overlay)   overlay.addEventListener('click', closeCartSidebar);

  fetchCart();
}

function openCartSidebar() {
  $('cart-sidebar').classList.add('open');
  $('cart-overlay').classList.add('open');
  State.isCartOpen = true;
  document.body.style.overflow = 'hidden';
}

function closeCartSidebar() {
  $('cart-sidebar').classList.remove('open');
  $('cart-overlay').classList.remove('open');
  State.isCartOpen = false;
  document.body.style.overflow = '';
}

// ── Fetch cart via AJAX ────────────────────────────────────────
function fetchCart() {
  fetch('api/cart.php?action=get')
    .then(r => r.json())
    .then(data => {
      State.cart = data.items || [];
      updateCartUI();
    })
    .catch(() => {});
}

function updateCartUI() {
  const count = State.cart.reduce((s, i) => s + (i.quantity || 1), 0);
  const countEl = $('cart-count');
  if (countEl) {
    countEl.textContent = count;
    countEl.style.display = count > 0 ? 'flex' : 'none';
    countEl.style.animation = 'none';
    requestAnimationFrame(() => { countEl.style.animation = ''; });
  }

  const sidebarItems = $('cart-sidebar-items');
  if (!sidebarItems) return;

  if (State.cart.length === 0) {
    sidebarItems.innerHTML = '<p class="cart-empty-msg">Your cart is empty.</p>';
    const totalEl = $('cart-sidebar-total');
    if (totalEl) totalEl.textContent = '$0.00';
    return;
  }

  let html = '';
  let total = 0;

  State.cart.forEach(item => {
    const subtotal = parseFloat(item.price) * parseInt(item.quantity);
    total += subtotal;
    html += `
      <div class="cart-sidebar-item" id="sidebar-item-${item.product_id}">
        <img src="${escHtml(item.image || 'assets/placeholder.jpg')}" alt="${escHtml(item.name)}">
        <div class="cart-item-info">
          <div class="cart-item-name">${escHtml(item.name)}</div>
          <div class="cart-item-price">$${parseFloat(item.price).toFixed(2)}</div>
          <div class="cart-item-controls">
            <button class="qty-btn" onclick="changeQty(${item.product_id}, -1)">−</button>
            <span class="qty-display">${item.quantity}</span>
            <button class="qty-btn" onclick="changeQty(${item.product_id}, 1)">+</button>
            <button class="remove-item-btn" onclick="removeFromCart(${item.product_id})">×</button>
          </div>
        </div>
      </div>`;
  });

  sidebarItems.innerHTML = html;
  const totalEl = $('cart-sidebar-total');
  if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;
}

// ── Change quantity ───────────────────────────────────────────
window.changeQty = function(productId, delta) {
  const item = State.cart.find(i => i.product_id == productId);
  if (!item) return;

  const newQty = Math.max(0, parseInt(item.quantity) + delta);

  if (newQty === 0) {
    return removeFromCart(productId);
  }

  fetch('api/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'update', product_id: productId, quantity: newQty })
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) {
      item.quantity = newQty;
      updateCartUI();
      // Refresh full cart page if visible
      if (document.querySelector('.cart-table')) loadCartPage();
    }
  });
};

// ── Remove from cart ──────────────────────────────────────────
window.removeFromCart = function(productId) {
  const el = $(`sidebar-item-${productId}`);
  if (el) {
    el.style.opacity = '0';
    el.style.transform = 'translateX(20px)';
    el.style.transition = 'all 0.3s ease';
    setTimeout(() => {
      fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'remove', product_id: productId })
      })
      .then(r => r.json())
      .then(d => {
        if (d.success) {
          State.cart = State.cart.filter(i => i.product_id != productId);
          updateCartUI();
          if (document.querySelector('.cart-table')) loadCartPage();
        }
      });
    }, 300);
  }
};

// ── Add to cart with fly animation ────────────────────────────
window.addToCart = function(productId, buttonEl) {
  fetch('api/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'add', product_id: productId, quantity: 1 })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      flyToCartAnimation(buttonEl);
      showToast('Added to cart', 'success');
      setTimeout(() => fetchCart(), 400);
    } else if (data.redirect) {
      showToast('Please log in to add items', 'error');
      setTimeout(() => window.location.href = 'index.php?page=login', 1200);
    } else {
      showToast(data.error || 'Could not add to cart', 'error');
    }
  })
  .catch(() => showToast('Network error', 'error'));
};

// ── Flying item animation ─────────────────────────────────────
function flyToCartAnimation(originEl) {
  const flyEl   = $('fly-item');
  const cartBtn = $('cart-btn');
  if (!flyEl || !cartBtn || !originEl) return;

  const originRect = originEl.getBoundingClientRect();
  const cartRect   = cartBtn.getBoundingClientRect();

  // Find nearest product image
  const card = originEl.closest('.product-card');
  const img  = card ? card.querySelector('img') : null;
  if (img) {
    flyEl.style.backgroundImage = `url('${img.src}')`;
    flyEl.style.backgroundSize = 'cover';
    flyEl.style.backgroundPosition = 'center';
  } else {
    flyEl.style.backgroundImage = '';
    flyEl.style.background = 'var(--gold)';
  }

  flyEl.style.left   = `${originRect.left + originRect.width / 2 - 30}px`;
  flyEl.style.top    = `${originRect.top  + originRect.height/ 2 - 30}px`;
  flyEl.style.opacity = '1';

  // Define CSS custom properties for the end position
  flyEl.style.setProperty('--target-x', `${cartRect.left - originRect.left}px`);
  flyEl.style.setProperty('--target-y', `${cartRect.top  - originRect.top}px`);

  flyEl.classList.remove('flying');
  void flyEl.offsetWidth; // reflow
  flyEl.classList.add('flying');

  // Bump cart button
  setTimeout(() => {
    cartBtn.style.transform = 'scale(1.3)';
    setTimeout(() => { cartBtn.style.transform = ''; }, 200);
    flyEl.classList.remove('flying');
    flyEl.style.opacity = '0';
  }, 680);
}

// ── Product Cards – stagger reveal ───────────────────────────
function initProductCards() {
  const cards = $$('.product-card');
  cards.forEach((card, i) => {
    card.style.animationDelay = `${i * 0.08}s`;
  });
}

// ── Scroll Reveal ─────────────────────────────────────────────
function initScrollReveal() {
  const targets = $$('[data-reveal]');
  if (!targets.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  targets.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });
}

// ── Animate "hero numbers" (counts products, etc.) ────────────
function animateHeroNumbers() {
  $$('[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count, 10);
    let current = 0;
    const step = Math.ceil(target / 40);
    const interval = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = current.toLocaleString();
      if (current >= target) clearInterval(interval);
    }, 30);
  });
}

// ── Cart full page reload helper ──────────────────────────────
function loadCartPage() {
  // Reload only if we're on the cart page
  if (window.location.search.includes('page=cart')) {
    window.location.reload();
  }
}

// ── Quantity buttons on cart page ─────────────────────────────
document.addEventListener('click', e => {
  // Page-level qty controls
  if (e.target.matches('.page-qty-btn')) {
    const productId = e.target.dataset.pid;
    const delta = parseInt(e.target.dataset.delta, 10);
    window.changeQty(productId, delta);
  }
});

// ── Image lazy load with fade ─────────────────────────────────
document.querySelectorAll('img[data-src]').forEach(img => {
  const io = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        img.src = img.dataset.src;
        img.removeAttribute('data-src');
        img.style.opacity = '0';
        img.onload = () => {
          img.style.transition = 'opacity 0.5s ease';
          img.style.opacity = '1';
        };
        io.disconnect();
      }
    });
  });
  io.observe(img);
});

// ── Utility ───────────────────────────────────────────────────
function escHtml(str) {
  const d = document.createElement('div');
  d.textContent = str;
  return d.innerHTML;
}

// ── Checkout form: order review live totals ───────────────────
(function() {
  const checkoutPage = document.querySelector('.checkout-grid');
  if (!checkoutPage) return;
  // Items already rendered server-side – just add animation
  document.querySelectorAll('.order-review-item').forEach((item, i) => {
    item.style.animationDelay = `${i * 0.05}s`;
    item.classList.add('animate-in');
  });
})();
