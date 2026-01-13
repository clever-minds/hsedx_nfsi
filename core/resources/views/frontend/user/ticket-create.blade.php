@extends('frontend.layout')

@section('pageHeading')
  {{ __('Raise Ticket') }}
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $bgImg->breadcrumb, 'title' => __('Raise Ticket')])

  <!-- Start User Ticket Section -->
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
                    <h4>{{ __('Raise a Support Ticket') }}</h4>
                  </div>

                  <div class="edit-info-area">
                    <form action="{{ route('user.tickets.store') }}" method="POST">
                      @csrf

                      <div class="row g-3">

                        <!-- Subject -->
                        <div class="col-lg-12">
                          <input type="text" class="form_control"
                                 name="subject"
                                 placeholder="{{ __('Ticket Subject') }}"
                                 value="{{ old('subject') }}">
                          @error('subject')
                            <p class="mb-3 text-danger">{{ $message }}</p>
                          @enderror
                        </div>

                        <!-- Priority -->
                        <div class="col-lg-12">
                          <select class="form_control" name="priority">
                            <option value="">{{ __('Select Priority') }}</option>
                            <option value="low" {{ old('priority')=='low'?'selected':'' }}>Low</option>
                            <option value="medium" {{ old('priority')=='medium'?'selected':'' }}>Medium</option>
                            <option value="high" {{ old('priority')=='high'?'selected':'' }}>High</option>
                          </select>
                          @error('priority')
                            <p class="mb-3 text-danger">{{ $message }}</p>
                          @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-lg-12">
                          <textarea class="form_control"
                                    name="description"
                                    rows="6"
                                    placeholder="{{ __('Describe your issue') }}">{{ old('description') }}</textarea>
                          @error('description')
                            <p class="mb-3 text-danger">{{ $message }}</p>
                          @enderror
                        </div>

                        <!-- Submit -->
                        <div class="col-lg-12 text-center mt-4">
                          <button class="btn form-btn">
                            {{ __('Submit Ticket') }}
                          </button>
                        </div>

                      </div>
                    </form>
                  </div> <!-- edit-info-area -->
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- End User Ticket Section -->
@endsection
