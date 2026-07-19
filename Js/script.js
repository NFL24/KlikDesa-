function handleSubmit(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const nama = document.getElementById('nama').value.trim();
    const password = document.getElementById('password').value;
    
    if (password.length < 6) {
        showNotification('Password minimal 6 karakter!', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('nama', nama);
    formData.append('password', password);
    formData.append('role', selectedRole);
    
    if(currentAction === 'register') {
        const email = document.getElementById('email').value.trim();
        formData.append('email', email);
    }
    
    submitBtn.disabled = true;
    submitBtn.textContent = 'Memproses...';
    
    const endpoint = currentAction === 'register' ? 'register.php' : 'login.php';
    
    fetch(endpoint, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification(data.message, 'success');
            setTimeout(() => {
                window.location.href = 'layanan.php';
            }, 1500);
        } else {
            showNotification(data.message, 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = currentAction === 'register' ? 'DAFTAR' : 'MASUK';
        }
    })
    .catch(error => {
        showNotification('Terjadi kesalahan koneksi', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = currentAction === 'register' ? 'DAFTAR' : 'MASUK';
    });
}