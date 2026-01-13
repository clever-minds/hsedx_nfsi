@extends('frontend.layout')

@section('pageHeading')
  {{ __('Ticket Details') }}
@endsection

@section('content')

@includeIf('frontend.partials.breadcrumb', [
  'breadcrumb' => $bgImg->breadcrumb,
  'title' => __('Ticket Details')
])

<style>
.chat-wrapper {
  background: #f4f7fb;
  padding: 15px;
  border-radius: 10px;
  max-height: 450px;
  overflow-y: auto;
}

/* Common */
.chat-message {
  display: flex;
  margin-bottom: 14px;
}

.chat-bubble {
  max-width: 70%;
  padding: 10px 14px;
  border-radius: 16px;
  font-size: 14px;
  line-height: 1.5;
}

/* ADMIN → LEFT */
.chat-message.admin {
  justify-content: flex-start;
}
.chat-message.admin .chat-bubble {
  background: #ffffff;
  border: 1px solid #e0e0e0;
  border-bottom-left-radius: 0;
}

/* STUDENT → RIGHT */
.chat-message.student {
  justify-content: flex-end;
}
.chat-message.student .chat-bubble {
  background: #4a6cf7;
  color: #fff;
  border-bottom-right-radius: 0;
}

/* Meta */
.chat-meta {
  font-size: 11px;
  opacity: 0.7;
  margin-top: 5px;
}

.chat-message.student .chat-meta {
  text-align: right;
}

.reply-box {
  margin-top: 15px;
  border-top: 1px solid #ddd;
  padding-top: 15px;
}
</style>

<section class="user-dashboard">
  <div class="container">
    <div class="row">

      @includeIf('frontend.user.side-navbar')

      <div class="col-lg-9">
        <div class="account-info">

          <div class="title mb-3">
            <h4>{{ __('Ticket') }} #{{ $ticket->id }}</h4>
          </div>

          {{-- Ticket Info --}}
          <div class="mb-4 p-3 border rounded bg-white">
            <p><strong>{{ __('Subject') }}:</strong> {{ $ticket->subject }}</p>
            <p>
              <strong>{{ __('Priority') }}:</strong>
              <span class="badge badge-info text-capitalize">
                {{ $ticket->priority }}
              </span>
            </p>
            <p>
              <strong>{{ __('Status') }}:</strong>
              <span class="badge
                {{ $ticket->status == 'open' ? 'badge-success' :
                   ($ticket->status == 'in_progress' ? 'badge-warning' : 'badge-secondary') }}">
                {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
              </span>
            </p>
            <p class="mb-0">
              <strong>{{ __('Created At') }}:</strong>
              {{ $ticket->created_at->format('d M Y, h:i A') }}
            </p>
          </div>

          {{-- Description --}}
          <div class="mb-4 p-3 border rounded bg-white">
            <h6>{{ __('Description') }}</h6>
            <p class="mb-0">{{ $ticket->description }}</p>
          </div>

          {{-- Conversation --}}
          <h5 class="mb-3">{{ __('Conversation') }}</h5>

          <div class="chat-wrapper" id="chatBox">
            @forelse ($ticket->replies as $reply)
              <div class="chat-message {{ $reply->sender_type === 'admin' ? 'admin' : 'student' }}">
                <div class="chat-bubble">

                  {{ $reply->message }}

                  <div class="chat-meta">
                    {{ $reply->sender_type === 'admin' ? __('Admin') : __('Student') }}
                    · {{ $reply->created_at->format('d M Y, h:i A') }}
                  </div>

                </div>
              </div>
            @empty
              <p class="text-muted text-center">{{ __('No replies yet.') }}</p>
            @endforelse
          </div>

          {{-- Reply Box --}}
          @if (!in_array($ticket->status, ['closed', 'resolved']))
            <div class="reply-box">
              <form action="{{ route('user.tickets.reply', $ticket->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                  <textarea class="form_control"
                            name="message"
                            rows="3"
                            placeholder="{{ __('Type your message...') }}"
                            required></textarea>
                  @error('message')
                    <p class="text-danger mt-1">{{ $message }}</p>
                  @enderror
                </div>

                <div class="text-right">
                  <button class="btn form-btn">
                    <i class="fas fa-paper-plane"></i> {{ __('Send') }}
                  </button>
                </div>
              </form>
            </div>
          @else
            <p class="text-danger mt-3">
              {{ __('This ticket is closed. You cannot reply.') }}
            </p>
          @endif

        </div>
      </div>

    </div>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const chatBox = document.getElementById("chatBox");
  if (chatBox) {
    chatBox.scrollTop = chatBox.scrollHeight;
  }
});
</script>

@endsection
