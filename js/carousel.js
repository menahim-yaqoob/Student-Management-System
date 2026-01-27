class ContentCarousel {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        this.row = this.container.querySelector('.content-row');
        this.items = Array.from(this.row.children);
        this.currentIndex = 0;
        this.itemWidth = 220; // Match CSS width
        this.visibleItems = Math.floor(this.container.offsetWidth / this.itemWidth);
        
        this.init();
    }
    
    init() {
        this.createNavigation();
        this.setupSwipe();
        this.updateNavigation();
    }
    
    createNavigation() {
        // Create navigation buttons
        this.prevBtn = document.createElement('button');
        this.prevBtn.className = 'carousel-btn carousel-btn-prev';
        this.prevBtn.innerHTML = '‹';
        this.prevBtn.addEventListener('click', () => this.prev());
        
        this.nextBtn = document.createElement('button');
        this.nextBtn.className = 'carousel-btn carousel-btn-next';
        this.nextBtn.innerHTML = '›';
        this.nextBtn.addEventListener('click', () => this.next());
        
        this.container.style.position = 'relative';
        this.container.appendChild(this.prevBtn);
        this.container.appendChild(this.nextBtn);
    }
    
    setupSwipe() {
        let startX = 0;
        let scrollLeft = 0;
        
        this.row.addEventListener('touchstart', (e) => {
            startX = e.touches[0].pageX;
            scrollLeft = this.row.scrollLeft;
        }, { passive: true });
        
        this.row.addEventListener('touchmove', (e) => {
            const x = e.touches[0].pageX;
            const walk = (x - startX) * 2;
            this.row.scrollLeft = scrollLeft - walk;
        }, { passive: true });
    }
    
    prev() {
        this.currentIndex = Math.max(0, this.currentIndex - this.visibleItems);
        this.scrollToIndex();
    }
    
    next() {
        const maxIndex = this.items.length - this.visibleItems;
        this.currentIndex = Math.min(maxIndex, this.currentIndex + this.visibleItems);
        this.scrollToIndex();
    }
    
    scrollToIndex() {
        const scrollAmount = this.currentIndex * this.itemWidth;
        this.row.scrollTo({
            left: scrollAmount,
            behavior: 'smooth'
        });
        this.updateNavigation();
    }
    
    updateNavigation() {
        const maxIndex = this.items.length - this.visibleItems;
        
        this.prevBtn.style.opacity = this.currentIndex === 0 ? '0.5' : '1';
        this.prevBtn.style.cursor = this.currentIndex === 0 ? 'not-allowed' : 'pointer';
        
        this.nextBtn.style.opacity = this.currentIndex >= maxIndex ? '0.5' : '1';
        this.nextBtn.style.cursor = this.currentIndex >= maxIndex ? 'not-allowed' : 'pointer';
    }
    
    autoPlay(interval = 5000) {
        setInterval(() => {
            if (this.currentIndex >= this.items.length - this.visibleItems) {
                this.currentIndex = 0;
            } else {
                this.next();
            }
        }, interval);
    }
}

// Initialize carousels on page load
document.addEventListener('DOMContentLoaded', () => {
    const carouselContainers = document.querySelectorAll('.content-section');
    
    carouselContainers.forEach((container, index) => {
        const carousel = new ContentCarousel(container.id || `carousel-${index}`);
        
        // Auto-play for featured section only
        if (container.querySelector('.featured')) {
            carousel.autoPlay();
        }
    });
});