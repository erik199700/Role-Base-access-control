<div class="toast-container" id="toastContainer"></div>

<div id="toast-data"
    data-success="{{ session('success') }}"
    data-error="{{ session('error') }}"
    data-warning="{{ session('warning') }}">
</div>

<div id="validation-toast-data" hidden>
    @foreach ($errors->all() as $validationError)
        <span data-validation-error>{{ $validationError }}</span>
    @endforeach
</div>
