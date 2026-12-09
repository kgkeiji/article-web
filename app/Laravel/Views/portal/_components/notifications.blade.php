@if (session()->has('notification-status'))
    <div class="mx-3 mt-3 mb-0 alert alert-{{ in_array(session()->get('notification-status'), ['failed', 'error', 'danger']) ? 'danger' : session()->get('notification-status') }}"
        role="alert">
        {{ session()->get('notification-msg') }}
    </div>
@endif
