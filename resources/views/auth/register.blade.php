@extends('layouts.app')

@section('content')
<section class="py-5 my-5">
    <div class="containter text-center mt-3 pt-5">
        <h2 class="font-weight-bold mb-3">Register</h2>
        
    </div>

    <div class="container mx-auto">
        <form action="{{ route('UserRegisterSubmit') }}" id="register-form" method="POST">
            @csrf
          <p style="color:red;"><?php if(isset($_GET['error'])){echo $_GET["error"];} ?></p>
            <div class="form-group">
                <label for="">Name</label>
                <input type="text" class="form-control" id="register-name" name="name" placeholder="Name" required>
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="text" class="form-control" id="register-email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" class="form-control" id="register-password" name="password" placeholder="Password" required>
            </div>
            <div class="form-group">
                <label for="">Confirm Password</label>
                <input type="password" class="form-control" id="register-confirm-password" name="password_confirmation" placeholder="confirm-password" required>
            </div>
            <div class="form-group">
                 <input type="hidden" name="role" value="user">
            </div>
            <div class="form-group">
                <input type="submit" class="btn" id="register-btn" name="register" value="Register">
            </div>
            <div class="form-group">
                <a href="{{ route('Userlogin') }}" id="login-url" class="btn">Do you have an account? Login</a>
            </div>
        </form>
    </div>
</section>
@endsection