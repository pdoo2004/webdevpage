// Product Hero Functionality
const heroProducts = [
    {
        image: 'bookimages/prettygirls.jpg',
        link: '1.html',
        title: 'Pretty Girls'
    },
    {
        image: 'bookimages/thatsnotmyname.jpg',
        link: '2.html',
        title: 'That\'s Not My Name'
    },
    {
        image: 'bookimages/theinheritancegames.jpg',
        link: '3.html',
        title: 'The Inheritance Games'
    },
    {
        image: 'bookimages/thethursdayclubmurder.jpg',
        link: '4.html',
        title: 'The Thursday Club Murder'
    },
    {
        image: 'bookimages/threebagsfull.jpg',
        link: '5.html',
        title: 'Three Bags Full'
    },
    {
        image: 'bookimages/s.jpg',
        link: '6.html',
        title: 'S'
    }
];

let currentHeroIndex = 0;
let heroInterval;

function initializeHero() {
    const heroContainer = document.getElementById('product-hero');
    if (!heroContainer) return;
    
    displayHeroProduct(currentHeroIndex);
    startHeroRotation();
}

function displayHeroProduct(index) {
    const heroContainer = document.getElementById('product-hero');
    if (!heroContainer || !heroProducts[index]) return;
    
    const product = heroProducts[index];
    
    heroContainer.innerHTML = `
        <div class="hero-content" data-link="${product.link}">
            <img src="${product.image}" alt="${product.title}" class="hero-image" data-link="${product.link}">
            <div class="hero-overlay">
                <h2>${product.title}</h2>
                <button class="hero-button" data-link="${product.link}">View Details</button>
            </div>
        </div>
    `;
}

function startHeroRotation() {
    heroInterval = setInterval(() => {
        currentHeroIndex = (currentHeroIndex + 1) % heroProducts.length;
        displayHeroProduct(currentHeroIndex);
    }, 3000);
}

function stopHeroRotation() {
    if (heroInterval) {
        clearInterval(heroInterval);
    }
}

function goToProduct(link) {
    window.location.href = link;
}

// Form Validation Functions
function validateCreateAccountForm() {
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const address = document.getElementById('address').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const birthdate = document.getElementById('birthdate').value;
    
    let isValid = true;
    let errorMessages = [];
    
    if (firstName.length < 2) {
        errorMessages.push('First name must be at least 2 characters long');
        isValid = false;
    }
    
    if (lastName.length < 2) {
        errorMessages.push('Last name must be at least 2 characters long');
        isValid = false;
    }
    
    const phoneRegex = /^[\d\s\-\(\)]{10,}$/;
    if (!phoneRegex.test(phone)) {
        errorMessages.push('Please enter a valid phone number');
        isValid = false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errorMessages.push('Please enter a valid email address');
        isValid = false;
    }
    
    if (address.length < 10) {
        errorMessages.push('Please enter a complete address');
        isValid = false;
    }
    
    if (password.length < 8) {
        errorMessages.push('Password must be at least 8 characters long');
        isValid = false;
    }
    
    if (password !== confirmPassword) {
        errorMessages.push('Passwords do not match');
        isValid = false;
    }
    
    if (!birthdate) {
        errorMessages.push('Please enter your birthdate');
        isValid = false;
    }
    
    const messageDiv = document.getElementById('validation-message');
    if (messageDiv) {
        if (!isValid) {
            messageDiv.innerHTML = '<ul><li>' + errorMessages.join('</li><li>') + '</li></ul>';
            messageDiv.className = 'error-message';
            messageDiv.style.display = 'block';
        } else {
            messageDiv.innerHTML = 'Account created successfully!';
            messageDiv.className = 'success-message';
            messageDiv.style.display = 'block';
        }
    }
    
    return isValid;
}

// Input Focus Styling Functions
function addInputFocusListeners() {
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"], input[type="tel"], input[type="date"], textarea');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.classList.add('input-focused');
        });
        
        input.addEventListener('blur', function() {
            this.classList.remove('input-focused');
        });
    });
}

// Initialize functions when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeHero();
    addInputFocusListeners();
    
    // Add form submit event listener
    const createAccountForm = document.getElementById('createAccountForm');
    if (createAccountForm) {
        createAccountForm.addEventListener('submit', function(event) {
            // Client-side check is just a UX nicety; the server
            // (create_account.php) re-validates everything authoritatively.
            if (!validateCreateAccountForm()) {
                event.preventDefault();
            }
        });
    }
    
    // Add click listeners for hero buttons and images
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('hero-button') || 
            event.target.classList.contains('hero-image') ||
            event.target.classList.contains('hero-content')) {
            const link = event.target.getAttribute('data-link');
            if (link) {
                goToProduct(link);
            }
        }
    });
});