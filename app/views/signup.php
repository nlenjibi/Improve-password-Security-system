<?php render('includes/header', ['title' => $title]) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT("assets/css/style.css") ?>">

<nav class="navbar navbar-expand-lg navbar-light navbar-laravel">
    <div class="container">
        <a class="navbar-brand text-white" href="#">Register Form</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= ROOT('') ?>">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= ROOT('signup') ?>"
                        style="font-weight:bold; color:black; text-decoration:underline">Register</a>
                </li>
            </ul>

        </div>
    </div>
</nav>

<main class="login-form">
    <div class="cotainer">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Register</div>
                    <div class="card-body">
                        <form action="#" method="POST" name="register">
                            <?php $_SESSION['csrf_token'] = generateCSRFToken(); ?>
                            <div class="form-group row">
                                <label for="email_address" class="col-md-4 col-form-label text-md-right">E-Mail
                                    Address</label>
                                <div class="col-md-6">
                                    <input type="text" id="email_address" class="form-control" name="email" required
                                        autofocus>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-md-4 col-form-label text-md-right">Student ID</label>
                                <div class="col-md-6">
                                    <input type="text" id="s_id" class="form-control" name="s_id" required>

                                </div>
                            </div>

                            <div class="col-md-6 offset-md-4">
                                <input type="submit" value="Register" name="register">
                            </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {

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
                const response = await fetch(`${ROOT}/signup/register`, {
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

                if (data.success) {
                    // Set a toast message in localStorage to show after redirect
                    localStorage.setItem('toast_message', 'Account Registration successful!, Please login to continue.');
                    showToast(data.message || 'Course dropped successfully', 'success');
                    window.location.href = `${ROOT}/home`;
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
</script>
<?php render('includes/footer') ?>