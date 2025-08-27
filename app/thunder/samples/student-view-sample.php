<?= render('student/header', ['title' => $title]) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/{viewname}.css') ?>">
<main class="main-content">
    <div class="container-fluid">
        <div class="container" id="pricing">
            <!-- Pricing Text -->
            <h2 class="display-2 fw-light text-center mb-2">
                Manage Users
            </h2>
            <!-- Muted Text -->
            <p class="text-muted text-center mb-5">
                Manage your users and their roles effectively.
            </p>
            <!-- Pricing Cards -->
            <div class="row justify-content-center " style="width: 75vw;">
                <div class="col-12 col-md-6 col-sm-12 col-xs-12 col-lg-12">
                    <div class="card mb-4 rounded-3 shadow-sm border-primary">
                        <div class="card-header py-3 text-white bg-primary border-primary">
                            <h4 class="my-0 fw-normal">Users Table</h4>
                        </div>
                        <div class="card-body">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?= render('student/footer') ?>