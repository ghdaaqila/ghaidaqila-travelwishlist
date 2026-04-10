<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Visitly - Register</title>
    <link rel="stylesheet" href="{{ asset('vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <style>
    /* Auth */
    .auth .login-half-bg {
    background: url("{{ asset('images/auth/login-bg.jpg')}}");
    background-size: cover;
    }
    .auth .register-half-bg {
    background: url("{{ asset('images/auth/register-bg.jpg')}}");
    background-size: cover;
    }
    .auth.lock-full-bg {
    background: url("{{ asset('images/auth/lockscreen-bg.jpg')}}");
    background-size: cover;
    }
    .auth .lock-profile-img {
    width: 90px;
    height: 90px;
    border-radius: 100%;
    }
    .auth .auth-form-dark {
    background: rgba(0, 0, 0, 0.6);
    color: #ffffff;
    }
    .auth .auth-form-dark .form-control, .auth .auth-form-dark .select2-container--default .select2-selection--single, .select2-container--default .auth .auth-form-dark .select2-selection--single, .auth .auth-form-dark .select2-container--default .select2-selection--single .select2-search__field, .select2-container--default .select2-selection--single .auth .auth-form-dark .select2-search__field, .auth .auth-form-dark .typeahead,
    .auth .auth-form-dark .tt-query,
    .auth .auth-form-dark .tt-hint,
    .auth .auth-form-dark .form-select {
    border-color: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    }
    .auth .auth-form-dark .form-control:-ms-input-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single:-ms-input-placeholder, .select2-container--default .auth .auth-form-dark .select2-selection--single:-ms-input-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single .select2-search__field:-ms-input-placeholder, .select2-container--default .select2-selection--single .auth .auth-form-dark .select2-search__field:-ms-input-placeholder, .auth .auth-form-dark .typeahead:-ms-input-placeholder,
    .auth .auth-form-dark .tt-query:-ms-input-placeholder,
    .auth .auth-form-dark .tt-hint:-ms-input-placeholder,
    .auth .auth-form-dark .form-select:-ms-input-placeholder {
    color: #ffffff;
    }
    .auth .auth-form-dark .form-control:-moz-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single:-moz-placeholder, .select2-container--default .auth .auth-form-dark .select2-selection--single:-moz-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single .select2-search__field:-moz-placeholder, .select2-container--default .select2-selection--single .auth .auth-form-dark .select2-search__field:-moz-placeholder, .auth .auth-form-dark .typeahead:-moz-placeholder,
    .auth .auth-form-dark .tt-query:-moz-placeholder,
    .auth .auth-form-dark .tt-hint:-moz-placeholder,
    .auth .auth-form-dark .form-select:-moz-placeholder {
    color: #ffffff;
    }
    .auth .auth-form-dark .form-control::-moz-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single::-moz-placeholder, .select2-container--default .auth .auth-form-dark .select2-selection--single::-moz-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single .select2-search__field::-moz-placeholder, .select2-container--default .select2-selection--single .auth .auth-form-dark .select2-search__field::-moz-placeholder, .auth .auth-form-dark .typeahead::-moz-placeholder,
    .auth .auth-form-dark .tt-query::-moz-placeholder,
    .auth .auth-form-dark .tt-hint::-moz-placeholder,
    .auth .auth-form-dark .form-select::-moz-placeholder {
    color: #ffffff;
    }
    .auth .auth-form-dark .form-control::-webkit-input-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single::-webkit-input-placeholder, .select2-container--default .auth .auth-form-dark .select2-selection--single::-webkit-input-placeholder, .auth .auth-form-dark .select2-container--default .select2-selection--single .select2-search__field::-webkit-input-placeholder, .select2-container--default .select2-selection--single .auth .auth-form-dark .select2-search__field::-webkit-input-placeholder, .auth .auth-form-dark .typeahead::-webkit-input-placeholder,
    .auth .auth-form-dark .tt-query::-webkit-input-placeholder,
    .auth .auth-form-dark .tt-hint::-webkit-input-placeholder,
    .auth .auth-form-dark .form-select::-webkit-input-placeholder {
    color: #ffffff;
    }
    .auth .auth-form-light {
    background: #ffffff;
    }
    .auth .auth-form-light select {
    color: #c9c8c8;
    }
    .auth .auth-form-light .input-group .form-control:focus, .auth .auth-form-light .input-group .select2-container--default .select2-selection--single:focus, .select2-container--default .auth .auth-form-light .input-group .select2-selection--single:focus, .auth .auth-form-light .input-group .select2-container--default .select2-selection--single .select2-search__field:focus, .select2-container--default .select2-selection--single .auth .auth-form-light .input-group .select2-search__field:focus, .auth .auth-form-light .input-group .typeahead:focus,
    .auth .auth-form-light .input-group .tt-query:focus,
    .auth .auth-form-light .input-group .tt-hint:focus, .auth .auth-form-light .input-group .form-control:active, .auth .auth-form-light .input-group .select2-container--default .select2-selection--single:active, .select2-container--default .auth .auth-form-light .input-group .select2-selection--single:active, .auth .auth-form-light .input-group .select2-container--default .select2-selection--single .select2-search__field:active, .select2-container--default .select2-selection--single .auth .auth-form-light .input-group .select2-search__field:active, .auth .auth-form-light .input-group .typeahead:active,
    .auth .auth-form-light .input-group .tt-query:active,
    .auth .auth-form-light .input-group .tt-hint:active {
    border-color: #ebedf2;
    }
    .auth .auth-form-transparent {
    background: transparent;
    }
    .auth .auth-form-transparent .form-control, .auth .auth-form-transparent .select2-container--default .select2-selection--single, .select2-container--default .auth .auth-form-transparent .select2-selection--single, .auth .auth-form-transparent .select2-container--default .select2-selection--single .select2-search__field, .select2-container--default .select2-selection--single .auth .auth-form-transparent .select2-search__field, .auth .auth-form-transparent .typeahead,
    .auth .auth-form-transparent .tt-query,
    .auth .auth-form-transparent .tt-hint,
    .auth .auth-form-transparent .input-group-text {
    border-color: #c3bdbd;
    }
    .auth .auth-form-transparent .form-control:focus, .auth .auth-form-transparent .select2-container--default .select2-selection--single:focus, .select2-container--default .auth .auth-form-transparent .select2-selection--single:focus, .auth .auth-form-transparent .select2-container--default .select2-selection--single .select2-search__field:focus, .select2-container--default .select2-selection--single .auth .auth-form-transparent .select2-search__field:focus, .auth .auth-form-transparent .typeahead:focus,
    .auth .auth-form-transparent .tt-query:focus,
    .auth .auth-form-transparent .tt-hint:focus, .auth .auth-form-transparent .form-control:active, .auth .auth-form-transparent .select2-container--default .select2-selection--single:active, .select2-container--default .auth .auth-form-transparent .select2-selection--single:active, .auth .auth-form-transparent .select2-container--default .select2-selection--single .select2-search__field:active, .select2-container--default .select2-selection--single .auth .auth-form-transparent .select2-search__field:active, .auth .auth-form-transparent .typeahead:active,
    .auth .auth-form-transparent .tt-query:active,
    .auth .auth-form-transparent .tt-hint:active,
    .auth .auth-form-transparent .input-group-text:focus,
    .auth .auth-form-transparent .input-group-text:active {
    border-color: #c3bdbd;
    }
    .auth .auth-form-transparent .input-group-append .input-group-text,
    .auth .auth-form-transparent .input-group-prepend .input-group-text {
    padding: 1.1rem 0.75rem;
    }
    .auth .auth-form-transparent select {
    outline-color: #c3bdbd;
    }
    .auth.auth-img-bg {
    padding: 0;
    }
    @media (min-width: 768px) {
    .auth.auth-img-bg .auth-form-transparent {
        width: 55%;
        margin: auto;
    }
    }
    .auth .brand-logo {
    margin-bottom: 2rem;
    }
    .auth .brand-logo img {
    width: 150px;
    }
    .auth form .form-group {
    margin-bottom: 1.5rem;
    }
    .auth form .form-group label {
    font-size: 0.8125rem;
    }
    .auth form .form-group .form-control, .auth form .form-group .select2-container--default .select2-selection--single, .select2-container--default .auth form .form-group .select2-selection--single, .auth form .form-group .select2-container--default .select2-selection--single .select2-search__field, .select2-container--default .select2-selection--single .auth form .form-group .select2-search__field, .auth form .form-group .typeahead,
    .auth form .form-group .tt-query,
    .auth form .form-group .tt-hint {
    background: transparent;
    border-radius: 0;
    font-size: 0.9375rem;
    }
    .auth form .form-group .form-select {
    border-radius: 0;
    padding: 15.04px 31.04px;
    font-size: 0.9375rem;
    }
    .auth form .auth-form-btn {
    height: 50px;
    line-height: 1.5;
    }
    .auth form .auth-link {
    font-size: 0.875rem;
    }
    .auth form .auth-link:hover {
    color: initial;
    }
    .auth.multi-step-login {
    height: 100%;
    min-height: 100vh;
    background: #f2edf3;
    }
    .auth.multi-step-login .step-form {
    position: relative;
    width: auto;
    margin: 50px auto;
    text-align: center;
    }
    .auth.multi-step-login .step-form .step-progress {
    padding-left: 0;
    list-style-type: none;
    margin-bottom: 30px;
    overflow: hidden;
    counter-reset: step;
    display: flex;
    justify-content: space-around;
    }
    .auth.multi-step-login .step-form .step-progress li {
    position: relative;
    list-style-type: none;
    color: #343a40;
    font-size: 18px;
    font-weight: 500;
    float: left;
    }
    .auth.multi-step-login .step-form .step-progress li:before {
    display: flex;
    align-items: center;
    justify-content: center;
    content: counter(step);
    counter-increment: step;
    width: 30px;
    height: 30px;
    line-height: 20px;
    font-size: 16px;
    font-weight: 600;
    color: #343a40;
    background: #e7dee9;
    border-radius: 100px;
    margin: 0 auto 5px auto;
    }
    .auth.multi-step-login .step-form .step-progress li.active:before {
    background: #1bcfb4;
    color: #fff;
    }
    .auth.multi-step-login .step-form .step-progress li:first-child:after {
    content: none;
    }
    .auth.multi-step-login .step-form fieldset {
    background: #fff;
    border-radius: 10px;
    padding: 30px 30px;
    box-sizing: border-box;
    margin: 0 auto;
    width: 100%;
    position: relative;
    }
    .auth.multi-step-login .step-form fieldset:not(:first-of-type) {
    display: none;
    }
    .auth.multi-step-login .step-form .form-control, .auth.multi-step-login .step-form .select2-container--default .select2-selection--single, .select2-container--default .auth.multi-step-login .step-form .select2-selection--single, .auth.multi-step-login .step-form .select2-container--default .select2-selection--single .select2-search__field, .select2-container--default .select2-selection--single .auth.multi-step-login .step-form .select2-search__field, .auth.multi-step-login .step-form .typeahead,
    .auth.multi-step-login .step-form .tt-query,
    .auth.multi-step-login .step-form .tt-hint {
    height: 40px;
    border-radius: 4px;
    }
    @media (max-width: 576px) {
    .auth.multi-step-login .step-form {
        width: 100%;
    }
    }
    </style>
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
          <div class="row flex-grow">
            <div class="col-lg-4 mx-auto">
              <div class="auth-form-light text-left p-5">

                <div class="brand-logo">
                  <img src="{{ asset('images/Visitlylogo2.png') }}">
                </div>
                <h4>New here?</h4>
                <h6 class="font-weight-light">Create your account. It's free and only takes a minute.</h6>

                <form class="pt-3" method="POST" action="{{ route('register') }}">
                  @csrf

                  {{-- Name --}}
                  <div class="form-group">
                    <input 
                      id="name" 
                      type="text" 
                      class="form-control form-control-lg @error('name') is-invalid @enderror" 
                      name="name" 
                      value="{{ old('name') }}" 
                      placeholder="Full Name"
                      required autocomplete="name" autofocus>
                    @error('name')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- Email --}}
                  <div class="form-group">
                    <input 
                      id="email" 
                      type="email" 
                      class="form-control form-control-lg @error('email') is-invalid @enderror" 
                      name="email" 
                      value="{{ old('email') }}" 
                      placeholder="Email Address"
                      required autocomplete="email">
                    @error('email')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- Password --}}
                  <div class="form-group">
                    <input 
                      id="password" 
                      type="password" 
                      class="form-control form-control-lg @error('password') is-invalid @enderror" 
                      name="password" 
                      placeholder="Password"
                      required autocomplete="new-password">
                    @error('password')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- Confirm Password --}}
                  <div class="form-group">
                    <input 
                      id="password-confirm" 
                      type="password" 
                      class="form-control form-control-lg" 
                      name="password_confirmation" 
                      placeholder="Confirm Password"
                      required autocomplete="new-password">
                  </div>

                  {{-- Submit --}}
                  <div class="mt-3 d-grid gap-2">
                    <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                      SIGN UP
                    </button>
                  </div>

                  {{-- Already have account --}}
                  <div class="text-center mt-4 font-weight-light">
                    Already have an account? <a href="{{ route('login') }}" class="text-primary">Sign in</a>
                  </div>

                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/misc.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <script src="{{ asset('js/jquery.cookie.js') }}"></script>
  </body>
</html>