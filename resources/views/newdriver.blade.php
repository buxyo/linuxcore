@extends('layouts.master')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 mb-3">
    <h4 class="page-title m-0">{{ __('messages.add_driver') }}</h4>
    <button type="button" class="btn btn-success ms-auto" onclick="window.location='{{ route('drivers') }}'">
        <i class="mdi mdi-arrow-left me-1"></i> <span>{{ __('messages.back_to_drivers') }}</span>
    </button>
</div>

<div class="mb-3">
    <input type="text" id="fullname" placeholder="{{ __('messages.full_name') }}" class="form-control" required>
    <input type="text" id="phone" placeholder="{{ __('messages.phone_number') }}" class="form-control mt-2" required>
    <input type="text" id="driverid" placeholder="{{ __('messages.driver_id') }}" class="form-control mt-2" required>
    <input type="text" id="license" placeholder="{{ __('messages.license_number') }}" class="form-control mt-2" required>
    <input type="text" id="ssn" placeholder="{{ __('messages.ssn') }}" class="form-control mt-2">
    <button type="button" class="btn btn-primary mt-3" onclick="addDriver()">
        <i class="mdi mdi-plus me-1"></i> <span>{{ __('messages.add_driver_btn') }}</span>
    </button>
</div>
@endsection
