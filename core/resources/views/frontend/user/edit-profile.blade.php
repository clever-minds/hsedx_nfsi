@extends('frontend.layout')

@section('pageHeading')
  {{ __('Edit Profile') }}
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $bgImg->breadcrumb, 'title' => __('Edit Profile')])

  <!-- Start User Edit-Profile Section -->
  <section class="user-dashboard">
    <div class="container">
      <div class="row">
        @includeIf('frontend.user.side-navbar')
<div class="col-lg-9">
  <div class="row">
    <div class="col-lg-12">
      <div class="user-profile-details">
        <div class="account-info">
          <div class="title">
            <h4>{{ __('Edit Your Profile') }}</h4>
          </div>

          <div class="edit-info-area">
            <form action="{{ route('user.update_profile') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <!-- Profile Image -->
              <div class="upload-img mb-4 text-center">
                <div class="img-box mb-2">
                  <img data-src="{{ is_null($authUser->image) ? asset('assets/img/profile.jpg') : asset('assets/img/users/' . $authUser->image) }}" 
                       alt="user image" class="user-photo lazy" style="width:150px; height:150px; object-fit:cover; border-radius:50%;">
                </div>
                <div class="file-upload-area">
                  <div class="upload-file">
                    <input type="file" accept=".jpg,.jpeg,.png" name="image" class="upload">
                    <span>{{ __('Upload Profile Image') }}</span>
                  </div>
                </div>
                @error('image')
                  <p class="mb-3 text-danger">{{ $message }}</p>
                @enderror
              </div>

              <div class="row g-3">

                <!-- First Name -->
                <div class="col-lg-6">
                  <input type="text" class="form_control" placeholder="{{ __('First Name') }}" name="first_name" value="{{ $authUser->first_name }}">
                  @error('first_name') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- Last Name -->
                <div class="col-lg-6">
                  <input type="text" class="form_control" placeholder="{{ __('Last Name') }}" name="last_name" value="{{ $authUser->last_name }}">
                  @error('last_name') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="col-lg-6">
                  <input type="email" class="form_control" placeholder="{{ __('Email') }}" value="{{ $authUser->email }}" readonly>
                </div>

                <!-- Contact Number -->
                <div class="col-lg-6">
                  <input type="text" class="form_control" placeholder="{{ __('Contact Number') }}" name="contact_number" value="{{ $authUser->contact_number }}">
                  @error('contact_number') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- Address -->
                <div class="col-lg-6">
                  <textarea class="form_control" placeholder="{{ __('Address') }}" name="address">{{ $authUser->address }}</textarea>
                  @error('address') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- City -->
                <div class="col-lg-6">
                  <input type="text" class="form_control" placeholder="{{ __('City') }}" name="city" value="{{ $authUser->city }}">
                  @error('city') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- State -->
                <div class="col-lg-4">
                  <input type="text" class="form_control" placeholder="{{ __('State') }}" name="state" value="{{ $authUser->state }}">
                </div>

                <!-- Country -->
                <div class="col-lg-4">
                  <input type="text" class="form_control" placeholder="{{ __('Country') }}" name="country" value="{{ $authUser->country }}">
                  @error('country') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>
                  <div class="col-lg-4">
                  <input type="text" class="form_control" placeholder="{{ __('Pincode') }}" name="pincode" value="{{ $authUser->pincode }}">
                  @error('pincode') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>
               
                <!-- Education -->
                <div class="col-lg-12">
                  <select class="form_control" name="education">
                    <option value="">Select Education</option>
                    <option {{ $authUser->education=='SSC'?'selected':'' }}>SSC</option>
                    <option {{ $authUser->education=='HSC'?'selected':'' }}>HSC</option>
                    <option {{ $authUser->education=='Diploma'?'selected':'' }}>Diploma</option>
                    <option {{ $authUser->education=='Degree'?'selected':'' }}>Degree</option>
                    <option {{ $authUser->education=='Master'?'selected':'' }}>Master</option>
                    <option {{ $authUser->education=='Phd'?'selected':'' }}>Phd</option>
                  </select>
                  @error('education') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- DOB -->
                <div class="col-lg-6">
                  <input type="text" class="form_control flatpicker" placeholder="YYYY-MM-DD" name="dob" value="{{ $authUser->dob }}">
                  @error('dob') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>               

                <!-- Working Status -->
                <div class="col-lg-6">
                  <label>{{ __('Are you working?') }}</label><br>
                  <input type="radio" name="working_status" value="Yes" onclick="toggleWork(true)" {{ $authUser->working_status=='Yes'?'checked':'' }}> Yes
                  <input type="radio" name="working_status" value="NA" onclick="toggleWork(false)" {{ $authUser->working_status=='NA'?'checked':'' }}> NA
                  @error('working_status') <p class="mb-3 text-danger">{{ $message }}</p> @enderror
                </div>

                <!-- Company Details -->
                <div class="col-lg-12" id="workFields" style="display:{{ $authUser->working_status=='Yes'?'block':'none' }};">
                  <div class="row g-3">
                    <div class="col-lg-6">
                      <input type="text" class="form_control" name="company_name" placeholder="Company Name" value="{{ $authUser->company_name }}">
                    </div>
                    <div class="col-lg-6">
                      <input type="text" class="form_control" name="position" placeholder="Position / Designation" value="{{ $authUser->position }}">
                    </div>
                  </div>
                </div>

                <!-- Submit -->
                <div class="col-lg-12 text-center mt-4">
                  <button class="btn form-btn">{{ __('Submit') }}</button>
                </div>

              </div> <!-- row -->
            </form>
          </div> <!-- edit-info-area -->
        </div> <!-- account-info -->
      </div> <!-- user-profile-details -->
    </div>
  </div>
</div>

<script>
function toggleWork(show){
  document.getElementById('workFields').style.display = show ? 'block' : 'none';
}
</script>

      </div>
    </div>
  </section>
  <!-- End User Edit-Profile Section -->
@endsection
