<div class="modal fade" id="login-modal" tabindex="-1" aria-labelledby="login-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="login-modal-label"><img src="{{ config('services.app.logo') }}" alt=""
                        class="img-fluid"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row gy-3" id="ajax-form-login">
                    <div class="col-12 text-center social-login">
                        <p class="text-center">-- SIGN IN WITH --</p>
                        <div class="row g-0">
                            <div class="col social-auth">
                                <a href="/auth/facebook">
                                    <img src="{{ asset('www') }}/img/facebook.png" alt="">
                                    <span>Facebook</span>
                                </a>
                            </div>
                            <div class="col social-auth">
                                <a href="/auth/google">
                                    <img src="{{ asset('www') }}/img/google.png" alt="">
                                    <span>Gmail</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <hr>
                        <p class="text-center">-- OR --</p>
                    </div>
                    <div class="col-12">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" name="email" aria-describedby="emailHelp">
                    </div>
                    <div class="col-12">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-dark w-100">Submit</button>
                    </div>
                    <div class="col-12">
                        <div class="ajax-message"></div>
                    </div>
                </form>
                <hr>
                <p class="text-center">
                    Don't have a account- <a href="" id="register"> Create New Account</a>
                </p>
            </div>
        </div>
    </div>
</div>
