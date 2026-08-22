@include('frontend.include.header')
@if(session('message'))<div class="frontend-sweetmessage"><p>{{ session('message') }}</p></div>@endif
@if($errors->any())<div class="frontend-sweetmessage"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="inner-hero"><div class="container text-center"><h1>Login</h1></div></div>
<div class="login py-5"><div class="container"><div class="row"><div class="col-lg-4 col-md-6 col-sm-12 m-auto contact-form text-center">
<form action="{{ route('user-login') }}" method="POST">@csrf
<div class="form-group"><label for="email">Email</label><input type="email" name="useremail" class="form-control" id="email" value="{{ old('useremail') }}" required></div>
<div class="form-group"><label for="pw">Password</label><input type="password" name="userpassword" class="form-control" id="pw" required></div>
<button type="submit" class="btn btn-outline-dark">Login</button>
</form>
<a href="{{ url('/login/google') }}"><button type="button" class="login-with-google-btn">Sign in with Google</button></a>
<p class="text-center mt-4"><a href="{{ route('password.request') }}">Forgot Password?</a></p>
</div></div></div></div>
@include('frontend.include.footer')
