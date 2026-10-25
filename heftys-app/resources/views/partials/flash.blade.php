@if (session('success'))
    <div class="flash" role="status" data-flash>
        <p>{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="flash flash--error" role="alert" data-flash>
        <p>{{ session('error') }}</p>
    </div>
@endif
