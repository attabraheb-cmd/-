/*
    هذا هو ملف JavaScript المخصص.
    وظيفته: إدارة سلة المشتريات (الإضافة، الإزالة، وتجميع الأسعار).
    يعتمد على JQuery (jQuery-3.7.1.min.js) المرفق في الـ HTML.
*/

// تعريف متغير لتخزين محتويات السلة
let shoppingCartLabel= [];

// دالة لتحديث عرض السلة والإجمالي
function updateCartDisplay() {
    const cartItemsElement = $('#cart-items');
    const cartTotalElement = $('#cart-total');
    const cartCountElement = $('#cart-count');
    
    // إفراغ محتوى القائمة الحالي
    cartItemsElement.empty();
    
    let total = 0;
    let itemCount = 0;

    // المرور على المنتجات في السلة وإضافتها للقائمة
    if (cart.length === 0) {
        cartItemsElement.append('<li class="list-group-item text-center text-muted">السلة فارغة حاليًا.</li>');
    } else {
        cart.forEach(item => {
            // حساب السعر الإجمالي للعنصر
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            itemCount += item.quantity;

            // بناء عنصر القائمة (List Group Item)
            const listItem = `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold">${item.name}</span>
                        <br>
                        <small class="text-muted">${item.quantity} x ${item.price}$</small>
                    </div>
                    <span class="badge bg-orange-custom rounded-pill">${itemTotal}$</span>
                </li>
            `;
            cartItemsElement.append(listItem);
        });
    }

    // تحديث الإجمالي الكلي وعدد العناصر في الـ Navbar
    cartTotalElement.text(`${total}$`);
    cartCountElement.text(itemCount);
}

// دالة لمعالجة إضافة منتج للسلة
function addToCart(productId, productName, productPrice) {
    // التحقق إذا كان المنتج موجودًا بالفعل في السلة
    const existingItem = cart.find(item => item.id === productId);

    if (existingItem) {
        // إذا كان موجودًا، زد الكمية
        existingItem.quantity++;
    } else {
        // إذا لم يكن موجودًا، أضفه كعنصر جديد
        cart.push({
            id: productId,
            name: productName,
            price: productPrice,
            quantity: 1
        });
    }

    // تحديث العرض
    updateCartDisplay();
    // (يمكن إضافة تنبيه للمستخدم هنا)
    alert(`${productName} أُضيف إلى السلة!`);
}


// ملف: js/main.js (منطق سلة المشتريات مع دعم الكمية)

// سلة المشتريات مخزنة كمصفوفة من الكائنات
let cart = [];

// دالة لحفظ السلة في الذاكرة المحلية (لتظل محفوظة بعد تحديث الصفحة)
function saveCart() {
    localStorage.setItem('shoppingCart', JSON.stringify(cart));
}

// دالة لتحميل السلة من الذاكرة المحلية
function loadCart() {
    const storedCart = localStorage.getItem('shoppingCart');
    if (storedCart) {
        cart = JSON.parse(storedCart);
        renderCart();
    }
}

// دالة لتحديث عرض السلة في Offcanvas
function renderCart() {
    const cartItemsContainer = document.getElementById('cart-items');
    const cartCountSpan = document.getElementById('cart-count');
    const cartTotalSpan = document.getElementById('cart-total');
    let total = 0;
    
    // مسح المحتوى القديم
    cartItemsContainer.innerHTML = '';

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p class="text-center text-muted mt-3">السلة فارغة حالياً.</p>';
    } else {
        cart.forEach(item => {
            // حساب الإجمالي الكلي
            total += item.price * item.quantity;

            // إنشاء عنصر قائمة لكل منتج في السلة
            const itemElement = document.createElement('li');
            itemElement.className = 'list-group-item d-flex justify-content-between align-items-center bg-transparent text-light-beige border-bottom border-secondary';
            itemElement.innerHTML = `
                <div>
                    <h6 class="mb-0 text-accent-gold">${item.name}</h6>
                    <small class="text-muted">${item.price}$ × ${item.quantity} = ${(item.price * item.quantity).toFixed(2)}$</small>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-warning text-white me-2" data-id="${item.id}" onclick="updateQuantity('${item.id}', -1)">
                        <i class="bi bi-dash"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success text-white me-2" data-id="${item.id}" onclick="updateQuantity('${item.id}', 1)">
                        <i class="bi bi-plus"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="removeItem('${item.id}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            cartItemsContainer.appendChild(itemElement);
        });
    }

    // تحديث الأرقام النهائية
    cartCountSpan.textContent = cart.reduce((acc, item) => acc + item.quantity, 0);
    cartTotalSpan.textContent = total.toFixed(2);
    saveCart();
}

// دالة لإضافة منتج إلى السلة أو زيادة كميته
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const price = parseFloat(this.dataset.price);

        const existingItem = cart.find(item => item.id === id);

        if (existingItem) {
            // إذا كان المنتج موجوداً، زد الكمية
            existingItem.quantity += 1;
        } else {
            // إذا لم يكن موجوداً، أضفه بكمية 1
            cart.push({ id, name, price, quantity: 1 });
        }

        renderCart();
        alert(`${name} تمت إضافته إلى السلة.`);
    });
});

// دالة تحديث كمية المنتج (زيادة أو إنقاص) - تحقق طلبك بـ 'رفع للسعر يرتفع'
function updateQuantity(id, change) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        
        if (item.quantity <= 0) {
            // إذا وصلت الكمية لـ 0 أو أقل، احذف المنتج
            removeItem(id);
        } else {
            renderCart();
        }
    }
}

// دالة حذف منتج بالكامل من السلة - تحقق طلبك بـ 'ينحذف من السلة'
function removeItem(id) {
    // قم بتصفية المصفوفة لإزالة العنصر المطابق للـ id
    cart = cart.filter(item => item.id !== id);
    renderCart();
}

// تحميل السلة عند بدء تشغيل الصفحة
document.addEventListener('DOMContentLoaded', loadCart);