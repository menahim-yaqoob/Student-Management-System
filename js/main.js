// Navigation Scroll Effect
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Content Carousel Navigation
function initCarousels() {
    const rows = document.querySelectorAll('.content-row');
    
    rows.forEach(row => {
        let isDown = false;
        let startX;
        let scrollLeft;
        
        row.addEventListener('mousedown', (e) => {
            isDown = true;
            row.classList.add('active');
            startX = e.pageX - row.offsetLeft;
            scrollLeft = row.scrollLeft;
        });
        
        row.addEventListener('mouseleave', () => {
            isDown = false;
            row.classList.remove('active');
        });
        
        row.addEventListener('mouseup', () => {
            isDown = false;
            row.classList.remove('active');
        });
        
        row.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - row.offsetLeft;
            const walk = (x - startX) * 2;
            row.scrollLeft = scrollLeft - walk;
        });
    });
}

// Lazy Loading Images
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Modal System
class Modal {
    constructor() {
        this.modal = document.getElementById('videoModal');
        this.init();
    }
    
    init() {
        // Close modal on ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') this.close();
        });
        
        // Close modal on outside click
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) this.close();
        });
    }
    
    open(content) {
        this.modal.innerHTML = `
            <div class="modal-content">
                <button class="modal-close">&times;</button>
                ${content}
            </div>
        `;
        
        this.modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        
        // Add close button event
        this.modal.querySelector('.modal-close').addEventListener('click', () => this.close());
    }
    
    close() {
        this.modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Video Player
class VideoPlayer {
    constructor() {
        this.player = document.getElementById('videoPlayer');
        this.init();
    }
    
    init() {
        // Keyboard controls
        document.addEventListener('keydown', (e) => {
            if (!this.player) return;
            
            switch(e.key) {
                case ' ':
                case 'k':
                    this.togglePlay();
                    break;
                case 'f':
                    this.toggleFullscreen();
                    break;
                case 'm':
                    this.toggleMute();
                    break;
                case 'ArrowLeft':
                    this.skip(-10);
                    break;
                case 'ArrowRight':
                    this.skip(10);
                    break;
            }
        });
    }
    
    play(videoUrl) {
        if (!this.player) {
            this.player = document.createElement('video');
            this.player.id = 'videoPlayer';
            this.player.controls = true;
            this.player.classList.add('video-player');
            document.body.appendChild(this.player);
        }
        
        this.player.src = videoUrl;
        this.player.play();
    }
    
    togglePlay() {
        if (this.player.paused) {
            this.player.play();
        } else {
            this.player.pause();
        }
    }
    
    toggleFullscreen() {
        if (!document.fullscreenElement) {
            this.player.requestFullscreen();
        } else {
            document.exitFullscreen();
        }
    }
    
    toggleMute() {
        this.player.muted = !this.player.muted;
    }
    
    skip(seconds) {
        this.player.currentTime += seconds;
    }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    initCarousels();
    lazyLoadImages();
    
    // Initialize modal and video player
    window.modal = new Modal();
    window.videoPlayer = new VideoPlayer();
    
    // Add fade-in animation to elements
    const animatedElements = document.querySelectorAll('.content-item, .section-title');
    animatedElements.forEach((el, index) => {
        el.style.animationDelay = `${index * 0.1}s`;
        el.classList.add('fade-in');
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});