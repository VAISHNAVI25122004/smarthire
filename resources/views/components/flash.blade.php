@if (session('success'))
    <div class="flash-success" role="status">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="flash-error" role="alert">{{ session('error') }}</div>
@endif