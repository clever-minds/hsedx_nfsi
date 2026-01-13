@extends('frontend.layout')

@section('pageHeading')
  @if (!empty($pageHeading))
    {{ $pageHeading->signup_page_title ?? 'Sign Up' }}
  @endif
@endsection

@section('metaKeywords')
  @if (!empty($seoInfo))
    {{ $seoInfo->meta_keyword_signup }}
  @endif
@endsection

@section('metaDescription')
  @if (!empty($seoInfo))
    {{ $seoInfo->meta_description_signup }}
  @endif
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $bgImg->breadcrumb, 'title' => $pageHeading->signup_page_title ?? 'Sign Up'])

  <!--====== User Signup Part Start ======-->
<div class="user-area-section pt-120 pb-120">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="user-form">

          <form action="{{ route('user.signup_submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Row 1 -->
            <div class="row">
              <div class="col-lg-6">
                <div class="form_group">
                  <label>Username *</label>
                  <input type="text" class="form_control" name="username" value="{{ old('username') }}">
                  @error('username') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <div class="col-lg-6">
                <div class="form_group">
                  <label>Email *</label>
                  <input type="email" class="form_control" name="email" value="{{ old('email') }}">
                  @error('email') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>
            </div>

            <!-- Row 2 -->
            <div class="row">
              <div class="col-lg-6">
                <div class="form_group">
                  <label>Password *</label>
                  <input type="password" class="form_control" name="password">
                  @error('password') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <div class="col-lg-6">
                <div class="form_group">
                  <label>Confirm Password *</label>
                  <input type="password" class="form_control" name="password_confirmation">
                </div>
              </div>
            </div>

            <!-- Row 3 -->
            <div class="row">
              <div class="col-lg-6">
                <div class="form_group">
                  <label>ID Proof Details *</label>
                  <input type="file" class="form_control" name="id_proof" value="{{ old('id_proof') }}">
                  @error('id_proof') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <div class="col-lg-6">
                <div class="form_group">
                  <label>Education *</label>
                  <select class="form_control" name="education">
                    <option value="">Select</option>
                    <option>SSC</option>
                    <option>HSC</option>
                    <option>Diploma</option>
                    <option>Degree</option>
                    <option>Master</option>
                    <option>Phd</option>
                  </select>
                  @error('education') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>
            </div>

            <!-- Row 4 -->
            <div class="row">
              <div class="col-lg-6">
                <div class="form_group">
                  <label>Date of Birth *</label>
                  <input type="text" class="form_control flatpicker" name="dob" value="{{ old('dob') }}">
                  @error('dob') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <div class="col-lg-6">
                <div class="form_group">
                  <label>Pincode *</label>
                  <input type="number" class="form_control" name="pincode" value="{{ old('pincode') }}">
                  @error('pincode') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>
            </div>

            <!-- Working -->
            <div class="form_group">
              <label>Are you working? *</label><br>
              <input type="radio" name="working_status" value="Yes" onclick="toggleWork(true)"> Yes
              <input type="radio" name="working_status" value="NA" onclick="toggleWork(false)"> NA
              @error('working_status') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <!-- Company Details (2x2) -->
            <div id="workFields" style="display:none;">
              <div class="row">
                <div class="col-lg-6">
                  <div class="form_group">
                    <label>Company Name</label>
                    <input type="text" class="form_control" name="company_name">
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form_group">
                    <label>Position / Designation</label>
                    <input type="text" class="form_control" name="position">
                  </div>
                </div>
              </div>
            </div>

            <button type="submit" class="main-btn mt-4">Signup</button>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
function toggleWork(show){
  document.getElementById('workFields').style.display = show ? 'block' : 'none';
}
</script>

  <!--====== User Signup Part End ======-->
@endsection
