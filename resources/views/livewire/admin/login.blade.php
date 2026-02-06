<div class="d-flex align-items-center justify-content-center vh-100 pb-5">
    <div>
        <div class="m-5 text-center">
            - {{ config('app.name') }} -
        </div>
        <a style="width: 200px;" class="btn btn-primary" href="{{ route('auth.google') }}" role="button">Sign in</a>
    </div>
    <style>
        .main-container {
            margin-top: 0px;
        }
    </style>
</div>
