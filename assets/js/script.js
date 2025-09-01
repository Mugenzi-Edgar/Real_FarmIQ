// Modal functionality
function openModal() {
    document.getElementById('authModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('authModal').style.display = 'none';
}

function switchTab(tabName) {
    if (tabName === 'register') {
        document.getElementById('registerForm').classList.add('active');
        document.getElementById('loginForm').classList.remove('active');
        document.querySelectorAll('.modal-tab')[0].classList.add('active');
        document.querySelectorAll('.modal-tab')[1].classList.remove('active');
    } else {
        document.getElementById('loginForm').classList.add('active');
        document.getElementById('registerForm').classList.remove('active');
        document.querySelectorAll('.modal-tab')[1].classList.add('active');
        document.querySelectorAll('.modal-tab')[0].classList.remove('active');
    }
}

// Product Modal functionality
function openProductModal() {
    document.getElementById('productModal').style.display = 'flex';
}

function closeProductModal() {
    document.getElementById('productModal').style.display = 'none';
}

// Close modal if clicked outside
window.onclick = function(event) {
    if (event.target == document.getElementById('authModal')) {
        closeModal();
    }
    if (event.target == document.getElementById('productModal')) {
        closeProductModal();
    }
}

// Image preview for product upload
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById('imagePreview');
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}