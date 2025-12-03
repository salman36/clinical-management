@include('layouts.header')
@include('layouts.nav')

<div class="content">
    @include('shared.flash_message')
    @yield('content')
</div>
@include('layouts.footer')
