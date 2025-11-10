<?php
session_start();
include_once 'database.php';
include_once 'models/User.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user_model = new User($db);

// Read all users
$stmt = $user_model->read();
$users = $stmt->getAll(); // Use getAll() instead of fetchAll()

$current_user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Web System - Profile</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .profile-card, .users-card {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/nav.php'; ?>

    <!-- Profile Page -->
    <div class="container" id="profile-page">
        <div class="profile-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>User Profile</h2>
                <button class="btn btn-outline-primary d-lg-none" id="hamburger-menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Profile Picture">
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <p><?php echo htmlspecialchars($current_user['full_name']); ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <p><?php echo htmlspecialchars($current_user['email']); ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <p><?php echo htmlspecialchars($current_user['username']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users List -->
        <div class="users-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Users Management</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-user-plus me-1"></i>Add New User
                </button>
            </div>

            <?php if(isset($_GET['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php
                    if($_GET['message'] == 'created') {
                        echo "User created successfully!";
                    } elseif($_GET['message'] == 'updated') {
                        echo "User updated successfully!";
                    } elseif($_GET['message'] == 'deleted') {
                        echo "User deleted successfully!";
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php
                    if($_GET['error'] == 'username_exists') {
                        echo "Username already exists!";
                    } elseif($_GET['error'] == 'email_exists') {
                        echo "Email already exists!";
                    } elseif($_GET['error'] == 'delete_failed') {
                        echo "Failed to delete user!";
                    } elseif($_GET['error'] == 'cannot_delete_self') {
                        echo "You cannot delete your own account!";
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($users) > 0): ?>
                            <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary edit-user" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editUserModal"
                                                data-id="<?php echo $user['id']; ?>"
                                                data-fullname="<?php echo htmlspecialchars($user['full_name']); ?>"
                                                data-email="<?php echo htmlspecialchars($user['email']); ?>"
                                                data-username="<?php echo htmlspecialchars($user['username']); ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="delete_user.php?id=<?php echo $user['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Are you sure you want to delete this user?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <?php include 'add_user.php'; ?>

    <!-- Edit User Modal -->
    <?php include 'edit_user.php'; ?>

    <!-- Hamburger Menu (Mobile) -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="hamburgerOffcanvas">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div class="list-group">
                <a href="profile.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-user me-2"></i>Profile
                </a>
                <a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-user-plus me-2"></i>Add User
                </a>
                <a href="logout.php" class="list-group-item list-group-item-action text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hamburger menu toggle
            document.getElementById('hamburger-menu').addEventListener('click', function() {
                const offcanvas = new bootstrap.Offcanvas(document.getElementById('hamburgerOffcanvas'));
                offcanvas.show();
            });

            // Edit user modal population
            const editButtons = document.querySelectorAll('.edit-user');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const fullName = this.getAttribute('data-fullname');
                    const email = this.getAttribute('data-email');
                    const username = this.getAttribute('data-username');

                    document.getElementById('edit_user_id').value = id;
                    document.getElementById('edit_fullName').value = fullName;
                    document.getElementById('edit_email').value = email;
                    document.getElementById('edit_username').value = username;
                });
            });
        });
    </script>
</body>
</html>