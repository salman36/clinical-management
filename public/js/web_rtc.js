
var localPh;
var sessionDescriptionHandlerFactoryOptions = {};
var isSafari = false;
var remoteAudioElem = null;
var callSession = null;

function sipHangUp()
{
	try{
		if (callSession != null){
			if (callSession.startTime == null)
			{
				callSession.cancel();
			}
			else
			{
				callSession.bye();
			}
		}
	}
	catch(err){
		console.log(err.message);
	}
	finally{
		$("#popPhone1").hide();
		$('#myModal').modal('hide');
		callSession = null;
	}
    
}

function stopListening()
{
    $('#myModal').modal('hide');
}

function setupRemoteMedia(session)
{
    if (!session.sessionDescriptionHandler)
    {
        return;
    }

    // If there is a video track, it will attach the video and audio to the same element
    var pc = session.sessionDescriptionHandler.peerConnection;
    var remoteStream;

    //pc.ontrack = SIPPHONE.trackAdded;

    if (pc.getReceivers)
    {
        if (pc.getReceivers().length <= 0)
        {
            return;
        }

        remoteStream = new window.MediaStream();

        pc.getReceivers().forEach(
                function (receiver)
                {
                    var track = receiver.track;
                    if (track)
                    {
                        remoteStream.addTrack(track);
                    }
                });
    }
    else
    {
        remoteStream = pc.getRemoteStreams()[0];
    }

    remoteAudioElem.srcObject = remoteStream;
    remoteAudioElem.play();

}



function callTrying(response)
{
    setupRemoteMedia(this);
}

function inviteAnswered(data)
{
    var session = this;
    setupRemoteMedia(session);
}


function inviteClosed(response, cause)
{

    remoteAudioElem.srcObject = null;
    remoteAudioElem.pause();
}

function dialNum(num, extraHeads)
{

    remoteAudioElem.autoplay = true;


    var options = {};

    if (extraHeads)
    {
        options = {extraHeaders: extraHeads};
    }

    options.sessionDescriptionHandlerOptions = {constraints: {
            audio: true,
            video: false
        }};

    callSession = localPh.invite(num, options);

    callSession.on('progress', callTrying);
    callSession.on('accepted', inviteAnswered);
    callSession.on('terminated', inviteClosed);
}


function listenCall(agentExt, serverIp, isWhisper)
{
    
    if(typeof(callSession) != 'undefined' && callSession != null)
    {
        sipHangUp();
    }
    
    remoteAudioElem = document.getElementById('audio_remote');
    var browserUa = navigator.userAgent.toLowerCase();

    if (browserUa.indexOf('safari') > -1 && browserUa.indexOf('chrome') < 0)
    {
        isSafari = true;
    }

    if (isSafari)
    {
        sessionDescriptionHandlerFactoryOptions.modifiers = [SIP.WebRTC.Modifiers.stripG722];
    }


    sessionDescriptionHandlerFactoryOptions.peerConnectionOptions = {rtcConfiguration: {
            iceServers: []
        }
    };

    localPh = new SIP.UA(
            {
                authorizationUser: "99300",
                //wsServers: ["wss://10.114.5.113:8089/ws"],
               // uri: 'sip:99300@' + spyServer,
uri: 'sip:99300@'+serverIp,                
password: '1234',
                displayName: '99300',
                //traceSip: true,
                register: true,
                registerExpires: 32400,
                hackWssInTransport: true,
                log: {
                    level: 3,
                },
                transportOptions: {
                    traceSip: true,
                    //wsServers: ["wss://" + spyServer + ":8089/ws"]
                    wsServers: ["wss://"+serverIp+":8089/ws"]
                },
                stunServers: [],
                allowEarlyMedia: true,
                sessionDescriptionHandlerFactoryOptions: sessionDescriptionHandlerFactoryOptions
            });



    localPh.on('registered',
            function ()
            {
                if(isWhisper)
                {
                    dialNum("*1234_" + agentExt, ['X-SERVERIP: ' + serverIp]);
                }
                else
                {
                    dialNum("*1222_" + agentExt, ['X-SERVERIP: ' + serverIp]);
                }
                
                //$("#popPhone1").show();
		$('#myModal').modal({
		    keyboard: false
	        });
		$('#myModal').on('hidden.bs.modal', function (e) {
		    if(typeof(callSession) != 'undefined' && callSession != null)
		    {
		        sipHangUp();
    		    }
		});
                //dialNum("*1122", ['X-SERVERIP: 10.114.5.116']);
            });




}



function wrtcMute()
{
    //unmuting
    if (document.getElementById("audio_remote").volume == 0)
    {
        document.getElementById("audio_remote").volume = 1;

        $("#wrtc_phone_mute").show();
        $("#wrtc_phone_unmute").hide();
    }
    else //muting
    {
        document.getElementById("audio_remote").volume = 0;
        $("#wrtc_phone_mute").hide();
        $("#wrtc_phone_unmute").show();
    }
}


$(document).ready(function ()
{
    $("#wrtc_vol_controll").slider({
        //range: "min",
        value: 1,
        min: 0,
        max: 1,
        step: 0.1,
        value: 1,
        range: "min",
        slide: function (event, ui)
        {
            document.getElementById("audio_remote").volume = ui.value;
        }
    });
});

















