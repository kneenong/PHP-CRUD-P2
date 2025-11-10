<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="create_user.php" method="POST" id="add-user-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="fullName" name="full_name" required>
                        <div class="invalid-feedback">
                            Please enter a full name.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback">
                            Please enter a valid email.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="newUsername" class="form-label">Username *</label>
                        <input type="text" class="form-control" id="newUsername" name="username" required>
                        <div class="invalid-feedback">
                            Please enter a username.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="autoPassword" class="form-label">Password *</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="autoPassword" name="password" readonly required>
                            <button class="btn btn-outline-secondary" type="button" id="generate-password">
                                <i class="fas fa-sync-alt"></i> Generate
                            </button>
                        </div>
                        <small class="form-text text-muted">Password will be auto-generated. User can change it later.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generate random password
        document.getElementById('generate-password').addEventListener('click', function() {
            // Using a simple API to generate a random password
            fetch('https://api.api-ninjas.com/v1/passwordgenerator?length=12')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('autoPassword').value = data.random_password;
                })
                .catch(error => {
                    // Fallback if API fails
                    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
                    let password = '';
                    for (let i = 0; i < 12; i++) {
                        password += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    document.getElementById('autoPassword').value = password;
                });
        });

        // Add user form validation
        document.getElementById('add-user-form').addEventListener('submit', function(e) {
            const fullName = document.getElementById('fullName');
            const email = document.getElementById('email');
            const newUsername = document.getElementById('newUsername');
            const password = document.getElementById('autoPassword');
            
            let isValid = true;
            
            // Reset validation states
            [fullName, email, newUsername, password].forEach(field => {
                field.classList.remove('is-invalid');
            });
            
            if (!fullName.value) {
                fullName.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!email.value || !isValidEmail(email.value)) {
                email.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!newUsername.value) {
                newUsername.classList.add('is-invalid');
                isValid = false;
            }

            if (!password.value) {
                password.classList.add('is-invalid');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Helper function to validate email
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    });
</script>