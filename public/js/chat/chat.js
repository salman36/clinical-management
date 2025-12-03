var chatSocket = null;

var chatNewMsgCount = 0;
var onlineChatUsers = [];
var chatGroups = [];

var newMsgNotification = null;
var activeSessions = {};


function chatDateUl(toId, msgTime, liHtml, inGroup, inMon)
{
    var dateParts = msgTime.split(" ");
    var chatBoxId = (inGroup) ? "chat_to_box_group_" + toId : "chat_to_box_" + toId;
    var chatUlId = "chat_to_box_" + toId + "_" + dateParts[0];

    if (inGroup)
    {
        chatUlId = "chat_to_box_group_" + toId + "_" + dateParts[0];

        if (inMon)
        {
            chatBoxId = "chat_to_box_group_mon_" + toId;
            chatUlId = "chat_to_box_group_mon_" + toId + "_" + dateParts[0];
            //chatBoxId = "chat_to_box_group_mon_grp_" + toId;
            //chatUlId = "chat_to_box_group_mon_grp_" + toId + "_" + dateParts[0];
        }
    }
    else if (inMon)
    {
        chatBoxId = "chat_to_box_mon_" + toId;
        chatUlId = "chat_to_box_mon_" + toId + "_" + dateParts[0];
    }

    //if date chat is not created yet
    if ($("#" + chatUlId).length === 0)
    {
        let todayDate = new Date().toISOString().replace(/T/, ' ').replace(/\..+/, '');
        let dateStr = dateParts[0];
        todayDate = todayDate.split(" ");

        if (todayDate[0] === dateParts[0])
        {
            dateStr = "Today";
        }
        else if (moment.unix(moment().unix() - 86400).format("YYYY-MM-DD") === dateParts[0])
        {
            dateStr = "Yesterday";
        }
        else
        {
            dateStr = moment(dateStr).format(CHAT_MOMENT_DATE_FORMAT);
        }

        let chatSection = "<h4 class=\"subheader\" style='text-align:center'>" + dateStr + "</h4>\
                            <ul class=\"chats \" id=\"" + chatUlId + "\">\
                            </ul>";
        $("#" + chatBoxId).find(".chatsection").append(chatSection);
    }

    $("#" + chatUlId).append(liHtml);
    chatScrollToBottom(chatBoxId + '_scroll');

}

/**
 * Show out message in chats list
 * @param {type} toId
 * @param {type} txtMsg
 * @param {type} inGroup
 * @returns {undefined}
 */
function showOutMessage(toId, txtMsg, msgTime, inGroup, inMon)
{
    var dateParts = msgTime.split(" ");
    var html = "<li class=\"chat-out\">\
                    <div class=\"imgletter\">\
                        <span class=\"chat_user_name\" title=\"" + loggedInUser.name + "\">" + loggedInUser.name.substr(0, 1).toUpperCase() + "</span>\
                    </div>\
                    <div class=\"bubble \">\
                        <p class=\"messagetext\">" + $('<div />').text(txtMsg).html() + "</p>\
                    </div>\
                    <small class=\"chattime\">" + dateParts[1] + "</small>\
                </li>";


    if (inGroup && inMon)
    {
        toId = "grp_" + toId;
    }
    else if (inMon)
    {
        toId = "sess_" + sessionId;
    }

    chatDateUl(toId, msgTime, html, inGroup, inMon);
}

/**
 * 
 * @param {type} toId
 * @param {type} toGroup
 * @returns {undefined}
 */
function sendTextChat(toId, toGroup)
{
    //if message is send to group
    if (toGroup)
    {
        var txtMsg = $("#to_group_" + toId).val();

        if (txtMsg != "")
        {
            chatSocket.emit('send_text',
                    {
                        to_group: true,
                        group_id: toId,
                        from: loggedInUser,
                        text: txtMsg
                    });

            showOutMessage(toId, txtMsg,
                    new Date().toISOString().replace(/T/, ' ').replace(/\..+/, ''),
                    true);
            $("#to_group_" + toId).val("");
        }
        return;
    }

    var txtMsg = $("#to_user_" + toId).val();
    var toUserInfo = onlineChatUsers[toId];

    //due to mutiple tab it is moved on onTextChatRec
    /*
     showOutMessage(toId, txtMsg,
     new Date().toISOString().replace(/T/, ' ').replace(/\..+/, ''));
     */
    if (txtMsg != "")
    {
        chatSocket.emit('send_text',
                {
                    to: toUserInfo,
                    from: onlineChatUsers[loggedInUser.id + "_" + loggedInUser.department_id + "_" + loggedInUser.level],
                    text: txtMsg,
                    session_id: $("#chat_to_box_" + toId).find(".chat_text_box").data('session_id')
                });
    }
    $("#to_user_" + toId).val("");
}

function chatScrollToBottom(scrollId)
{
    if (document.getElementById(scrollId))
    {
        var el = new SimpleBar(document.getElementById(scrollId));
        el.getScrollElement().scrollTo(0, $("#" + scrollId).find(".chatsection").height());
    }
}

function chatGetUserInfo(user, txtMsg, msgTime, inGroup, groupId, inMon, sessionId)
{
    $.get(baseURL + "/chat/get/user_info?user=" + user,
            function (data)
            {
                onlineChatUsers[data.id + "_" + data.department_id + "_" + data.level] = data;
                showInText(user, txtMsg, msgTime, inGroup, groupId, inMon, sessionId);
            }
    );
}


/**
 * Show incomming message in chat list
 * @param {type} fromId
 * @param {type} txtMsg
 * @param {type} inGroup
 * @param {type} groupId
 * @returns {undefined}
 */
function showInText(fromId, txtMsg, msgTime, inGroup, groupId, inMon, sessionId, userName)
{
    var toId = (inGroup) ? groupId : fromId;
    var userInfo = onlineChatUsers[fromId];

    /*
     if(!userInfo)
     {
     chatGetUserInfo(fromId, txtMsg, msgTime, inGroup, groupId, inMon, sessionId);
     return;
     }
     */

    var dateParts = msgTime.split(" ");
    var name = (userName) ? userName : userInfo.name;
    var html = "";



    if (inGroup && inMon)
    {
        toId = "grp_" + groupId;
    }
    else if (inMon)
    {
        toId = "sess_" + sessionId;
    }

    html = "<li class=\"chat-in \">\
                    <div class=\"imgletter\">\
                        <span class=\"chat_user_name\" title=\"" + name + "\">" + name.substr(0, 1).toUpperCase() + "</span>\
                    </div>\
                    <div class=\"bubble \">\
                        <p class=\"messagetext\">" + $('<div />').text(txtMsg).html() + "</p>\
                    </div>\
                    <small class=\"chattime\">" + dateParts[1] + "</small>\
                </li>";
    chatDateUl(toId, msgTime, html, inGroup, inMon);

}

/**
 * 
 * @returns {undefined}
 */
function createChatGroup()
{
    var grpName = $('#chat_group_name').val();
    var groupMembers = [];
    var groupId = $("#chat_group_id").val();

    $.each($("input[name='chat_group_member']:checked"),
            function ()
            {
                groupMembers.push($(this).val());
            });

    $.post(baseURL + "/chat/create/group",
            {
                _token: $("meta[name='csrf-token']").attr('content'),
                name: grpName,
                'members[]': groupMembers,
                group_id: groupId
            },
            function (data)
            {
                if (data.success)
                {
                    getNDisplayGroups();
                    $("#chat_create_group").modal('hide');
                }
            });

}



/**
 * Display Group in list
 * @param {type} groupId
 * @returns {undefined}
 */
function displayGroup(groupId)
{
    var group = chatGroups[groupId];
    var html = "<li id=\"chat_group_" + groupId + "\">\
                <div class=\"chatnamehead\">\
                    <div class=\"imgletter\">\
                        <span class=\"chat_first_letter\">" + group.name.substr(0, 1).toUpperCase() + "</span>\
                    </div>\
                    <p class=\"uname\">\
                        <a href='javascript:displayGroupChat(" + groupId + ")'>" + group.name + "</a>\
                    </p>";

    if (group.created_by === loggedInUser.id &&
            group.department_id === loggedInUser.department_id &&
            group.level === loggedInUser.level)
    {
        html += "<a href=\"javascript:showChatGroupDialog(" + groupId + ")\" class=\"moreopt\"><img src=\"" + baseURL + "/images/menu.svg\" class=\"mCS_img_loaded\"> </a>";
    }

    html += "</div></li>"
    $("#chat_groups").append(html);

}


/**
 * Display Create/edit group dialog box
 * @returns {undefined}
 */
function showChatGroupDialog(groupId)
{
    $("#chat_group_id").val(0);
    $("#chat_group_name").val("");
    $("#chat_create_group").find('.ccms_listview').html("");

    //if not in edit mode
    if (!groupId)
    {
        for (let user in onlineChatUsers)
        {
            user = onlineChatUsers[user];
            let userVal = user.id + "_" + user.department_id + "_" + user.name + "_" + user.level;
            let checked = (user.selected) ? " checked " : "";


            if (user.id === loggedInUser.id &&
                    user.department_id === loggedInUser.department_id &&
                    user.level === loggedInUser.level)
            {
                continue;
            }

            let html = "<li>\
                                        <label class=\"checkholder\">\
                                            <input type=\"checkbox\" name=\"chat_group_member\" value='" + userVal + "' " + checked + ">\
                                        </label>\
                                        <div class=\"chatnamehead\">\
                                            <div class=\"imgletter\">\
                                                <span>" + user.name.substr(0, 1).toUpperCase() + "</span>\
                                            </div>\
                                            <p class=\"uname\">" + user.name + "</p>\
                                        </div>\
                                    </li>";
            $("#chat_create_group").find('.ccms_listview').append(html);
        }

        $("#chat_group_name").removeAttr("readonly");

        $("#chat_create_group").modal();
    }
    else
    {
        let userUrl = baseURL + '/chat/get/users?group_id=' + groupId;

        $.get(userUrl,
                function (data)
                {
                    if (data.success)
                    {
                        var users = data.users;
                        var grpInfo = data.group_info;
                        var mergedUsers = [];

                        for (let user in users)
                        {
                            user = users[user];
                            let key = user.user_id + "_" + user.department_id + "_" + user.user_name + "_" + user.level;
                            mergedUsers[key] = {checked: "checked",
                                name: user.user_name,
                                id: user.user_id,
                                department_id: user.department_id,
                                level: user.level
                            };
                        }

                        for (let user in onlineChatUsers)
                        {
                            user = onlineChatUsers[user];
                            let key = user.id + "_" + user.department_id + "_" + user.name + "_" + user.level;

                            if (!(key in mergedUsers))
                            {
                                mergedUsers[key] = {checked: "",
                                    name: user.name,
                                    id: user.id,
                                    department_id: user.department_id};
                            }
                        }

                        for (let uniqKey in mergedUsers)
                        {
                            let user = mergedUsers[uniqKey];
                            let userVal = uniqKey;

                            if (user.id === loggedInUser.id &&
                                    user.department_id === loggedInUser.department_id &&
                                    user.level === loggedInUser.level)
                            {
                                continue;
                            }

                            let html = "<li>\
                                        <label class=\"checkholder\">\
                                            <input type=\"checkbox\" name=\"chat_group_member\" value='" + userVal + "'  " + user.checked + "/>\
                                        </label>\
                                        <div class=\"chatnamehead\">\
                                            <div class=\"imgletter\">\
                                                <span>" + user.name.substr(0, 1).toUpperCase() + "</span>\
                                            </div>\
                                            <p class=\"uname\">" + user.name + "</p>\
                                        </div>\
                                    </li>";
                            $("#chat_create_group").find('.ccms_listview').append(html);
                        }


                        $("#chat_group_name").val(grpInfo.name);
                        $("#chat_group_name").attr("readonly", "readonly");
                        $("#chat_group_id").val(groupId);

                        $("#chat_create_group").modal();
                    }
                }
        );
    }
}

function showMainChat()
{
    $("#chat_main_holder").show();
    $("#chat_all_closed").hide();

}

function closeAllChats()
{
    $('.chatdialog').not('#chat_template').remove();
    $("#chat_main_holder").hide();
    $("#chat_all_closed").show();

    chatNewMsgCount = 0;
    $("#chat_new_msg_count").hide();
    return false;
}

function incrUnreadMsg()
{
    //if not visible then incrment counter
    if (!$("#chat_main_holder").is(":visible"))
    {
        chatNewMsgCount++;
        $("#chat_new_msg_count").html("Chat(s) (" + chatNewMsgCount + ")");
        $("#chat_new_msg_count").show();
    }

    if (newMsgNotification == null)
    {
        newMsgNotification = new Howl({
            src: [CAHT_NEW_MSG_SOUND]
        });
    }

    newMsgNotification.play();
}

/**
 * Due to room message will be received to sender as well
 * @param {type} msg
 * @returns {undefined}
 */
function onTextChatRec(msg)
{

    if (msg.to_group && msg.to_group === true)
    {
        let groupId = msg.group_id;

        //no need to continue if message is received to sender only
        if (msg.from_user.id === loggedInUser.id &&
                msg.from_user.department_id === loggedInUser.department_id &&
                msg.from_user.level === loggedInUser.level
                )
        {
            if ($("#chat_to_box_group_" + groupId).length > 0)
            {
                showOutMessage(msg.from_user.id + "_" + msg.from_user.department_id + "_" + msg.from_user.level, msg.text,
                        msg.message_time, true);
            }
            else if ($("#chat_to_box_group_mon_grp_" + groupId).length > 0)
            {
                showOutMessage(groupId, msg.text, msg.message_time, true, true);
            }
            return;
        }

        incrUnreadMsg();

        //if box does not exists
        if ($("#chat_to_box_group_" + groupId).length == 0 &&
                $("#chat_to_box_group_mon_grp_" + groupId).length == 0)
        {
            displayGroupChat(groupId);
        }
        else if ($("#chat_to_box_group_mon_grp_" + groupId).length > 0)
        {
            showInText(msg.from_user.id + "_" + msg.from_user.department_id + "_" + msg.from_user.level, msg.text, msg.message_time, true, groupId, true);
        }
        else
        {
            showInText(msg.from_user.id + "_" + msg.from_user.department_id + "_" + msg.from_user.level, msg.text, msg.message_time, true, groupId);
        }

        return;
    }

    var txtMsg = msg.text;
    var fromUser = msg.from;

    //no need to continue if message is received to sender only
    if (fromUser.id === loggedInUser.id &&
            fromUser.department_id === loggedInUser.department_id &&
            fromUser.level === loggedInUser.level &&
            !msg.is_intruder)
    {
        if ($("#chat_to_box_" + msg.to.id + "_" + msg.to.department_id + "_" + msg.to.level).length > 0)
        {
            showOutMessage(msg.to.id + "_" + msg.to.department_id + "_" + msg.to.level, txtMsg,
                    msg.message_time);
        }

        return;
    }

    incrUnreadMsg();

    if (msg.is_intruder)
    {
        let intrUniqKey = msg.intruder.id + "_" + msg.intruder.department_id + "_" + msg.intruder.level;
        let userInfo = onlineChatUsers[intrUniqKey];
        let dateParts = msg.message_time.split(" ");
        let name = userInfo.name;
        let html = "";
        let txtMsg = msg.text;
        let uniqKey = fromUser.id + "_" + fromUser.department_id + "_" + fromUser.level;
        let inMon = false;
        let className = "chat-in";

        if (fromUser.id === loggedInUser.id &&
                fromUser.department_id === loggedInUser.department_id &&
                fromUser.level === loggedInUser.level)
        {
            uniqKey = msg.to.id + "_" + msg.to.department_id + "_" + msg.to.level;
        }

        if (msg.intruder.id === loggedInUser.id &&
                msg.intruder.department_id === loggedInUser.department_id &&
                msg.intruder.level === loggedInUser.level)
        {
            uniqKey = msg.session_id;
            inMon = true;
            className = "chat-out";
        }

        html = "<li class=\"" + className + " \">\
                    <div class=\"imgletter\">\
                        <span class=\"chat_user_name\" title=\"" + name + "\">" + name.substr(0, 1).toUpperCase() + "</span>\
                    </div>\
                    <div class=\"bubble \">\
                        <p class=\"messagetext\">" + $('<div />').text(txtMsg).html() + "</p>\
                    </div>\
                    <small class=\"chattime\">" + dateParts[1] + "</small>\
                </li>";

        //chatDateUl(toId, msgTime, liHtml, inGroup, inMon);
        chatDateUl(uniqKey, msg.message_time, html, false, inMon);
    }
    else
    {
        //if monitoring box exist then it is in monitor
        if ($("#chat_to_box_mon_sess_" + msg.session_id).length > 0)
        {
            showInText(fromUser.id + "_" + fromUser.department_id + "_" + fromUser.level, txtMsg, msg.message_time, false, null, true, msg.session_id);
        }
        else
        {
            //if box does not exists
            if ($("#chat_to_box_" + fromUser.id + "_" + fromUser.department_id + "_" + fromUser.level).length == 0)
            {
                displayUserChat(fromUser.id + "_" + fromUser.department_id + "_" + fromUser.level, txtMsg, msg.message_time, msg.session_id);
            }
            else
            {
                showInText(fromUser.id + "_" + fromUser.department_id + "_" + fromUser.level, txtMsg, msg.message_time);
            }
        }
    }
}

/**
 * Display Last chats
 * @param {type} user2
 * @param {type} appendMsg
 * @returns {undefined}
 */
function getLastChats(user2, appendMsg, msgTime)
{
    $.get(baseURL + "/chat/get?to_user_id=" + user2.id + "&to_level=" + user2.level + "&to_department_id=" + user2.department_id,
            function (chats)
            {

                for (let chat in chats)
                        // for (let date in arrangedChats)
                        {
                            chat = chats[chat];
                            //var uniqUser = 

                            if (chat.from_user_id === loggedInUser.id &&
                                    chat.from_department_id === loggedInUser.department_id &&
                                    chat.from_level === loggedInUser.level)
                            {
                                showOutMessage(chat.to_user_id + "_" + chat.to_department_id + "_" + chat.to_level, chat.message, chat.created_at);
                            }
                            else
                            {
                                showInText(chat.from_user_id + "_" + chat.from_department_id + "_" + chat.from_level, chat.message, chat.created_at);
                            }
                        }
            });
}

function toggleAllChatBox()
{
    $('.chatdialog').each(
            function ()
            {
                toggleChatBox($(this).attr('id'));
            });

    var display = $("#chat_main_listing").find(".ccms_c_inner").css("display");

    if (display !== "none")
    {
        $("#chat_main_listing").find('.ccms_c_inner').css('display', 'none');
        //$("#chat_main_listing").css('top', '350px');

    }
    else
    {
        $("#chat_main_listing").find('.ccms_c_inner').css('display', 'block');
        //$("#" + boxId).css('top', '0px');
    }

}

function toggleChatBox(boxId)
{
    var display = $("#" + boxId).find('.chatboxin').css('display');

    if (display !== "none")
    {
        $("#" + boxId).find('.chatboxin').css('display', 'none');
        $("#" + boxId).css('top', '350px');

    }
    else
    {
        $("#" + boxId).find('.chatboxin').css('display', 'block');
        $("#" + boxId).css('top', '0px');
    }
}

function addUserChatHtml(uniqUser, toUserInfo, sessionId)
{
    var CkChatBox = $('.chatdialog').not('#chat_template').length;
    if (CkChatBox > 2){
        var FirstTemplate = $('.chatdialog').not('#chat_template').first().attr("id");
        var  uniqId = FirstTemplate.replace("chat_to_box_", "");
        closeChatBox(uniqId);
    }
    var chatBox = $("#chat_template").clone();

    chatBox.attr('id', 'chat_to_box_' + uniqUser);
    chatBox.find('.chat_header_name').html(toUserInfo.name);

    chatBox.find('.chat_text_box').attr('id', 'to_user_' + uniqUser);
    chatBox.find('.chat_text_box').data('session_id', sessionId);

    chatBox.find('.chat_send_icon').attr('onclick', 'sendTextChat("' + uniqUser + '")');
    chatBox.find('.chat_text_form').attr('onsubmit', 'sendTextChat("' + uniqUser + '"); return false;');


    chatBox.find('.chatboxin').attr('id', 'chat_to_box_' + uniqUser + "_collapse");
    chatBox.find('.newscroll').attr('id', 'chat_to_box_' + uniqUser + "_scroll");
    chatBox.find('.minus').attr('onclick', "toggleChatBox('chat_to_box_" + uniqUser + "')");

    //chatBox.find('.minus').attr('data-target', '#chat_to_box_' + uniqUser + "_collapse");
    //chatBox.find('.minus').attr('aria-controls',"chat_to_box_" + uniqUser + "_collapse");

    chatBox.find('.chat_close_link').attr('href', "javascript:closeChatBox('" + uniqUser + "')");
    chatBox.removeAttr("style");
    chatBox.css("z-index", "900");
    $("#chat_main_holder").append(chatBox);
}

/**
 * Display a chat box for a user - user
 * @param {type} uniqUser
 * @param {type} appendMsg
 * @returns {undefined}
 */
function displayUserChat(uniqUser, appendMsg, msgTime, sessionId)
{
    //in case of recer 
    if (sessionId)
    {
        var toUserInfo = onlineChatUsers[uniqUser];
        addUserChatHtml(uniqUser, toUserInfo, sessionId);
        getLastChats(toUserInfo, appendMsg, msgTime);
        return;
    }

    //if not shown yet
    if ($("#chat_to_box_" + uniqUser).length === 0)
    {
        var toUserInfo = onlineChatUsers[uniqUser];

        $.get(baseURL + "/chat/session/create?to_id=" + toUserInfo.id + "&to_department_id=" + toUserInfo.department_id + "&to_level=" + toUserInfo.level,
                function (sessionId)
                {
                    addUserChatHtml(uniqUser, toUserInfo, sessionId);
                    getLastChats(toUserInfo, appendMsg, msgTime);
                });

    }
}

function getGroupLastChats(groupId, inMon)
{
    $.get(baseURL + "/chat/groups/get/chat?group_id=" + groupId,
            function (chats)
            {
                for (let chat in chats)
                {
                    chat = chats[chat];
                    var uniqUser = chat.user_id + "_" + chat.department_id + "_" + chat.level;

                    if (chat.user_id === loggedInUser.id &&
                            chat.department_id === loggedInUser.department_id &&
                            chat.level === loggedInUser.level)
                    {
                        showOutMessage(chat.group_id, chat.message, chat.send_at, true, inMon);
                    }
                    else
                    {
                        showInText(uniqUser, chat.message, chat.send_at, true, chat.group_id, inMon, null, chat.name);
                    }
                }
            });
}

function closeChatBox(id, group, mon)
{
    if (group)
    {
        if(mon)
        {
            $("#chat_to_box_group_mon_" + id).remove();
        }
        else
        {
            $("#chat_to_box_group_" + id).remove();
        }
    }
    else if (mon)
    {
        $("#chat_to_box_mon_" + id).remove();
    }
    else
    {
        $("#chat_to_box_" + id).remove();
    }
}

/**
 * Display chat box for group
 * @param {type} groupId
 * @param {type} appendMsg
 * @returns {undefined}
 */
function displayGroupChat(groupId)
{
    var groupInfo = chatGroups[groupId];

    if ($('#chat_to_box_group_' + groupInfo.id).length === 0)
    {
        var chatBox = $("#chat_template").clone();

        chatBox.attr('id', 'chat_to_box_group_' + groupInfo.id);
        chatBox.find('.chat_header_name').html(groupInfo.name); //box header
        chatBox.find('.chat_text_box').attr('id', 'to_group_' + groupInfo.id);
        chatBox.find('.chat_send_icon').attr('onclick', 'sendTextChat(' + groupInfo.id + ', true)');
        chatBox.find('.chat_text_form').attr('onsubmit', 'sendTextChat("' + groupInfo.id + '", true); return false;');

        chatBox.find('.chatboxin').attr('id', 'chat_to_box_group_' + groupInfo.id + "_collapse");
        chatBox.find('.newscroll').attr('id', 'chat_to_box_group_' + groupInfo.id + "_scroll");
        chatBox.find('.minus').attr('onclick', "toggleChatBox('chat_to_box_group_" + groupInfo.id + "')");
        //chatBox.find('.minus').attr('data-target', '#chat_to_box_' + groupInfo.id + "_collapse");

        chatBox.find('.chat_close_link').attr('href', "javascript:closeChatBox('" + groupId + "', true)");

        chatBox.removeAttr("style");
        chatBox.css("z-index", "900");
        $("#chat_main_holder").append(chatBox);

        getGroupLastChats(groupId);
    }
}


/**
 * Diplay user in list for chat
 * @param {type} user
 * @returns {undefined}
 */
function displayOnlineUser(user)
{
    var uniqUser = user.id + "_" + user.department_id + "_" + user.level;
    var trimUserName = user.name;
    
    if(trimUserName.length > 30)
    {
        trimUserName = trimUserName.substring(0,30) + "...";
    }
    
    var html = "<li id=\"chat_user_" + uniqUser + "\">\
                    <div class=\"chatnamehead\">\
                        <div class=\"imgletter\">\
                            <span class=\"chat_first_letter\">" + user.name.substr(0, 1).toUpperCase() + "</span>\
                        </div>\
                        <p class=\"uname\" title=\"" + user.name + "\">\
                            <a href='javascript:displayUserChat(\"" + uniqUser + "\")'>" + trimUserName + "</a>\
                        </p>\
                    </div>\
                </li>";


    if (!(uniqUser in onlineChatUsers))
    {
        onlineChatUsers[uniqUser] = user;
    }

    //if user is not in onlineChatusers then show its list
    if ($("#chat_user_" + uniqUser).length === 0)
    {
        $("#chat_online_users").append(html);
    }
}


/**
 * Called when user registed 
 * @param {type} users
 * @returns {undefined}
 */
function onlineUsersList(users)
{
    //removing left users if any
    for (let uniqUser in onlineChatUsers)
    {
        let isFound = false;

        for (let i = 0; i < users.length; i++)
        {
            let user = users[i];
            let uniqUser2 = user.id + "_" + user.department_id + "_" + user.level;

            if (uniqUser === uniqUser2)
            {
                isFound = true;
                break;
            }
        }

        if (!isFound)
        {
            $("#chat_user_" + uniqUser).remove();
            delete onlineChatUsers[uniqUser];
        }
    }


    for (let i = 0; i < users.length; i++)
    {
        let user = users[i];
        let key = user.id + "_" + user.department_id + "_" + user.level;

        onlineChatUsers[key] = user;

        //if logged in user then do not show his name in chat list
        if (user.id !== loggedInUser.id ||
                user.department_id !== loggedInUser.department_id)
        {
            displayOnlineUser(user);
        }
    }
}


function getNDisplayGroups()
{
    //$("#chat_groups").html("");
    //chatGroups = [];

    $.get(baseURL + "/chat/groups/get",
            function (groups)
            {
                for (let groupId in groups)
                {
                    if (!(groupId in chatGroups))
                    {
                        chatGroups[groupId] = groups[groupId];
                        displayGroup(groupId);
                    }
                }

                for (let groupId in chatGroups)
                {
                    let isFound = false;

                    for (let grpId2 in groups)
                    {
                        if (grpId2 === groupId)
                        {
                            isFound = true;
                        }
                    }

                    if (!isFound)
                    {
                        delete chatGroups[groupId];
                        $("#chat_group_" + groupId).remove();
                        closeChatBox(groupId, true);
                    }
                }

                setTimeout(getNDisplayGroups, 10000);
            });
}

$(document).ready(
        function ()
        {
            //$("#chat_main_listing").draggable();
            $("#chat_search_users_groups").on("keyup",
                    function ()
                    {
                        var value = $(this).val().toLowerCase();

                        $("#chat_online_users li").filter(
                                function ()
                                {
                                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                                });
                        $("#chat_groups li").filter(
                                function ()
                                {
                                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                                });
                    }
            );

            $("#chat_search_group_users").on("keyup",
                    function ()
                    {
                        var value = $(this).val().toLowerCase();

                        $("#chat_users_group_lists li").filter(
                                function ()
                                {
                                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                                });
                    }
            );


            chatSocket = io(CHAT_WS_URL);

            chatSocket.on('reconnect',
                    function (retryNum)
                    {

                        chatSocket.emit('add_user',
                                {
                                    id: loggedInUser.id,
                                    name: loggedInUser.name,
                                    designation_id: loggedInUser.designation_id,
                                    level: loggedInUser.level,
                                    // level: 1,
                                    department_id: loggedInUser.department_id
                                });
                    });
            chatSocket.emit('add_user',
                    {
                        id: loggedInUser.id,
                        name: loggedInUser.name,
                        designation_id: loggedInUser.designation_id,
                        level: loggedInUser.level,
                        //level: 1,
                        department_id: loggedInUser.department_id
                    });
            chatSocket.on('new_user', displayOnlineUser);
            chatSocket.on('users_list', onlineUsersList);
            chatSocket.on('rec_text', onTextChatRec);
            getNDisplayGroups();

            //if monitoring need to be shown
            if ($('#tbl_live_chats_monitor').length > 0)
            {
                chatSocket.on('active_sessions', displayLiveChats);
            }
        });

/*****************************************************************
 *  
 *      Monitoring Chat functions
 *************************************************************/
function displayLiveChats(activeSess)
{
    activeSessions = activeSess;
    var html = "";
    var htmlGroups = "";
    var anyGroupChat = false;
    var anyChat = false;
    
    $('#tbl_live_chats_group_monitor tbody').html("");

    for (let sessionId in activeSessions)
    {
        let activeSession = activeSessions[sessionId];
        
        if (activeSession.in_group)
        {
            let activeSession = activeSessions[sessionId];
            let groupId = sessionId.split("_")[1];

            anyGroupChat = true;
            $.get(baseURL + "/chat/groups/get?group_id=" + groupId,
                    function (grpInfo)
                    {
                        htmlGroups += "<tr>";
                        htmlGroups += "<td>" + grpInfo[groupId].name + "</td>";
                        htmlGroups += "<td>" + moment.unix(activeSession.last_msg_time).format("YYYY-MM-DD HH:mm:ss") + "</td>";

                        //html += "<td>" + activeSession.in_group + "</td>";
                        htmlGroups += "<td><a href=\"javascript:displayMonChatBox('" + sessionId + "')\"><i class=\"fa fa-lg fa-eye\"></i></a></td>";
                        htmlGroups += "</tr>";
                        $('#tbl_live_chats_group_monitor tbody').append(htmlGroups);
                    }
            );
        }
        else
        {
            let user1Name = onlineChatUsers[activeSession.from_user.id + "_" + activeSession.from_user.department_id + "_" + activeSession.from_user.level];
            let user2Name = onlineChatUsers[activeSession.to_user.id + "_" + activeSession.to_user.department_id + "_" + activeSession.to_user.level];
            
            anyChat = true;
            
            //if any one of them is offline
            if (!user1Name || !user2Name)
            {
                continue;
            }

            user1Name = user1Name.name;
            user2Name = user2Name.name;

            html += "<tr>";
            html += "<td>" + user1Name + "</td>";
            html += "<td>" + user2Name + "</td>";
            html += "<td>" + moment.unix(activeSession.last_msg_time).format("YYYY-MM-DD HH:mm:ss") + "</td>";
            html += "<td><a href=\"javascript:displayMonChatBox('" + sessionId + "')\"><i class=\"fa fa-lg fa-eye\"></i></a></td>";
            html += "</tr>";
        }


    }
    
    if(!anyChat)
    {
        html = "<tr><td colspan='4'>No Chat at the moment</td></tr>";
    }
    
    
    if(!anyGroupChat)
    {
        htmlGroups = "<tr><td colspan='4'>No Chat at the moment</td></tr>";
        $('#tbl_live_chats_group_monitor tbody').html(htmlGroups);
    }
    
    $('#tbl_live_chats_monitor tbody').html(html);
    
}


function displayMonChatBox(sessionId)
{

    chatSocket.emit('monitor_chat', sessionId,
            function (isJoined)
            {
                if (isJoined)
                {
                    let activeSession = activeSessions[sessionId];
                    let boxId = "chat_to_box_mon_" + sessionId;

                    if (activeSession.in_group)
                    {
                        boxId = "chat_to_box_group_mon_" + sessionId;
                    }

                    if ($("#" + boxId).length == 0)
                    {
                        let chatBox = $("#chat_template").clone();

                        let fromUserInfo = onlineChatUsers[activeSession.from_user.id + "_" + activeSession.from_user.department_id + "_" + activeSession.from_user.level];

                        chatBox.attr('id', boxId);
                        chatBox.find('.chatheader').css('background', 'orange');
                        chatBox.find('.chat_header_name').html("Monitoring");

                        chatBox.find('.chat_text_box').attr('id', 'to_user_mon_' + sessionId);
                        chatBox.find('.chat_text_box').data('session_id', sessionId);

                        chatBox.find('.chat_send_icon').attr('onclick', 'sendIntruderMsg("' + sessionId + '")');
                        chatBox.find('.chat_text_form').attr('onsubmit', 'sendIntruderMsg("' + sessionId + '"); return false;');


                        chatBox.find('.chatboxin').attr('id', boxId + "_collapse");
                        chatBox.find('.newscroll').attr('id', boxId + "_scroll");

                        chatBox.find('.minus').attr('onclick', "toggleChatBox('" + boxId + "')");
                        
                        if(activeSession.in_group)
                        {
                            chatBox.find('.chat_close_link').attr('href', "javascript:closeChatBox('" + sessionId + "', true, true)");
                        }
                        else
                        {
                            chatBox.find('.chat_close_link').attr('href', "javascript:closeChatBox('" + sessionId + "', false, true)");
                        }
                            
                        chatBox.removeAttr("style");
                        chatBox.css("z-index", "900");
                        $("#chat_main_holder").append(chatBox);


                        if (activeSession.in_group)
                        {
                            getGroupLastChats(sessionId.split("_")[1], true);
                        }
                        else
                        {
                            let toUserInfo = onlineChatUsers[activeSession.to_user.id + "_" + activeSession.to_user.department_id + "_" + activeSession.to_user.level];

                            $.get(baseURL + "/chat/get?to_user_id=" + toUserInfo.id + "&to_level=" + toUserInfo.level + "&to_department_id=" + toUserInfo.department_id
                                    + "&from_user_id=" + fromUserInfo.id + "&from_department_id=" + fromUserInfo.department_id + "&from_level=" + fromUserInfo.level,
                                    function (chats)
                                    {

                                        for (let chat in chats)
                                        {
                                            chat = chats[chat];
                                            let sessionIdNum = sessionId.split("_");
                                            let fromId = chat.from_user_id + "_" + chat.from_department_id + "_" + chat.from_level;
                                            showInText(fromId, chat.message, chat.created_at, false, null, true, sessionIdNum[1]);
                                            //showOutMessage(sessionId, chat.message, chat.created_at, false, true);
                                        }
                                    });
                        }
                        //$( "#chat_to_box_mon_" + sessionId).draggable();
                    }
                }
            }

    );
}

function sendIntruderMsg(sessionId)
{

    var txtMsg = $("#to_user_mon_" + sessionId).val();

    if (txtMsg != "")
    {
        chatSocket.emit("send_text_inter", {session_id: sessionId,
            text: txtMsg,
            sender: {
                id: loggedInUser.id,
                department_id: loggedInUser.department_id,
                level: loggedInUser.level,
                name: loggedInUser.name
            }
        });
        $("#to_user_mon_" + sessionId).val("");
    }
}


