@if (!auth()->check())
    <div class="modal auto-off fade" id="login" tabindex="-1" role="dialog" aria-labelledby="loginmodal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered login-pop-form" role="document">
            <div class="modal-content" id="loginmodal">
                <div class="modal-header">
                    <h5 class="modal-title" id="login-modal-label"><img src="{{ config('company.app.logo') }}"
                            alt="" class="w-50"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-login-form">
                        {{-- <div class="col-12 text-center social-login">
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
                        </div> --}}
                        <form id="ajax-form-login" action="#" onsubmit="return false;">
                            <div class="form-floating mb-4">
                                <input type="email" class="form-control" name="email" data-error=".email-error"
                                    placeholder="Email ID">
                                <label>Email ID</label>
                                <div class="email-error"></div>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" name="password" placeholder="Password"
                                    data-error=".password-error">
                                <label>Password</label>
                                <div class="password-error"></div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary w-100 font--bold btn-lg">Log
                                    In</button>
                            </div>

                            <div class="form-group">
                                <div class="ajax-message"></div>
                            </div>
                            {{-- 
                            <div class="modal-flex-item mb-3">
                                <div class="modal-flex-first">
                                </div>
                                <div class="modal-flex-last">
                                    <a href="JavaScript:Void(0);">Forget Password?</a>
                                </div>
                            </div> --}}
                        </form>
                    </div>

                </div>
                {{-- <div class="modal-footer">
                    <p>Don't have an account yet?<a href="#" class="theme-cl font--bold ms-1">Sign Up</a></p>
                </div> --}}
            </div>
        </div>
    </div>
    {{-- Modern OTP Login Modal --}}
    <div class="modal auto-off fade" id="login-with-otp" tabindex="-1" role="dialog" aria-labelledby="loginOtpModal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered login-pop-form" role="document">
            <div class="modal-content" id="loginOtpModal">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title w-100 text-center">
                        <img src="{{ config('company.app.logo') }}" alt="" class="w-50">
                    </h5>
                    <button type="button" class="btn-close position-absolute" style="right: 15px; top: 15px;"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    {{-- Step 1: Phone Number Input --}}
                    <div id="otp-step-phone" class="otp-step">
                        <div class="text-center mb-4">
                            <div class="otp-icon-wrapper mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" class="text-primary">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>
                            <h5 class="fw-bold mb-2">Login with OTP</h5>
                            <p class="text-muted small mb-0">Enter your mobile number to receive a verification code</p>
                        </div>
                        <form id="ajax-form-send-otp" onsubmit="return false;">
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-2">Mobile Number</label>
                                {{-- <div class="input-group input-group-lg otp-phone-input">
                                    <span class="input-group-text bg-white border-end-0 pe-2">
                                        <img src="https://flagcdn.com/w20/in.png" width="20" height="15"
                                            alt="IN" class="me-2" style="border-radius: 2px;">
                                        <span class="text-dark fw-semibold">+91</span>
                                    </span>
                                    
                                </div> --}}
                                <input type="tel" class="form-control border-start-0 fw-medium" name="phone"
                                    placeholder="Enter 10-digit number" maxlength="10" pattern="[0-9]*"
                                    inputmode="numeric" data-error=".phone-error" autocomplete="tel"
                                    style="font-size: 1.1rem; letter-spacing: 1px;">
                                <div class="phone-error text-danger small mt-1"></div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg fw-semibold otp-submit-btn">
                                <span class="btn-text">Send OTP</span>
                                <span class="btn-loader d-none">
                                    <span class="spinner-border spinner-border-sm me-2"
                                        role="status"></span>Sending...
                                </span>
                            </button>
                            <div class="ajax-message mt-3"></div>
                        </form>
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">
                                By continuing, you agree to our
                                <a href="{{ route('www.static.terms-and-conditions') }}"
                                    class="text-primary">Terms</a> &
                                <a href="{{ route('www.static.privacy-policy') }}" class="text-primary">Privacy
                                    Policy</a>
                            </p>
                        </div>
                    </div>

                    {{-- Step 2: OTP Verification --}}
                    <div id="otp-step-verify" class="otp-step d-none">
                        <div class="text-center mb-4">
                            <div class="otp-icon-wrapper mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" class="text-primary">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2">
                                    </rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </div>
                            <h5 class="fw-bold mb-2">Verify OTP</h5>
                            <p class="text-muted small mb-0">We've sent a 4-digit code to</p>
                            <p class="fw-semibold mb-0">
                                <span id="otp-display-phone">+91 XXXXXXXXXX</span>
                                <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-primary"
                                    id="otp-change-phone">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                            </p>
                        </div>
                        <form id="ajax-form-verify-otp" onsubmit="return false;">
                            <input type="hidden" name="phone" id="otp-hidden-phone">
                            <div class="mb-4">
                                <div class="otp-input-container d-flex justify-content-center gap-3">
                                    <input type="text" class="otp-input form-control text-center fw-bold"
                                        maxlength="1" pattern="[0-9]*" inputmode="numeric" data-index="0"
                                        autocomplete="one-time-code">
                                    <input type="text" class="otp-input form-control text-center fw-bold"
                                        maxlength="1" pattern="[0-9]*" inputmode="numeric" data-index="1">
                                    <input type="text" class="otp-input form-control text-center fw-bold"
                                        maxlength="1" pattern="[0-9]*" inputmode="numeric" data-index="2">
                                    <input type="text" class="otp-input form-control text-center fw-bold"
                                        maxlength="1" pattern="[0-9]*" inputmode="numeric" data-index="3">
                                </div>
                                <input type="hidden" name="otp" id="otp-combined-value">
                                <div class="otp-error text-danger small mt-2 text-center"></div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg fw-semibold otp-verify-btn">
                                <span class="btn-text">Verify & Login</span>
                                <span class="btn-loader d-none">
                                    <span class="spinner-border spinner-border-sm me-2"
                                        role="status"></span>Verifying...
                                </span>
                            </button>
                            <div class="ajax-message mt-3"></div>
                        </form>
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-2">Didn't receive the code?</p>
                            <button type="button" class="btn btn-link p-0 text-primary fw-semibold"
                                id="otp-resend-btn" disabled>
                                <span id="resend-text">Resend OTP</span>
                                <span id="resend-timer" class="text-muted"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* OTP Modal Styles */
        #login-with-otp .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        #login-with-otp .otp-icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.1) 0%, rgba(var(--bs-primary-rgb), 0.05) 100%);
            border-radius: 50%;
        }

        #login-with-otp .otp-phone-input {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        #login-with-otp .otp-phone-input:focus-within {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), 0.15);
        }

        #login-with-otp .otp-phone-input .input-group-text {
            border: none;
            background: #fff;
            padding-right: 8px;
        }

        #login-with-otp .otp-phone-input .form-control {
            border: none;
            background: #fff;
        }

        #login-with-otp .otp-phone-input .form-control:focus {
            box-shadow: none;
            outline: none;
        }

        #login-with-otp .otp-phone-input .form-control::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        /* OTP Input Boxes */
        #login-with-otp .otp-input {
            width: 48px;
            height: 56px;
            font-size: 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        #login-with-otp .otp-input:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), 0.15);
            outline: none;
        }

        #login-with-otp .otp-input.filled {
            border-color: var(--bs-primary);
            background-color: rgba(var(--bs-primary-rgb), 0.05);
        }

        #login-with-otp .otp-input.error {
            border-color: #ef4444;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        #login-with-otp .otp-submit-btn,
        #login-with-otp .otp-verify-btn {
            padding: 14px 24px;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        #login-with-otp .otp-submit-btn:hover:not(:disabled),
        #login-with-otp .otp-verify-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(var(--bs-primary-rgb), 0.3);
        }

        #login-with-otp #otp-resend-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #login-with-otp #otp-resend-btn:not(:disabled):hover {
            text-decoration: underline;
        }

        /* Success Animation */
        #login-with-otp .otp-success {
            animation: successPulse 0.5s ease;
        }

        @keyframes successPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Responsive */
        @media (max-width: 576px) {
            #login-with-otp .otp-input {
                width: 42px;
                height: 50px;
                font-size: 1.25rem;
            }

            #login-with-otp .otp-input-container {
                gap: 6px !important;
            }
        }
    </style>
@endif

<div class="modal fade" id="become-distributor" tabindex="-1" aria-labelledby="become-distributor-label"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="become-distributor-label">Become A Distributor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="ajax-form-distributor">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" data-error=".name-error" name="name"
                                    placeholder="Your Name">
                                <label for="name">Your Name</label>
                            </div>
                            <div class="name-error"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="tel" class="form-control" data-error=".phone-error" name="phone"
                                    placeholder="Your Phone no.">
                                <label>Your Phone no.</label>
                            </div>
                            <div class="phone-error"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="email" class="form-control" data-error=".email-error" name="email"
                                    placeholder="Your Email">
                                <label for="email">Your Email</label>
                            </div>
                            <div class="email-error"></div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">Submit</button>
                        </div>
                        <div class="col-12">
                            <div class="ajax-message"></div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
