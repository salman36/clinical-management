<script nonce="2726c7f26c">
    var CHAT_MOMENT_DATE_FORMAT = '{{config("custom.chat_moment_date_format")}}';
    var CHAT_WS_URL = '{{config("custom.chat_ws_url")}}';
    var CAHT_NEW_MSG_SOUND = "{{url('/')}}/sounds/chat_new_msg.wav";
</script>
<script src="{{url('/')}}/js/howler.core.min.js"></script>

<div class="modal fade none" id="chat_create_group">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Group</h4>
            </div>

            <div class="modal-body">
                <input type="hidden" name="chat_group_id" id="chat_group_id" value="0" />
                <input type="text" name="chat_group_name" id="chat_group_name" value="" placeholder="Group Name" class="form-control " />

                <div class="createg">

                    <div data-simplebar class="useraddlist newscroll newscroll-height">
                        <ul class="ccms_listview" id="chat_users_group_lists">

                        </ul>
                    </div>
                    <input type="text" placeholder="Search" class="form-control " id="chat_search_group_users" />
                </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="createChatGroup()">Save Group</button>
            </div>
        </div>
    </div>
</div>

<div class="chatholder none" id="chat_all_closed" >
    <div class="chatinner">
        <p class="chattext none" id="chat_new_msg_count"></p>
        <div class="c_imgholder" onclick="showMainChat()">
            <img src="{{url('/')}}/images/chat.svg" alt="">
        </div>

    </div>
</div>

<div class="chat_mainholder none" id="chat_main_holder">
    <div class="ccms_chatlist" id="chat_main_listing">
        <div class="chatheader">
            User(s) / Group(s)
            <div class="toolbar">
                <span class="minus" onclick="toggleAllChatBox()">
                    <i class="fa fa-minus"></i> 
                </span>
                <span>
                    <div class="dropdown ">
                        <a id="dLabel" class="" data-target="#" href="http://example.com/" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <img src="{{url('/')}}/images/cog.svg" alt="">
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="dLabel">
                            <li> <a href="javascript:showChatGroupDialog()">Create Group</a> </li>
                        </ul>
                    </div>
                </span>
                <span>
                    <a href="#" class="closeicon" onclick="return closeAllChats();"> 
                        <img src="{{url('/')}}/images/close.svg" alt="">
                    </a>
                </span>
            </div>

        </div>
        <div class="ccms_c_inner">
            <div class="chatnamehead">
                <div class="imgletter">
                    <span>{{substr(auth::user()->first_name, 0, 1 )}}</span>
                </div>
                <p class="uname">{{auth::user()->first_name}}</p>

            </div>


            <div  data-simplebar class="newscroll mCustomScrollbar _mCS_1" data-mcs-theme="light">
                <div id="mCSB_1" class="mCustomScrollBox mCS-light mCSB_vertical mCSB_inside max-none" tabindex="0">
                    <div id="mCSB_1_container" class="mCSB_container mCSB_container-position" dir="ltr">
                        <h4 class="subheader">Online Users</h4>

                        <ul class="ccms_listview" id="chat_online_users">

                        </ul>

                        <h4 class="subheader">Groups</h4>
                        <ul class="ccms_listview"  id="chat_groups">


                        </ul>

                    </div>
                    <div id="mCSB_1_scrollbar_vertical" class="mCSB_scrollTools mCSB_1_scrollbar mCS-light mCSB_scrollTools_vertical block-d">
                        <div class="mCSB_draggerContainer">
                            <div id="mCSB_1_dragger_vertical" class="mCSB_dragger mCSB_dragger-position">
                                <div class="mCSB_dragger_bar mCSB_dragger_bar-height"></div>

                            </div>
                            <div class="mCSB_draggerRail"></div>

                        </div>

                    </div>

                </div>

            </div>
            <div class="chatfooter">
                <div class="iconholder">
                    <input type="text" placeholder="Search" class="form-control" id="chat_search_users_groups"  />
                    <img src="{{url('/')}}/images/search.svg" alt="">
                </div>
            </div>
        </div>

    </div>
    <div class="ccms_chatlist chatdialog" id="chat_template none">
        <div class="chatheader">
            <span class="chatstatus online"></span> <span class="chat_header_name"></span>
            <div class="toolbar">
                <span class="minus" type="button">
                    <i class="fa fa-minus"></i> 
                </span>
                <span class="chatclose">
                    <a href="#" class="chat_close_link"> 
                        <img src="{{url('/')}}/images/close.svg" alt="" />
                    </a>
                </span>
            </div>
        </div>
        <div class="ccms_c_inner chatboxin ">
            <div data-simplebar class=" newscroll mCustomScrollbar _mCS_2" data-mcs-theme="light">
                <div id="mCSB_2" class="mCustomScrollBox mCS-light mCSB_vertical mCSB_inside max-none" tabindex="0">
                    <div id="mCSB_2_container" class="mCSB_container mCSB_container-position" dir="ltr">
                        <div class="chatsection">
                           
                        </div>
                    </div>
                    <div id="mCSB_2_scrollbar_vertical" class="mCSB_scrollTools mCSB_2_scrollbar mCS-light mCSB_scrollTools_vertical block-d">
                        <div class="mCSB_draggerContainer">
                            <div id="mCSB_2_dragger_vertical" class="mCSB_dragger mCSB_dragger2-position">
                                <div class="mCSB_dragger_bar mCSB_dragger_bar-height"></div>
                            </div>
                            <div class="mCSB_draggerRail"></div>    
                        </div>
                    </div>
                </div>
            </div>
            <div class="chatfooter">
                <div class="iconholder">
                    <form action="" class="chat_text_form">
                        <input type="text" placeholder="Type a message" class="form-control chat_text_box" maxlength="1000" autocomplete="off" />
                        <img src="{{url('/')}}/images/send.svg" alt="" class="chat_send_icon" />
                    </form>
                </div>
            </div>
        </div>
    </div>



</div>