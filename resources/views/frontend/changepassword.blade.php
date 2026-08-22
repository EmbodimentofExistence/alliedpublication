@include('frontend.include.header')
@if($errors->any())<div class="frontend-sweetmessage"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="inner-hero"><div class="container text-center"><h1>Reset Password</h1></div></div>
<div class="login py-5"><div class="container"><div class="row"><div class="col-lg-4 col-md-6 col-sm-12 m-auto contact-form text-center">
<form action="{{ route('password.update') }}" method="POST">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<div class="form-group"><label for="reset-email">Email</label><input type="email" name="email" id="reset-email" class="form-control" value="{{ old('email', $email) }}" required></div>
<div class="form-group"><label for="password">New Password</label><input type="password" name="password" id="password" class="form-control" minlength="8" required></div>
<div class="form-group"><label for="password_confirmation">Confirm Password</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" required></div>
<button type="submit" class="btn btn-outline-dark">Change Password</button>
</form></div></div></div></div>
@include('frontend.include.footer')
