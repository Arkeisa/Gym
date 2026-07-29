{{-- Unified Toast Component --}}
{{-- Renders Laravel flash messages as data attributes for the SweetAlert2 notification system --}}
@if(session('success'))
    <div data-notify="success" data-notify-message="{{ session('success') }}" data-notify-timer="3000" style="display:none"></div>
@endif
@if(session('error'))
    <div data-notify="error" data-notify-message="{{ session('error') }}" data-notify-timer="false" style="display:none"></div>
@endif
@if(session('warning'))
    <div data-notify="warning" data-notify-message="{{ session('warning') }}" data-notify-timer="4000" style="display:none"></div>
@endif
@if(session('info'))
    <div data-notify="info" data-notify-message="{{ session('info') }}" data-notify-timer="3500" style="display:none"></div>
@endif
@if(session('status'))
    <div data-notify="info" data-notify-message="{{ session('status') }}" data-notify-timer="3500" style="display:none"></div>
@endif
@if(isset($errors) && $errors->any() && !session('error'))
    <div data-notify="error" data-notify-message="{{ $errors->first() }}" data-notify-timer="false" style="display:none"></div>
@endif
