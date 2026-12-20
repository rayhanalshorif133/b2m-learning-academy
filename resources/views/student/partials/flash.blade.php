@if (session('status'))
  <div class="flash {{ session('status_type') === 'info' ? 'flash-info' : '' }}" role="status">{{ session('status') }}</div>
@endif
