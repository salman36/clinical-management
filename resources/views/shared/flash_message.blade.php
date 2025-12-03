@if(session()->has("flash_message"))
    <div class="alert alert-{{ session()->get("flash_message_level") }} flash-message alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true"><i class="fa fa-close"></i> </span></button>
        <h4>
            @if(session()->get("flash_message_type") == 'error')
                <i class="fa fa-warning faa-flash animated fa-fw"></i>
                Alert!
            @elseif(session()->get("flash_message_type") == 'success')
                <i class="fa fa-check faa-flash animated fa-fw"></i>
                Success!
            @endif
        </h4>
        {!! session()->get("flash_message") !!}
    </div>
@endif