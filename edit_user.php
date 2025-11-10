<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_user.php" method="POST" id="edit-user-form">
                <input type="hidden" id="edit_user_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_fullName" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="edit_fullName" name="full_name" required>
                        <div class="invalid-feedback">
                            Please enter a full name.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                        <div class="invalid-feedback">
                            Please enter a valid email.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_username" class="form-label">Username *</label>
                        <input type="text" class="form-control" id="edit_username" name="username" required>
                        <div class="invalid-feedback">
                            Please enter a username.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit user form validation
        document.getElementById('edit-user-form').addEventListener('submit', function(e) {
            const fullName = document.getElementById('edit_fullName');
            const email = document.getElementById('edit_email');
            const username = document.getElementById('edit_username');
            
            let isValid = true;
            
            // Reset validation states
            [fullName, email, username].forEach(field => {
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
            
            if (!username.value) {
                username.classList.add('is-invalid');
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