@extends('frontend.layout')

@section('pageHeading')
  {{ __('Dashboard') }}
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $bgImg->breadcrumb, 'title' => __('Dashboard')])

  <!-- Start User Dashboard Section -->
  <section class="user-dashboard">
    <div class="container">
      <div class="row">
        @includeIf('frontend.user.side-navbar')

        <div class="col-lg-9">
          <div class="row mb-5">
            <div class="col-lg-12">
              <div class="user-profile-details">
                <div class="account-info">
                  <div class="title">
                    <h4>{{ __('Account Information') }}</h4>
                  </div>

              <div class="main-info">
                <div class="row">
                  @php
                    $profileFields = [
                      'Name' => $authUser->first_name && $authUser->last_name ? $authUser->first_name . ' ' . $authUser->last_name : null,
                      'Username' => $authUser->username,
                      'Email' => $authUser->email,
                      'Phone' => $authUser->contact_number,
                      'Address' => $authUser->address,
                      'City' => $authUser->city,
                      'State' => $authUser->state,
                      'Country' => $authUser->country,
                      'Education' => $authUser->education,
                      'Date of Birth' => $authUser->dob,
                      'Pincode' => $authUser->pincode,
                      'Working Status' => $authUser->working_status,
                      'Company Name' => $authUser->company_name,
                      'Position' => $authUser->position,
                    ];
                  @endphp

                  @foreach($profileFields as $label => $value)
                    @if($value)
                      <div class="col-md-6 mb-3">
                        <strong>{{ __($label) }}:</strong>
                        @if($label === 'ID Proof')
                          <a href="{{ $value }}" target="_blank">{{ $authUser->id_proof }}</a>
                        @else
                          {{ $value }}
                        @endif
                      </div>
                    @endif
                  @endforeach
                </div>
              </div>


                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End User Dashboard Section -->
@endsection
