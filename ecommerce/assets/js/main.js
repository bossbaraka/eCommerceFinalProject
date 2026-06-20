

'use strict';



function toggleNav() {
    const navMenu  = document.getElementById('navMenu');
    const toggle   = document.getElementById('navToggle');
    const isOpen   = navMenu.classList.toggle('open');
    
    toggle.setAttribute('aria-expanded', isOpen);
    toggle.textContent = isOpen ? '✕' : '☰';
}

function toggleSearch() {
    const bar = document.getElementById('searchBar');
    if (!bar) return;
    
    const isHidden = bar.style.display === 'none' || bar.style.display === '';
    bar.style.display = isHidden ? 'block' : 'none';
    
    if (isHidden) {
        bar.querySelector('input')?.focus();
    }
}



function showToast(message, type = 'success', duration = 3500) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <span>${icons[type] || '📢'}</span>
        <span>${message}</span>
    `;
    
    container.appendChild(toast);
    
    
    setTimeout(() => {
        toast.style.animation = 'slideInToast 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}



const baseUrl = window.BASE_URL || '';

async function addToCart(productId, quantity = 1, buttonEl = null) {
    
    if (buttonEl) {
        buttonEl.disabled = true;
        buttonEl.textContent = '⌛ جاري الإضافة...';
    }
    
    try {
        const response = await fetch(`${baseUrl}/actions/cart_action.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({
                action:     'add',
                product_id: productId,
                quantity:   quantity,
            }),
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            showToast(data.message, 'success');
            updateCartBadge(data.data?.cart_count);
            
            if (buttonEl) {
                buttonEl.textContent = '✅ تمت الإضافة';
                setTimeout(() => {
                    buttonEl.disabled = false;
                    buttonEl.textContent = '🛒 أضف إلى السلة';
                }, 2000);
            }
        } else {
            showToast(data.message, 'error');
            resetButton(buttonEl, '🛒 أضف إلى السلة');
        }
        
    } catch (err) {
        console.error('Cart Error:', err);
        showToast('حدث خطأ في الاتصال', 'error');
        resetButton(buttonEl, '🛒 أضف إلى السلة');
    }
}

async function updateCartItem(productId, quantity) {
    try {
        const response = await fetch(`${baseUrl}/actions/cart_action.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({
                action:     'update',
                product_id: productId,
                quantity:   quantity,
            }),
        });
        
        const data = await response.json();
        if (data.status === 'success') {
            updateCartBadge(data.data?.cart_count);
            recalculateCart();
        }
        
    } catch (err) {
        console.error('Update Cart Error:', err);
    }
}

async function removeFromCart(productId, rowEl = null) {
    if (!confirm('هل تريد حذف هذا المنتج من السلة؟')) return;
    
    try {
        const response = await fetch(`${baseUrl}/actions/cart_action.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({
                action:     'remove',
                product_id: productId,
            }),
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            showToast('تم حذف المنتج من السلة', 'success');
            
            if (rowEl) {
                rowEl.style.transition = 'opacity 0.3s';
                rowEl.style.opacity    = '0';
                setTimeout(() => {
                    rowEl.remove();
                    recalculateCart();
                }, 300);
            } else {
                location.reload();
            }
            
            updateCartBadge(data.data?.cart_count);
        }
        
    } catch (err) {
        console.error('Remove Cart Error:', err);
    }
}



function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    
    if (count > 0) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = 'flex';
    } else {
        badge.style.display = 'none';
    }
}

function recalculateCart() {
    let total = 0;
    
    document.querySelectorAll('.cart-row').forEach(row => {
        const price    = parseFloat(row.dataset.price    || 0);
        const quantity = parseInt(row.querySelector('.qty-input')?.value || 0);
        const subtotal = price * quantity;
        
        const subtotalEl = row.querySelector('.subtotal');
        if (subtotalEl) {
            subtotalEl.textContent = formatPrice(subtotal);
        }
        
        total += subtotal;
    });
    
    
    const totalEl = document.getElementById('cartTotal');
    if (totalEl) {
        totalEl.textContent = formatPrice(total);
    }
    
    
    const taxRate = 0.10;
    const tax     = total * taxRate;
    
    const taxEl = document.getElementById('cartTax');
    if (taxEl) taxEl.textContent = formatPrice(tax);
    
    const grandTotalEl = document.getElementById('cartGrandTotal');
    if (grandTotalEl) grandTotalEl.textContent = formatPrice(total + tax);
}

function formatPrice(price) {
    return new Intl.NumberFormat('ar-PS', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(price) + ' ₪';
}



function increaseQty(productId, maxStock) {
    const input = document.getElementById(`qty-${productId}`);
    if (!input) return;
    
    const newVal = parseInt(input.value) + 1;
    if (newVal > maxStock) {
        showToast(`الحد الأقصى المتاح: ${maxStock}`, 'warning');
        return;
    }
    
    input.value = newVal;
    updateCartItem(productId, newVal);
}

function decreaseQty(productId) {
    const input = document.getElementById(`qty-${productId}`);
    if (!input) return;
    
    const newVal = parseInt(input.value) - 1;
    if (newVal < 1) {
        removeFromCart(productId, input.closest('.cart-row'));
        return;
    }
    
    input.value = newVal;
    updateCartItem(productId, newVal);
}



function openModal(content) {
    const overlay = document.getElementById('modalOverlay');
    const modal   = document.getElementById('modalContent');
    if (!overlay || !modal) return;
    
    modal.innerHTML   = content;
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    
    overlay.addEventListener('click', function handleOutsideClick(e) {
        if (e.target === overlay) {
            closeModal();
            overlay.removeEventListener('click', handleOutsideClick);
        }
    });
}

function closeModal() {
    const overlay = document.getElementById('modalOverlay');
    if (!overlay) return;
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}



function setDetailQty(action, max) {
    const input  = document.getElementById('detailQty');
    if (!input) return;
    
    let val = parseInt(input.value);
    
    if (action === 'inc') val = Math.min(val + 1, max);
    if (action === 'dec') val = Math.max(val - 1, 1);
    
    input.value = val;
}



function applyFilters() {
    const urlParams = new URLSearchParams(window.location.search);
    
    const category = document.getElementById('categoryFilter')?.value;
    const sort     = document.getElementById('sortFilter')?.value;
    const search   = document.getElementById('searchFilter')?.value;
    
    if (category) urlParams.set('category_id', category);
    else          urlParams.delete('category_id');
    
    if (sort) urlParams.set('sort', sort);
    else      urlParams.delete('sort');
    
    if (search) urlParams.set('search', search);
    else        urlParams.delete('search');
    
    window.location.search = urlParams.toString();
}



function validateForm(formId) {
    const form   = document.getElementById(formId);
    if (!form) return true;
    
    let isValid = true;
    
    form.querySelectorAll('[required]').forEach(field => {
        field.classList.remove('is-invalid');
        
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        }
        
        
        if (field.type === 'email' && field.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(field.value)) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        }
    });
    
    
    const pwd1 = form.querySelector('[name="password"]');
    const pwd2 = form.querySelector('[name="confirm_password"]');
    
    if (pwd1 && pwd2 && pwd1.value !== pwd2.value) {
        pwd2.classList.add('is-invalid');
        showToast('كلمة المرور وتأكيدها غير متطابقتان', 'error');
        isValid = false;
    }
    
    return isValid;
}



function resetButton(btn, text) {
    if (btn) {
        btn.disabled    = false;
        btn.textContent = text;
    }
}

function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
    return confirm(message);
}



document.addEventListener('DOMContentLoaded', function() {
    
    
    document.addEventListener('click', function(e) {
        const nav    = document.getElementById('navMenu');
        const toggle = document.getElementById('navToggle');
        
        if (nav?.classList.contains('open') && 
            !nav.contains(e.target) && 
            !toggle?.contains(e.target)) {
            nav.classList.remove('open');
            toggle?.setAttribute('aria-expanded', 'false');
            if (toggle) toggle.textContent = '☰';
        }
    });
    
    
    recalculateCart();
    
    
    const flashSuccess = document.querySelector('[data-flash="success"]');
    const flashError   = document.querySelector('[data-flash="error"]');
    
    if (flashSuccess?.dataset.message) {
        showToast(flashSuccess.dataset.message, 'success');
    }
    
    if (flashError?.dataset.message) {
        showToast(flashError.dataset.message, 'error');
    }
    
    
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        const scrollThreshold = 50;
        window.addEventListener('scroll', function() {
            navbar.style.boxShadow = window.scrollY > scrollThreshold 
                ? '0 4px 30px rgba(0,0,0,0.4)' 
                : '0 2px 20px rgba(0,0,0,0.3)';
        }, { passive: true });
    }
    
    console.log('🛍️ Vorixa Store initialized successfully');
});