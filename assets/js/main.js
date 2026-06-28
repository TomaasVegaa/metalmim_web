/**
 * MetalMim - JavaScript Principal
 */

document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initFadeIn();
    initGallery();
    initZoom();
    initVariantSelector();
});

/* =====================================================
   Navbar Scroll Effect
   ===================================================== */
function initNavbar() {
    const navbar = document.querySelector('.navbar-metalmim');
    if (!navbar) return;
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

/* =====================================================
   Fade In on Scroll
   ===================================================== */
function initFadeIn() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
}

/* =====================================================
   Product Gallery
   ===================================================== */
function initGallery() {
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const mainImg = document.querySelector('.gallery-main img');
    
    if (!thumbs.length || !mainImg) return;
    
    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            thumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            mainImg.src = this.querySelector('img').src;
        });
    });
}

/* =====================================================
   Image Zoom
   ===================================================== */
function initZoom() {
    const galleryMain = document.querySelector('.gallery-main');
    const modal = document.querySelector('.zoom-modal');
    
    if (!galleryMain || !modal) return;
    
    galleryMain.addEventListener('click', function() {
        const imgSrc = this.querySelector('img').src;
        modal.querySelector('img').src = imgSrc;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    
    modal.addEventListener('click', function() {
        this.classList.remove('active');
        document.body.style.overflow = '';
    });
}

/* =====================================================
   Variant Selector
   ===================================================== */
function initVariantSelector() {
    const variantBtns = document.querySelectorAll('.variant-btn');
    
    variantBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.variant-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const variantId = this.dataset.variantId;
            const precioMinorista = this.dataset.precioMinorista;
            const precioMayorista = this.dataset.precioMayorista;
            
            if (precioMinorista) {
                document.querySelector('.price-minorista').textContent = formatPrice(precioMinorista);
            }
            if (precioMayorista) {
                document.querySelector('.price-mayorista').textContent = formatPrice(precioMayorista);
            }
            
            // Update WhatsApp link
            const whatsappBtn = document.querySelector('.btn-whatsapp-lg');
            if (whatsappBtn) {
                const mensaje = whatsappBtn.dataset.mensajeTemplate
                    .replace('{variante}', this.textContent.trim());
                whatsappBtn.href = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + encodeURIComponent(mensaje);
            }
        });
    });
}

/* =====================================================
   Catalog Filters (AJAX)
   ===================================================== */
function filterCatalog(categoriaId) {
    const url = new URL(window.location);
    if (categoriaId) {
        url.searchParams.set('categoria', categoriaId);
    } else {
        url.searchParams.delete('categoria');
    }
    window.location = url;
}

function searchCatalog(query) {
    const url = new URL(window.location);
    if (query) {
        url.searchParams.set('q', query);
    } else {
        url.searchParams.delete('q');
    }
    window.location = url;
}

/* =====================================================
   Helpers
   ===================================================== */
function formatPrice(price) {
    return '$' + Number(price).toLocaleString('es-AR');
}
