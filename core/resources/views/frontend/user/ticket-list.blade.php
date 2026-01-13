@extends('frontend.layout')

@section('pageHeading')
  {{ __('My Tickets') }}
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', [
    'breadcrumb' => $bgImg->breadcrumb,
    'title' => __('My Tickets')
  ])

  <!-- Start User Ticket Section -->
  <section class="user-dashboard">
    <div class="container">
      <div class="row">

        @includeIf('frontend.user.side-navbar')

        <div class="col-lg-9">
          <div class="row">
            <div class="col-lg-12">
              <div class="account-info">

                <div class="title d-flex justify-content-between align-items-center">
                  <h4>{{ __('Support Tickets') }}</h4>

                  <a href="{{ route('user.tickets.create') }}" class="btn btn-primary btn-sm">
                    {{ __('Raise Ticket') }}
                  </a>
                </div>

                <div class="main-info">
                  <div class="main-table">

                    @if ($tickets->count() == 0)
                      <h5 class="text-center mt-3">{{ __('No Ticket Found') }}!</h5>
                    @else
                      <div class="table-responsive">
                        <table id="user-dataTable" class="dataTables_wrapper dt-responsive table-striped dt-bootstrap4">
                          <thead>
                            <tr>
                              <th>{{ __('Ticket #') }}</th>
                              <th>{{ __('Subject') }}</th>
                              <th>{{ __('Priority') }}</th>
                              <th>{{ __('Status') }}</th>
                              <th>{{ __('Created At') }}</th>
                              <th>{{ __('Action') }}</th>
                            </tr>
                          </thead>

                          <tbody>
                            @foreach ($tickets as $ticket)
                              <tr>
                                <td>#{{ $ticket->ticket_number }}</td>

                                <td>{{ $ticket->subject }}</td>

                                <td>
                                  <span class="badge
                                    @if($ticket->priority == 'high') badge-danger
                                    @elseif($ticket->priority == 'medium') badge-warning
                                    @else badge-success @endif">
                                    {{ ucfirst($ticket->priority) }}
                                  </span>
                                </td>

                                <td>
                                  <span class="badge
                                    @if($ticket->status == 'open') badge-primary
                                    @elseif($ticket->status == 'in_progress') badge-info
                                    @elseif($ticket->status == 'resolved') badge-success
                                    @else badge-secondary @endif">
                                    {{ ucfirst(str_replace('_',' ', $ticket->status)) }}
                                  </span>
                                </td>

                                <td>{{ $ticket->created_at->format('d M Y') }}</td>

                                <td>
                                  <a href="{{ route('user.tickets.show', $ticket->id) }}"
                                     class="btn btn-sm btn-outline-primary">
                                    {{ __('View') }}
                                  </a>
                                </td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>

                        {{ $tickets->links() }}
                      </div>
                    @endif

                  </div>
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
