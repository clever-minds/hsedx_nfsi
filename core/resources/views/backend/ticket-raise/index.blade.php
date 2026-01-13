@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Ticket Management') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Tickets') }}</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">

        <div class="card-header">
          <div class="card-title d-inline-block">{{ __('All Tickets') }}</div>
        </div>

        <div class="card-body">
          @if ($tickets->count() == 0)
            <h4 class="text-center">{{ __('NO TICKETS FOUND!') }}</h4>
          @else
            <div class="table-responsive">
              <table class="table table-striped mt-3" id="basic-datatables">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Ticket No') }}</th>
                    <th>{{ __('User') }}</th>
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
                      <td>{{ $loop->iteration }}</td>
                      <td><strong>#{{ $ticket->ticket_number ?? $ticket->id }}</strong></td>
                      <td>{{ $ticket->user->first_name ?? '' }} {{ $ticket->user->last_name ?? '' }}</td>
                      <td>{{ Str::limit($ticket->subject, 30) }}</td>
                      <td>
                        <span class="badge badge-{{ $ticket->priority == 'high' ? 'danger' : ($ticket->priority == 'medium' ? 'warning' : 'info') }}">
                          {{ ucfirst($ticket->priority) }}
                        </span>
                      </td>
                      <td>
                        <span class="badge badge-{{ in_array($ticket->status,['open','in_progress']) ? 'success' : 'secondary' }}">
                          {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
                        </span>
                      </td>
                      <td>{{ $ticket->created_at->format('d M Y') }}</td>
                      <td>
                        <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> {{ __('View') }}
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>

      </div>
    </div>
  </div>
@endsection
