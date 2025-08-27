<?php render('includes/header', ['title' => $title]) ?>

<main class="  bg-light d-flex align-items-center justify-content-center" ">


<div class=" container bg-light d-flex align-items-center justify-content-center">

    <div class="card shadow-lg w-100" style="max-width: 480px; margin-top: 50px;">
        <div class="card-body">
            <div class="text-center">
                <h1 class="card-title h3">CKT-UTAS MIS</h1>
                <p class="card-text text-muted">Sign in below to access MIS portal</p>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">Please fix the errors below</div>
                <?php endif;

                if (session('error')) {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" <!--
                    style="background-color: rgb(255, 81, 0); color: antiquewhite;"> -->
                        <strong>Error!</strong> <?= session('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php
                    unset($_SESSION['error']);
                } ?>
            </div>
            <div class="mt-4">
                <form action="" method="post">
                    <div class="mb-4">
                        <label class="form-label">student ID</label>
                        <?php $_SESSION['csrf_token'] = generateCSRFToken(); ?>
                        <div class="input-group">
                            <input type="text" name="s_id" value="<?= old_value('s_id') ?>" class="form-control"
                                placeholder="202104100">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                        </div>

                        <?php if (!empty($errors['email'])): ?>
                            <div class="text-danger"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-4">
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" value="<?= old_value('password') ?>"
                                    id="password" class="form-control" placeholder="Enter your password">
                                <span class="input-group-text password-toggle" id="togglePassword"
                                    style="cursor:pointer;">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>

                        <?php if (!empty($errors['email'])): ?>
                            <div class="text-danger"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-check">
                        <div>
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                            <a style='float:right' href="<?= ROOT('recover_pwd') ?>"
                                class="text-decoration-none ">Forgot password?</a>
                            <br><br>
                        </div>

                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark btn-lg">Sign in</button>
                    </div>
                    <p class="text-center text-muted mt-4">Don't have an account yet?
                        <a href="<?= ROOT('signup') ?>" class="text-decoration-none">Sign up</a>.
                    </p>
                </form>
            </div>
        </div>
    </div>


    </div>



</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Password toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');
        if (togglePassword && passwordField) {
            togglePassword.addEventListener('click', function () {
                const icon = togglePassword.querySelector('#toggleIcon');
                const isPassword = passwordField.type === 'password';
                passwordField.type = isPassword ? 'text' : 'password';
                if (icon) {
                    icon.classList.toggle('fa-eye', !isPassword);
                    icon.classList.toggle('fa-eye-slash', isPassword);
                }
            });
        }

        // AJAX login
        const form = document.querySelector('form');
        const ROOT = '<?= ROOT ?>';
        if (!form) return;

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            // Clear previous errors
            form.querySelectorAll('.text-danger').forEach(el => el.textContent = '');
            let alertDiv = form.querySelector('.alert-danger');
            if (alertDiv) alertDiv.remove();

            const formData = new FormData(form);

            try {
                const response = await fetch(`${ROOT}/home/login`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= $_SESSION['csrf_token'] ?? '' ?>'
                    }
                });

                let data;
                try {
                    data = await response.json();
                } catch (jsonError) {
                    alert('Server returned an invalid response. Please try again.');
                    return;
                }

                if (data.success && data.role) {
                    // Set a toast message in localStorage to show after redirect
                    localStorage.setItem('toast_message', 'Login successful! Welcome back. ' + data.student_id);
                    showToast(data.message || 'Login successful, check your email for verification code', 'success');
                    window.location.href = `${ROOT}/verification`;
                } else {
                    // Show field errors
                    if (data.errors) {
                        for (const [field, message] of Object.entries(data.errors)) {
                            const errorElem = form.querySelector(`[name="${field}"]`)?.closest('.mb-4')?.querySelector('.text-danger');
                            if (errorElem) errorElem.textContent = message;
                        }
                    }
                    // Show general error
                    if (data.message) {
                        alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger';
                        alertDiv.textContent = data.message;
                        form.prepend(alertDiv);
                    }
                }
            } catch (e) {
                alert('An error occurred. Please try again.');
            }
        });

         function showToast(message, type = 'success') {
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.position = 'fixed';
            toastContainer.style.top = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = 1080;
            document.body.appendChild(toastContainer);
        }

        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type} border-0 show`;
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;

        toastContainer.appendChild(toast);
        setTimeout(() => {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', () => toast.remove());
        }, 4000);
    }
    });
   
</script>
<?php render('includes/footer') ?>