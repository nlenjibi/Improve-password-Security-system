<?php render('includes/header', ['title' => $title]) ?>
<main>

    <div class="container">

        <div class="card" style="margin:auto; margin-top: 50px; width: 50%;">
            <div class="card-header text-center">
                
           Login Form
               <?php if (!empty($errors)):?>
                      <div class="alert alert-danger">Please fix the errors below</div>
                    <?php endif;?>
            </div>
            <div class="card-body">
                <form class="row g-3" method="post" action="<?=ROOT("login")?>" >
                 
                    <div class="col-12">
                        <label for="validationDefaultUsername" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend2">@</span>
                            <input  name="email" type="email" class="form-control" 
                                aria-describedby="inputGroupPrepend2" value="<?=old_value('email')?>" required>
                                 <?php if(!empty($errors['email'])):?>
                        <div class="text-danger"><?=$errors['email']?></div>
                      <?php endif;?>
                        </div>
                    </div>


                    <div class="col-12">
                        <label for="validationDefault05" class="form-label">Password</label>
                        <input name="password" type="password" class="form-control" value="<?=old_value('password')?>" required>
                         <?php if(!empty($errors['email'])):?>
                        <div class="text-danger"><?=$errors['email']?></div>
                      <?php endif;?>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value=""  required>
                            <label class="form-check-label" for="invalidCheck2">
                                Agree to terms and conditions
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<?php render('includes/footer') ?>```