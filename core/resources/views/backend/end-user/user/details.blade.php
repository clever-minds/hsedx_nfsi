@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('User Details') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{route('admin.dashboard')}}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('User Management') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Registered Users') }}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('User Details') }}</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="row">
        <div class="col-md-3">
          <div class="card">
            <div class="card-header">
              <div class="h4 card-title">{{ __('Profile Picture') }}</div>
            </div>

            <div class="card-body text-center py-4">
              <img src="{{ empty($userInfo->image) ? asset('assets/img/profile.jpg') : asset('assets/img/users/' . $userInfo->image) }}" alt="user image" width="150">
            </div>
          </div>
        </div>

      <div class="col-md-9">
            <div class="card">
              <div class="card-header">
                <div class="h4 card-title">{{ __('User Information') }}</div>
              </div>

              <div class="card-body">
                @php
                  $profileFields = [
                    'Name' => $userInfo->first_name && $userInfo->last_name ? $userInfo->first_name . ' ' . $userInfo->last_name : null,
                    'Username' => $userInfo->username,
                    'Email' => $userInfo->email,
                    'Phone' => $userInfo->contact_number,
                    'Address' => $userInfo->address,
                    'City' => $userInfo->city,
                    'State' => $userInfo->state,
                    'Country' => $userInfo->country,
                    'Education' => $userInfo->education,
                    'Date of Birth' => $userInfo->dob,
                    'Pincode' => $userInfo->pincode,
                    'Working Status' => $userInfo->working_status,
                    'Company Name' => $userInfo->company_name,
                    'Position' => $userInfo->position,
                    'ID Proof' => $userInfo->id_proof ? asset('uploads/id_proof/' . $userInfo->id_proof) : null,
                  ];
                @endphp

                <div class="row">
                  @foreach($profileFields as $label => $value)
                    @if($value)
                      <div class="col-md-4 mb-3">
                        <strong>{{ __($label) . ' :' }}</strong><br>
                        @if($label === 'ID Proof')
                          <img src="{{ $value }}" alt="ID Proof" style="max-width: 100%; height: auto; border: 1px solid #ddd; padding: 5px;">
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
@endsection
