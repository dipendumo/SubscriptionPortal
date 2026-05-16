<div class="d-flex align-items-center justify-content-center" style="height:100vh;">
    <div class="login-card p-4 bg-white rounded shadow" style="max-width:400px; width:100%;">
        <h3 class="text-center mb-4">Login to Portal</h3>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>
        <form method="post" action="<?= site_url('login_user'); ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <div class="mb-3 text-center">
                <a href="<?= site_url('register'); ?>" class="btn"><u>Register</u></a>
            </div>
        </form>
    </div>
</div>
