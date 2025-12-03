@extends('layouts.simple')

@section('content')

<div class="modal fade" tabindex="-1" role="dialog" id='play_recording_dialog'>
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background:transparent; text-align: center">

            <div class="modal-body">
                <button type="button" class="btn btn-primary glyphicon glyphicon-play" onclick="getNPlayRec()" id="btn_intial_play"></button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="audio_rec_dv">

</div>
@endsection

@section('footer_scripts')
<script src="{{url('/')}}/js/shaka-player.compiled.js"></script>
<script>
                    //manual_id: "{{$manual_id}}",

                    var inAProgress = false;
                    
                    function getNPlayRec()
                    {
                        if(!inAProgress)
                        {
                            inAProgress = true;
                        }
                        else 
                        {
                            return;
                        }
                        $("#btn_intial_play").attr("disable", true);
                        $.post("{{url('/')}}/case_recroding/get_play_src",
                                {
                                    _token: "{{csrf_token()}}",
                                    skill: "{{$skill}}",
                                    type: "{{$type}}",
                                    agent: "{{$agent}}",
                                    caller_id: "{{$caller_id}}",
                                    call_id: "{{$call_id}}",

                                },
                                function (data)
                                {
                                    shaka.polyfill.installAll();
                                    var audio = document.createElement('AUDIO');
                                    audio.setAttribute('controls', true);
                                    audio.setAttribute('style', "width: 100%");
                                    audio.setAttribute('controlsList', "nodownload");

                                    $("#audio_rec_dv").append(audio);

                                    var player = new shaka.Player(audio);

                                    // Configue
                                    player.configure({
                                        drm: {
                                            servers: {
                                                'org.w3.clearkey': "{{url('/')}}/case_recroding/laurl_ck?id=" + data.id
                                            },
                                            clearKeys: {

                                            }
                                        }
                                    });

                                    player.addEventListener('error', onErrorEvent);

                                    player.load(data.manifest_url).then(
                                            function ()
                                            {
                                                console.log('The video has now been loaded!');
                                            }).catch(onError);  // onError is executed if the asynchronous load fails.
                                    $("#play_recording_dialog").modal('hide');

                                    /*
                                     //console.log(data);
                                     $("#play_recording_dialog").modal('hide');
                                     var audio= document.createElement('AUDIO');
                                     audio.setAttribute('controls', true);
                                     audio.setAttribute('style', "width: 100%");
                                     audio.setAttribute('controlsList', "nodownload");
                                     var source = document.createElement('source');
                                     source.src = data;
                                     
                                     audio.appendChild(source)         
                                     $("#audio_rec_dv").append(audio)
                                     
                                     audio.play();
                                     */
                                }

                        );
                    }

                    function onErrorEvent(event)
                    {
                        // Extract the shaka.util.Error object from the event.
                        onError(event.detail);
                    }

                    function onError(error)
                    {
                        console.error('Error code', error.code, 'object', error);
                    }

                    $(document).ready(
                            function ()
                            {
                                $("#play_recording_dialog").modal({
                                    keyboard: false
                                });
                            }
                    );
</script>
@endsection
