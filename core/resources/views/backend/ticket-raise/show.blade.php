@extends('backend.layout')

@section('content')
<div class="page-header">
  <h4 class="page-title">{{ __('Ticket Details') }}</h4>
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
      <a href="{{ route('admin.tickets') }}">{{ __('Tickets') }}</a>
    </li>
  </ul>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">

      <div class="card-header">
        <div class="card-title">
          {{ __('Ticket') }} #{{ $ticket->ticket_number ?? $ticket->id }}
        </div>
      </div>

      <div class="card-body">

        {{-- ================= TICKET INFO ================= --}}
        <div class="mb-4">
          <p><strong>User:</strong> {{ $ticket->user->first_name }} {{ $ticket->user->last_name }}</p>
          <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
          <p><strong>Priority:</strong> {{ ucfirst($ticket->priority) }}</p>
          <p><strong>Status:</strong> {{ ucfirst(str_replace('_',' ',$ticket->status)) }}</p>
        </div>

        <hr>

        {{-- ================= CHAT STYLES ================= --}}
        <style>
          .chat-wrapper {
            max-height: 450px;
            overflow-y: auto;
            padding: 15px;
            background: #f4f6f9;
            border-radius: 8px;
          }

          .chat-message {
            display: flex;
            margin-bottom: 15px;
          }

          .chat-message.admin {
            justify-content: flex-end;
          }

          .chat-bubble {
            max-width: 70%;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 14px;
            position: relative;
            word-wrap: break-word;
          }

          .chat-message.user .chat-bubble {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 0;
          }

          .chat-message.admin .chat-bubble {
            background: #007bff;
            color: #fff;
            border-bottom-right-radius: 0;
          }

          .chat-meta {
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.7;
          }

          .chat-message.admin .chat-meta {
            text-align: right;
          }

          .reply-box {
            position: sticky;
            bottom: 0;
            background: #fff;
            border-top: 1px solid #ddd;
            padding: 15px;
            border-radius: 0 0 8px 8px;
          }
        </style>

        {{-- ================= CHAT CONVERSATION ================= --}}
        <h5 class="mb-3">{{ __('Conversation') }}</h5>

        <div class="chat-wrapper mb-3" id="chatBox">
          @foreach ($ticket->replies as $reply)
            <div class="chat-message {{ $reply->sender_type == 'admin' ? 'admin' : 'user' }}">
              <div class="chat-bubble">
                {{ $reply->message }}
                <div class="chat-meta">
                  {{ $reply->sender_type == 'admin' ? 'Admin' : 'User' }}
                  · {{ $reply->created_at->format('d M Y, h:i A') }}
                </div>
              </div>
            </div>
          @endforeach
        </div>

        {{-- ================= REPLY FORM ================= --}}
        @if (!in_array($ticket->status, ['closed','resolved']))
        <form action="{{ route('admin.tickets.reply', $ticket->id) }}" method="POST">
          @csrf

          <div class="reply-box">
            <div class="form-group mb-2">
              <textarea name="message"
                        class="form-control"
                        rows="3"
                        placeholder="Type your reply..."
                        required></textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <select name="status" class="form-control w-25">
                <option value="open">Open</option>
                <option value="in_progress">In Progress</option>
                <option value="resolved">Resolved</option>
                <option value="closed">Closed</option>
              </select>

              <button class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Send
              </button>
            </div>
          </div>
        </form>
        @else
          <p class="text-danger mt-3">{{ __('This ticket is closed.') }}</p>
        @endif

      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  $(document).ready(function () {
    $('#chatBox').scrollTop($('#chatBox')[0].scrollHeight);
    $('select[name="status"]').val('{{ $ticket->status }}');
  });
</script>
@endsection
