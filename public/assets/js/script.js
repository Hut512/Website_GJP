// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');

    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');

            // Animate hamburger menu
            const spans = this.querySelectorAll('span');
            spans.forEach((span, index) => {
                span.style.transform = navLinks.classList.contains('active')
                    ? index === 0 ? 'rotate(45deg) translate(5px, 5px)'
                    : index === 1 ? 'opacity: 0'
                    : 'rotate(-45deg) translate(7px, -6px)'
                    : 'none';
            });
        });

        // Close mobile menu when clicking on a link
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });
    }
});

// Smooth scroll for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const headerOffset = 80;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Newsletter Form Handling
const newsletterForm = document.getElementById('newsletter-form');

if (newsletterForm) {
    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const messageDiv = document.getElementById('newsletter-message');
        const submitBtn = this.querySelector('button[type="submit"]');
        const formData = new FormData(this);

        // Disable button during submission
        submitBtn.disabled = true;
        submitBtn.textContent = 'Wird gesendet...';

        fetch('/newsletter/subscribe', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            messageDiv.innerHTML = `<div class="alert ${data.success ? 'alert-success' : 'alert-error'}">${data.success ? data.message : data.error}</div>`;

            if (data.success) {
                this.reset();
            }

            // Remove message after 5 seconds
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 5000);
        })
        .catch(error => {
            messageDiv.innerHTML = '<div class="alert alert-error">Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.</div>';
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Anmelden';
        });
    });
}

// Scroll reveal animation
function revealOnScroll() {
    const elements = document.querySelectorAll('.topic-card, .news-card');

    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        if (elementTop < windowHeight - 100) {
            element.classList.add('fade-in', 'visible');
        }
    });
}

// Add fade-in class to elements
document.querySelectorAll('.topic-card, .news-card').forEach(element => {
    element.classList.add('fade-in');
});

// Initial check and scroll listener
revealOnScroll();
window.addEventListener('scroll', revealOnScroll);

// Navbar background change on scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.15)';
    } else {
        navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
    }
});

// Active navigation link highlighting
window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-links a');

    let current = '';

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;

        if (window.pageYOffset >= sectionTop - 100) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.style.color = '';
        if (link.getAttribute('href') === `#${current}`) {
            link.style.color = '#f5e100';
        }
    });
});
