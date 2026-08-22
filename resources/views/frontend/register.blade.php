@include('frontend.include.header')
@if(session('message'))
<div class="frontend-sweetmessage"><p>{{ session('message') }}</p></div>
@endif
@if($errors->any())
<div class="frontend-sweetmessage"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="inner-hero"><div class="container text-center"><h1>Register Now</h1></div></div>
<div class="register py-5">
    <div class="container">
        <div class="row"><div class="col-lg-5 col-md-7 col-sm-12 m-auto contact-form">
            <form action="{{ route('registerUser') }}" method="POST" novalidate>
                @csrf
                <div class="form-group"><label for="name">Full Name</label><input type="text" class="form-control" name="name" id="name" value="{{ old('name', session('google_profile.name')) }}" required maxlength="120"></div>
                <div class="form-group"><label for="email">Email</label><input type="email" class="form-control" name="email" id="email" value="{{ old('email', session('google_profile.email')) }}" required maxlength="255"></div>
                <div class="form-group"><label for="password">Password</label><input type="password" class="form-control" name="password" id="password" required minlength="8"></div>
                <div class="form-group"><label for="password_confirmation">Confirm Password</label><input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required minlength="8"></div>
                <div class="form-group"><label for="phone">Phone Number</label><input type="tel" class="form-control" name="mobile_number" id="phone" value="{{ old('mobile_number') }}" required maxlength="20"></div>
                <div class="form-group"><label for="district">District</label><select class="form-select" name="user_district" id="district" required><option value="" disabled {{ old('user_district') ? '' : 'selected' }}>Select district</option>@foreach($userDistrict as $item)<option value="{{ $item->id }}" @selected(old('user_district') == $item->id)>{{ $item->title }}</option>@endforeach</select></div>
                <div class="form-group"><label for="city">City / VDC</label><input type="text" name="user_city" class="form-control" id="city" value="{{ old('user_city') }}" required maxlength="120"></div>
                <div class="form-group"><label for="school">School Name</label><input type="text" name="user_school" class="form-control" id="school" value="{{ old('user_school') }}" required maxlength="180"></div>
                <div class="form-group"><label for="role">Role</label><select class="form-select" name="user_category" id="role" required><option value="" disabled {{ old('user_category') ? '' : 'selected' }}>Select role</option>@foreach($userRoles as $item)<option value="{{ $item->id }}" @selected(old('user_category') == $item->id)>{{ $item->title }}</option>@endforeach</select></div>
                <button type="submit" class="btn btn-outline-dark">Register</button>
            </form>
        </div></div>
    </div>
</div>
@include('frontend.include.footer')
