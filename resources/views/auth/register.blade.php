<!DOCTYPE html> 
<html lang="en"> 
<head> 
<meta charset="utf-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0"> 
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}"> 
<title>Register - Aplikasi Kasir</title> 

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}"> 
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}"> 
<link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}"> 
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}"> 
</head> 
<body> 
<div class="main-wrapper account-wrapper bg-wrapper"> 
  <div class="account-page"> 
    <div class="account-center"> 
      <div class="account-logo"> 
        <a href="#"><img src="{{ asset('assets/img/logo.png') }}" alt="Logo"></a> 
      </div> 

      <div class="account-box"> 
        <div class="login-header"> 
          <h3>Create an Account</h3> 
          <p>Sign up to get started</p> 
        </div> 

        <form method="POST" action="{{ route('register') }}" class="form-signin"> 
          @csrf 
          
          <div class="form-group"> 
            <label>Full Name</label>
            <input type="text" 
                   name="name" 
                   autofocus 
                   class="form-control @error('name') is-invalid @enderror" 
                   placeholder="Enter your name" 
                   value="{{ old('name') }}"> 
            <span class="profile-views"><img src="{{ asset('assets/img/icon/user.jpg') }}" alt="" style="width: 20px; height: 20px; border-radius: 50%;" /></span> 
            @error('name') 
              <div class="invalid-feedback d-block">{{ $message }}</div> 
            @enderror 
          </div>

          <div class="form-group"> 
            <label>Email Address</label>
            <input type="email" 
                   name="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   placeholder="Enter your email" 
                   value="{{ old('email') }}"> 
            <span class="profile-views"><img src="{{ asset('assets/img/icon/lock-icon-01.svg') }}" alt="" /></span> 
            @error('email') 
              <div class="invalid-feedback d-block">{{ $message }}</div> 
            @enderror 
          </div> 

          <div class="form-group"> 
            <label>Password</label>
            <div class="input-group">
              <input type="password" 
                     id="register-password"
                     name="password" 
                     class="form-control @error('password') is-invalid @enderror" 
                     placeholder="Enter your password">
              <button class="btn btn-outline-secondary" type="button" id="toggle-register-password">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <span class="profile-views"><img src="{{ asset('assets/img/icon/lock-icon-02.svg') }}" alt="" /></span> 
            @error('password') 
              <div class="invalid-feedback d-block">{{ $message }}</div> 
            @enderror 
          </div> 

          <div class="form-group text-center"> 
            <button type="submit" class="btn btn-primary account-btn"> 
              Sign Up <i class="fas fa-arrow-right ms-1"></i> 
            </button> 
          </div>
          <div class="text-center register-link mt-3">
              Already have an account? <a href="{{ route('login') }}">Login Now</a>
          </div>
        </form> 

      </div> 
    </div> 
  </div> 
</div> 

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script> 
<script src="{{ asset('assets/js/popper.min.js') }}"></script> 
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script> 
<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script> 
<script src="{{ asset('assets/js/app.js') }}"></script> 
<script>
  document.getElementById('toggle-register-password').addEventListener('click', function() {
    var input = document.getElementById('register-password');
    var isPassword = input.getAttribute('type') === 'password';
    input.setAttribute('type', isPassword ? 'text' : 'password');
    this.innerHTML = isPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
  });
</script>
</body> 
</html>