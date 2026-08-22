@include('frontend.include.header')
@if(session('message'))<div class="frontend-sweetmessage"><p>{{ session('message') }}</p></div>@endif
@if($errors->any())<div class="frontend-sweetmessage"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="inner-hero"><div class="container text-center"><h1>Reset Password</h1></div></div>
<div class="login py-5"><div class="container"><div class="row"><div class="col-lg-4 col-md-6 col-sm-12 m-auto contact-form text-center">
<form action="{{ route('password.email') }}" method="POST">@csrf
<div class="form-group"><label for="reset-email">Email</label><input type="email" class="form-control" name="email" id="reset-email" value="{{ old('email') }}" required></div>
<button type="submit" class="btn btn-outline-dark">Send Reset Link</button>
</form></div></div></div></div>
@include('frontend.include.footer')
