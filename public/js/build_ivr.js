var groupTemplate = '<div class="group-container" id="<grp_id>" group="<grp_id>">\
                        <div class="title"></div>\
                        <div class="del" delete-all></div>\
                        <div class="node-collapse"></div>\
                    </div>';


var sourceEndpoint = {
    endpoint: "Rectangle",
    maxConnections: -1,
    paintStyle: {
        stroke: "#7AB02C",
        fill: "transparent",
        width: 90,
        height: 40,
        strokeWidth: 1,
        lineWidth: 20,
    },
    isSource: true,
    isTarget: true,
    connector: ["Straight"],
    dragOptions: {}
};

/**
 * 
 * @param {type} elem
 * @param {type} elemmethod
 * @returns {msg|String}
 */
function validation(elem, elemmethod)
{
    msg = '';
    if (elemmethod == 'get_announce')
    {

        currelempath = $('#' + elem).attr('announce_path');
        if (currelempath == undefined || currelempath == '')
        {
            $('#' + elem).addClass("ivr-icons-wrap-error");
            msg = 'error';
        }
        else
        {
            $('#' + elem).removeClass("ivr-icons-wrap-error");
            msg = '';
        }

    }
    if (elemmethod == 'get_context')
    {

        currelemcontextpath = $('#' + elem).attr('context_path');
        if (currelemcontextpath == undefined || currelemcontextpath == '')
        {
            $('#' + elem).addClass("ivr-icons-wrap-error");
            msg = 'error';
        }
        else
        {
            $('#' + elem).removeClass("ivr-icons-wrap-error");
            msg = '';
        }

    }
    else if (elemmethod == 'set_var')
    {

        var_name = $('#' + elem).attr('var_name');
        if (var_name == undefined || var_name == '')
        {
            $('#' + elem).addClass("ivr-icons-wrap-error");
            msg = 'error';
        }
        else
        {
            $('#' + elem).removeClass("ivr-icons-wrap-error");
            msg = '';
        }


    }
    else if (elemmethod == 'set_header')
    {

        set_header_varname = $('#' + elem).attr('set_header_varname');
        set_header_varvalue = $('#' + elem).attr('set_header_varvalue');
        if (set_header_varname == undefined || set_header_varvalue == undefined || set_header_varname == '' || set_header_varvalue == '')
        {
            $('#' + elem).addClass("ivr-icons-wrap-error");
            msg = 'error';
        }
        else
        {
            $('#' + elem).removeClass("ivr-icons-wrap-error");
            msg = '';
        }


    }
    else if (elemmethod == 'user_input')
    {
        nodepath = $('#' + elem).attr('nodepath');
        prompt_path_user_input = $('#' + elem).attr('prompt_path_user_input');
        wrong_entry_file = $('#' + elem).attr('wrong_entry_file');
        min_digits = $('#' + elem).attr('min_digits');
        max_digits = $('#' + elem).attr('max_digits');
        expected_digits = $('#' + elem).attr('expected_digits');
        retries = $('#' + elem).attr('retries');
        retry_timeout = $('#' + elem).attr('retry_timeout');
        input_var = $('#' + elem).attr('input_var');
        if (nodepath == undefined || nodepath == '' ||
                prompt_path_user_input == undefined || prompt_path_user_input == '' ||
                min_digits == undefined || min_digits == '' ||
                max_digits == undefined || max_digits == '' ||
                expected_digits == undefined || expected_digits == '' ||
                retries == undefined || retries == '' ||
                retry_timeout == undefined || retry_timeout == '' ||
                input_var == undefined || input_var == ''
                )
        {

            $('#' + elem).addClass("ivr-icons-wrap-error");
            msg = 'error';
        }
        else
        {
            $('#' + elem).removeClass("ivr-icons-wrap-error");
            msg = '';
        }

    }
    else
    if (elemmethod == 'get_local_context')
    {

        currelemcontextpath = $('#' + elem).attr('local_context_name');
        if (currelemcontextpath == undefined || currelemcontextpath == '')
        {
            $('#' + elem).addClass("ivr-icons-wrap-error");
            msg = 'error';
        }
        else
        {
            $('#' + elem).removeClass("ivr-icons-wrap-error");
            msg = '';
        }

    }



    return msg;
}


/**
 * 
 * @param {type} varvalue
 * @returns {undefined}
 */
function addMore(varvalue)
{
    var counter = 0;

    counter = $('#myTable tr').length - 1;

    var newRow = $("<tr class='newtr'>");
    var cols = "";
    cols += '<td><select class="varname_' + currelement + '" name="varname' + counter + '" id="varname' + counter + '">' + selctionboxvalue + '</select></td>';
    cols += '<td><input  class="varvalue_' + currelement + '" type="text" name="varvalue' + counter + '" id="varvalue' + counter + '" value="' + varvalue + '"/></td>';
    cols += '<td><input type="button" class="ibtnDel"  value="Delete"></td>';
    newRow.append(cols);
    //if (counter == 4) $('#addrow').attr('disabled', true).prop('value', "You've reached the limit");
    $("table.order-list").append(newRow);
    counter++;
    $("table.order-list").on("change", 'input[name^="varvalue"]', function (event)
    {
        calculateRow($(this).closest("tr"));
        //calculateGrandTotal();
    });
    $("table.order-list").on("click", ".ibtnDel", function (event)
    {
        $(this).closest("tr").remove();
        // calculateGrandTotal();

        counter -= 1
        $('#addrow').attr('disabled', false).prop('value', "Add Row");
    });
}


/**
 *  Candidate for removal
 * @param {type} row
 * @returns {undefined}
 */
function calculateRow(row)
{
    var price = +row.find('input[name^="varvalue"]').val();
}

/**
 * 
 * @param {type} id
 * @param {type} posX
 * @param {type} posY
 * @param {type} divlbl
 * @param {type} divimg
 * @param {type} isload
 * @returns {undefined}
 */
function createchartDiv(id, posX, posY, divlbl, divimg, isload)
{
    child_id = id.split('div');
    $('#frame').append('<div id="' + id + '" class="ivr-icons-wrap dragged jtk-node" style="left: ' + posX + 'px; top: ' + posY + 'px;" >\
                <div class="ivr-icon">\
                    <img width="38" height="32" alt="" src="' + baseURL + "/" + divimg + '">\
                </div>\
                <div class="ivr-icon-lable">' + divlbl + '</div>\
                </div>');
    divid = "ep_" + child_id[1];
    parentid = id;
    objName = '#' + id;
    //counter = child_id[1];
    jsPlumb.addEndpoint(id, sourceEndpoint, {anchor: [0.5, 1, 0, 1, 0, -15], uuid: "ep_" + id + "_waq"});

    var divNum = parseInt(child_id[1], 10);

    if (divNum > counter)
    {
        counter = divNum;
        counter++;
    }

    delObjc(objName, divlbl);

}

/**
 * 
 * @returns {undefined}
 */
function loadivrChart()
{
    ivr_id = $('#ivr_id').val();

    $.get(baseURL + "/ivrs/load_ivr/" + ivr_id,
            function (msg)
            {
                var flowChart = $.parseJSON(msg);
                var nodes = flowChart.nodes;
                $.each(nodes,
                        function (index, elem)
                        {
                            var id = elem.blockId;
                            var methodIcon = {
                                get_start: 'start_div',
                                get_answer: 'answer_div',
                                get_hangup: 'hangup_div',
                            };
                            elemmethod = elem.method;
                            createchartDiv(id, elem.positionX, elem.positionY, elem.divlbl, elem.divimg, 'load');
                            getPopupDiv($("#" + id), elem.divlbl);

                            if (elem.nodepath)
                            {
                                elem.nodepath = clean_path(elem.nodepath);
                            }

                            $("#" + elem.blockId).attr('method', elem.method);

                            switch (elemmethod)
                            {
                                case 'get_start':
                                case 'get_answer':
                                case 'get_hangup':
                                    $("#" + methodIcon[elemmethod]).draggable("option", "disabled", true);
                                    break;

                                case 'get_dial':
                                    $("#" + elem.blockId).attr('dial_dial_string', elem.dial_dial_string);
                                    break;

                                case 'get_watch':
                                    $("#" + elem.blockId).attr('watch_prompt_param', elem.watch_prompt_param);
                                    break;

                                case 'get_announce':
                                    $("#" + elem.blockId).attr('announce_path', elem.announce_path);
                                    $("#" + elem.blockId).attr('prompt_param', elem.prompt_param);
                                    break;

                                case 'set_var':
                                    $("#" + elem.blockId).attr('var_name', elem.var_name);
                                    break;

                                case 'get_ifelse':
                                    $("#" + elem.blockId).attr('condtionvalues', elem.condtionvalues);
                                    break;

                                case 'user_input':
                                    $("#" + elem.blockId).attr('prompt_path_user_input', elem.prompt_path_user_input);
                                    $("#" + elem.blockId).attr('wrong_entry_file', elem.wrong_entry_file);
                                    $("#" + elem.blockId).attr('min_digits', elem.min_digits);
                                    $("#" + elem.blockId).attr('max_digits', elem.max_digits);
                                    $("#" + elem.blockId).attr('expected_digits', elem.expected_digits);
                                    $("#" + elem.blockId).attr('retries', elem.retries);
                                    $("#" + elem.blockId).attr('retry_timeout', elem.retry_timeout);
                                    $("#" + elem.blockId).attr('nodepath', elem.nodepath);
                                    $("#" + elem.blockId).attr('input_var', elem.input_var);
                                    break;

                                case 'get_context':
                                    $("#" + elem.blockId).attr('context_path', elem.context_path);
                                    $("#" + elem.blockId).attr('context_exten', elem.context_exten);
                                    $("#" + elem.blockId).attr('context_priority', elem.context_priority);


                                    // $("#" + elem.blockId).attr('context_path', elem.context_path);
                                    break;

                                case 'get_local_context':
                                    $("#" + elem.blockId).attr('local_context_name', elem.local_context_name);
                                    break;

                                case 'set_header':
                                    $("#" + elem.blockId).attr('set_header_varname', elem.set_header_varname);
                                    $("#" + elem.blockId).attr('set_header_varvalue', elem.set_header_varvalue);
                                    break;

                                case 'get_agi':
                                    $("#" + elem.blockId).attr('total_agi_input', elem.total_agi_input);
                                    $("#" + elem.blockId).attr('agi_file', elem.agi_file);

                                    for (i = 1; i <= elem.total_agi_input; i++)
                                    {
                                        curagiprm = elem["agi_param" + i];
                                        $("#" + elem.blockId).attr('agi_param' + i, curagiprm);
                                    }
                                    break;

                                case 'get_voicemail':
                                    $("#" + elem.blockId).attr('voicemail_path', elem.voicemail_path);
                                    $("#" + elem.blockId).attr('voicemail_field', elem.voicemail_field);
                                    $("#" + elem.blockId).attr('voicemail_files', elem.voicemail_files);
                                    break;

                                case 'get_saydigit':
                                    $("#" + elem.blockId).attr('saydigits_lang', elem.saydigits_lang);
                                    $("#" + elem.blockId).attr('saydigits_digit', elem.saydigits_digit);
                                    break;

                                case 'set_lang':
                                    $("#" + elem.blockId).attr('set_lang', elem.set_lang);
                                    break;

                                case 'get_getdata':
                                    $("#" + elem.blockId).attr('getdata_prompt_path', elem.getdata_prompt_path);
                                    $("#" + elem.blockId).attr('getdata_wrong_entry_file', elem.getdata_wrong_entry_file);
                                    $("#" + elem.blockId).attr('getdata_min_digits', elem.getdata_min_digits);
                                    $("#" + elem.blockId).attr('getdata_max_digits', elem.getdata_max_digits);
                                    $("#" + elem.blockId).attr('getdata_expected_digits', elem.getdata_expected_digits);
                                    $("#" + elem.blockId).attr('getdata_retries', elem.getdata_retries);
                                    $("#" + elem.blockId).attr('getdata_retry_timeout', elem.getdata_retry_timeout);
                                    $("#" + elem.blockId).attr('getdata_input_var', elem.getdata_input_var);
                                    break;
                            }
                        });



                var collapsedGroups = [];

                if (flowChart.groups)
                {
                    var groups = flowChart.groups;

                    for (var i = 0; i < groups.length; i++)
                    {
                        var group = groups[i];
                        var grpId = group.blockId;
                        var groupHtml = groupTemplate.replace(/<grp_id>/g, grpId);
                        var child_id = grpId.split('div');
                        var divNum = parseInt(child_id[1], 10);

                        if (divNum > counter)
                        {
                            counter = divNum;
                            counter++;
                        }

                        $('#frame').append(groupHtml);
                        $("#" + grpId).css("top", group.positionY);
                        $("#" + grpId).css("left", group.positionX);
                        $("#" + grpId).css("width", group.width);
                        $("#" + grpId).css("height", group.height);

                        jsPlumb.addGroup({
                            el: document.getElementById(grpId),
                            id: grpId,
                            orphan: true,
                            anchor: "Continuous",
                            endpoint: ["Dot", {radius: 3}],
                            uuid: "ep_" + grpId + "_waq"
                        });

                        var groupMems = group.members;

                        for (var j = 0; j < groupMems.length; j++)
                        {
                            var groupMem = groupMems[j];
                            var newMemX = parseInt($("#" + groupMem).css('left'), 10) + parseInt(group.positionX, 10);
                            var newMemY = parseInt($("#" + groupMem).css("top"), 10) + parseInt(group.positionY, 10);

                            $("#" + groupMem).css("top", newMemY);
                            $("#" + groupMem).css("left", newMemX);

                            jsPlumb.addToGroup(grpId, document.getElementById(groupMem));
                        }

                        $("#" + grpId).resizable({
                            aspectRatio: false
                        });

                        if (group.collapsed)
                        {
                            collapsedGroups.push(grpId);
                        }

                    }
                }

                var connections = flowChart.connections;
                $.each(connections,
                        function (index, elem)
                        {

                            var connection1 = jsPlumb.connect(
                                    {
                                        uuids: ["ep_" + elem.pageSourceId + "_waq", "ep_" + elem.pageTargetId + "_waq"]
                                    });

                            sourceId = elem.pageSourceId;
                            targetId = elem.pageTargetId;
                            srcmethod = $("#" + sourceId).attr('method');

                            if (srcmethod == 'user_input' || srcmethod == 'get_ifelse')
                            {
                                arrow_label = get_overlay_val(sourceId, targetId);
                                if (arrow_label != '')
                                {
                                    connection1.addOverlay(["Label", {
                                            location: 0.7,
                                            id: "label",
                                            cssClass: "aLabel",
                                            label: arrow_label,
                                        }]);
                                }

                            }

                        });

                for (var i = 0; i < collapsedGroups.length; i++)
                {
                    var collapseGroup = collapsedGroups[i];

                    $("#" + collapseGroup).addClass("collapsed");
                    jsPlumb.collapseGroup(collapseGroup);


                }


                jsPlumb.draggable($('.ivr-icons-wrap'));
                //makeloop('');


            });

}

/**
 * 
 * @returns {Boolean}
 */
function saveFlowchart(collapsedGroups)
{
    //Loading(true);
    ivr_id = $('#ivr_id').val();
    errormsg = ''
    var nodes = []

    $(".dragged").each(
            function (idx, elem)
            {
                var $elem = $(elem);

                if ($elem.hasClass('group-container'))
                {
                    return;
                }

                currelem = "#" + $elem.attr('id');
                currmethod = $elem.attr('method');

                curdivlblclass = currelem + " .ivr-icon-lable";
                divimgclass = currelem + " .ivr-icon img";
                isvalid = validation($elem.attr('id'), $elem.attr('method'));
                errormsg += isvalid;
                var imgSrc = $(divimgclass).attr('src');
                imgSrc = imgSrc.replace(baseURL + "/", "");

                var curobj = {
                    blockId: $elem.attr('id'),
                    nodetype: $elem.attr('data-nodetype'),
                    positionX: parseInt($elem.css("left"), 10),
                    positionY: parseInt($elem.css("top"), 10),
                    divlbl: $(curdivlblclass).text(),
                    divimg: imgSrc,
                    method: currmethod,
                    context: $elem.attr('id') + '_' + currmethod,
                    announce_path: $elem.attr('announce_path'),
                    prompt_param: $elem.attr('prompt_param'),
                    var_name: $elem.attr('var_name'),
                    condtionvalues: $elem.attr('condtionvalues'),
                    prompt_path_user_input: $elem.attr('prompt_path_user_input'),
                    wrong_entry_file: $elem.attr('wrong_entry_file'),
                    min_digits: $elem.attr('min_digits'),
                    max_digits: $elem.attr('max_digits'),
                    expected_digits: $elem.attr('expected_digits'),
                    retries: $elem.attr('retries'),
                    retry_timeout: $elem.attr('retry_timeout'),
                    input_var: $elem.attr('input_var'),
                    nodepath: $elem.attr('nodepath'),
                    context_path: $elem.attr('context_path'),
                    context_exten: $elem.attr('context_exten'),
                    context_priority: $elem.attr('context_priority'),
                    local_context_name: $elem.attr('local_context_name'),
                    watch_prompt_param: $elem.attr('watch_prompt_param'),
                    set_header_varname: $elem.attr('set_header_varname'),
                    set_header_varvalue: $elem.attr('set_header_varvalue'),
                    voicemail_path: $elem.attr('voicemail_path'),
                    voicemail_field: $elem.attr('voicemail_field'),
                    voicemail_files: $elem.attr('voicemail_files'),
                    saydigits_lang: $elem.attr('saydigits_lang'),
                    saydigits_digit: $elem.attr('saydigits_digit'),
                    getdata_prompt_path: $elem.attr('getdata_prompt_path'),
                    getdata_wrong_entry_file: $elem.attr('getdata_wrong_entry_file'),
                    getdata_min_digits: $elem.attr('getdata_min_digits'),
                    getdata_max_digits: $elem.attr('getdata_max_digits'),
                    getdata_expected_digits: $elem.attr('getdata_expected_digits'),
                    getdata_retries: $elem.attr('getdata_retries'),
                    getdata_retry_timeout: $elem.attr('getdata_retry_timeout'),
                    getdata_input_var: $elem.attr('getdata_input_var'),
                    set_lang: $elem.attr('set_lang'),
                    dial_dial_string: $elem.attr('dial_dial_string')
                };

                if (currmethod == 'get_agi')
                {
                    total_agi_input = $elem.attr('total_agi_input');
                    agi_file = $elem.attr('agi_file');
                    curobj["total_agi_input"] = total_agi_input;
                    curobj["agi_file"] = agi_file;
                    for (i = 1; i <= total_agi_input; i++)
                    {
                        curobj["agi_param" + i] = $elem.attr("agi_param" + i);
                    }
                }


                nodes.push(curobj);
                curobj = {};
            });

    var groups = [];
    var groupElems = $('.group-container');
    //var collapsedGroups = [];

    for (var j = 0; j < groupElems.length; j++)
    {
        var $elem = $(groupElems[j]);
        var groupCollapsed = ($.inArray($elem.attr('id'), collapsedGroups) !== -1);
        var group = {};


        group = {
            blockId: $elem.attr('id'),
            positionX: parseInt($elem.css("left"), 10),
            positionY: parseInt($elem.css("top"), 10),
            width: parseInt($elem.css("width"), 10),
            height: parseInt($elem.css("height"), 10),
            collapsed: groupCollapsed,
            members: []
        };

        var groupMembers = jsPlumb.getGroup($elem.attr('id')).getMembers();

        for (var i = 0; i < groupMembers.length; i++)
        {
            var groupMember = groupMembers[i];
            group['members'].push(groupMember.id);
        }

        groups.push(group);
        group = {};
    }

    var connections = [];
    $.each(jsPlumb.getConnections(),
            function (idx, connection)
            {
                connections.push({
                    connectionId: connection.id,
                    pageSourceId: connection.sourceId,
                    pageTargetId: connection.targetId
                });
            });
    if ($(".dragged").length == 0)
    {
        bootbox.alert("ERROR : No elements exixsts\nPlease drag some elements into graph area and make connections between them");
        Loading(false);
        return false;
    }

    if (connections.length == 0)
    {
        bootbox.alert("ERROR : No connection exixst\nPlease connect elements together");
        Loading(false);
        return false;
    }

    if (errormsg != '')
    {
        bootbox.alert('ERROR :You did not fill the form\nPlease fill the form of blinking elements by double clicking the element');
        Loading(false);
        return false;
    }

    var flowChartChart = {};
    flowChartChart.nodes = nodes;
    flowChartChart.connections = connections;
    flowChartChart.groups = groups;
    var flowChartJson = JSON.stringify(flowChartChart);
    //console.log(flowChartJson);
    $.ajax({
        type: 'POST',
        url: baseURL + '/ivrs/save_ivr',

        data: {'ivr_chart': flowChartJson, 'ivr_id': ivr_id, _token: csrfToken},
        success: function (msg)
        {
            Loading(false);
            bootbox.alert(msg);

            location.href = baseURL + '/ivrs/' + $('#ivr_id').val();
        }
    });
}

/**
 * 
 * @returns {Boolean}
 */
function SaveChart()
{
    bootbox.confirm("Please confirm you want save changes?",
            function (result)
            {

                var groupElems = $('.group-container');
                var collapsedGroups = [];

                for (var j = 0; j < groupElems.length; j++)
                {
                    var $elem = $(groupElems[j]);
                    var groupCollapsed = $elem.hasClass("collapsed");

                    if (groupCollapsed)
                    {
                        jsPlumb.expandGroup($elem.attr('id'));
                        $elem.removeClass("collapsed");

                        collapsedGroups.push($elem.attr('id'));
                    }
                }



                if (result && validate_applications())
                {
                    saveFlowchart(collapsedGroups);
                }
            }
    );
}


/**
 * 
 * @param {type} objName
 * @param {type} divlbl
 * @returns {undefined}
 */
function delObjc(objName, divlbl)
{
    $(objName).bind("contextmenu",
            function (e)
            {
                var elem = this;

                bootbox.confirm("Are you sure to delete this Application?",
                        function (result)
                        {
                            if (result)
                            {

                                if (divlbl == 'Start')
                                {
                                    $("#start_div").draggable("option", "disabled", false);
                                }

                                if (divlbl == 'Answer')
                                {
                                    $("#answer_div").draggable("option", "disabled", false);
                                }

                                if (divlbl == 'Hang Up')
                                {
                                    $("#hangup_div").draggable("option", "disabled", false);
                                }

                                c = jsPlumb.getConnections({target: $(elem).attr('id')});
                                for (i = 0; i < c.length; i++)
                                {
                                    var parent_div = c[i].sourceId;
                                    var parent_div_method = $('#' + parent_div).attr('method');
                                    if (parent_div_method == 'user_input')
                                    {
                                        var conclbl = c[i].getOverlay("label").getLabel();
                                        var child_div_method = $(objName).attr('method');
                                        var child_div_id = $(objName).attr('id');
                                        var parent_node_path = $('#' + parent_div).attr('nodepath');
                                        var findstr = conclbl + '&' + child_div_id + '_' + child_div_method; // bookmark
                                        var res = parent_node_path.replace(findstr, "");
                                        res = clean_path(res);
                                        $('#' + parent_div).attr('nodepath', res);
                                    }

                                    if (parent_div_method == 'get_ifelse')
                                    {
                                        var conclbl = c[i].getOverlay("label").getLabel();
                                        var child_div_method = $(objName).attr('method');
                                        var child_div_id = $(objName).attr('id');
                                        var parent_node_path = $('#' + parent_div).attr('condtionvalues');
                                        var findstr = conclbl + '&' + child_div_id + '_' + child_div_method;
                                        var res = parent_node_path.replace(findstr, "");
                                        res = clean_path(res);
                                        $('#' + parent_div).attr('condtionvalues', res);
                                    }
                                }

                                jsPlumb.remove(elem);

                            }
                        }

                );
                e.preventDefault();
            });
}

/**
 * 
 * @param {type} array
 * @returns {Boolean}
 */
function hasDuplicates(array)
{
    var valuesSoFar = Object.create(null);
    for (var i = 0; i < array.length; ++i)
    {
        var value = array[i];
        if (value in valuesSoFar)
        {
            return true;
        }

        valuesSoFar[value] = true;
    }

    return false;
}

/**
 * 
 * @returns {Boolean}
 */
function validate_applications()
{
    is_input_valid = true;
    is_ifelse_valid = true;
    $('#frame div[method="user_input"]').each(
            function ()
            {
                node_path = '';
                sourcecon = jsPlumb.getConnections({source: $(this).attr('id')});
                is_label_hash_asterisk = false;
                in_valid_input_msg = ''; // default;
                input_lable_arr = [];
                for (i = 0; i < sourcecon.length; i++)
                {
                    var target_div = sourcecon[i].targetId;
                    var child_div = sourcecon[i].sourceId;
                    target_div = $("#" + target_div).attr('id') + '_' + $("#" + target_div).attr('method');
                    cn = sourcecon[i].getOverlay("label");
                    if (cn)
                    {
                        //divid = cn.canvas.id;
                        //label = $('#'+divid).html();
                        label = cn.getLabel();
                        if (label == '*' || label == '#')
                        {
                            is_label_hash_asterisk = true;
                        }

                        input_lable_arr.push(label);
                        node_path = node_path + label + "&" + target_div + ",";
                        //console.log(label + " : "+target_div);
                    }
                }

                if (is_label_hash_asterisk && $(this).attr('max_digits') != '1')
                {
                    in_valid_input_msg += "For input *, # 'Max no of digits expected should' be 1 -- \n";
                    is_input_valid = false;
                }

                actual_path = $(this).attr('nodepath');
                node_path = clean_path(node_path);
                actual_path = clean_path(actual_path);
                if (!compare_node_str(node_path, actual_path))
                {

                    //$(this).attr('nodepath',node_path);
                    console.log("as per label connection : " + node_path);
                    console.log("currently assign to node : " + actual_path);
                    console.log('user_input node_path updated');
                    is_input_valid = false;
                    in_valid_input_msg += "Application connection does not match, please recreate it\n";
                }

                if (hasDuplicates(input_lable_arr))
                {
                    is_input_valid = false;
                    in_valid_input_msg += "Duplicate input values, please remove duplicates\n";
                }

                if (is_input_valid)
                {
                    $(this).removeClass("ivr-icons-wrap-error");
                }
                else
                {
                    bootbox.alert(in_valid_input_msg);
                    $(this).addClass("ivr-icons-wrap-error");
                    return false;
                }

            }); // end user input validation

    if (!is_input_valid)
    {
        return false;
    }


    $('#frame div[method="get_ifelse"]').each(
            function ()
            {
                node_path = '';
                sourcecon = jsPlumb.getConnections({source: $(this).attr('id')});
                for (i = 0; i < sourcecon.length; i++)
                {
                    var target_div = sourcecon[i].targetId;
                    var child_div = sourcecon[i].sourceId;
                    target_div = $("#" + target_div).attr('id') + '_' + $("#" + target_div).attr('method');
                    cn = sourcecon[i].getOverlay("label");

                    if (cn)
                    {
                        label = cn.getLabel();
                        node_path = node_path + label + "&" + target_div + ",";
                    }
                }

                actual_path = $(this).attr('condtionvalues');
                node_path = clean_path(node_path);
                actual_path = clean_path(actual_path);
                if (!compare_node_str(node_path, actual_path))
                {
                    console.log("as per label connection : " + node_path);
                    console.log("currently assign to node : " + actual_path);
                    console.log('if_else condtionvalues updated');
                    bootbox.alert('Application connection does not match, please recreate it');
                    $(this).addClass("ivr-icons-wrap-error");
                    is_ifelse_valid = false;
                }
                else
                {
                    $(this).removeClass("ivr-icons-wrap-error");
                }

            }); // end if_else validation

    if (!is_ifelse_valid)
    {
        return false;
    }

    return true;
}

/**
 * 
 * @param {type} string1
 * @param {type} string2
 * @returns {Boolean}
 */
function compare_node_str(string1, string2)
{

    arr1 = string1.split(',');
    arr2 = string2.split(',');
    arr1.sort();
    arr2.sort();
    str1 = arr1.join(',');
    str2 = arr2.join(',');
    if (arr1.length != arr2.length)
    {
        return false;
    }

    if (str1 != str2)
    {
        return false
    }

    return true;
}

/**
 * 
 * @param {type} str
 * @returns {unresolved}
 */
function clean_path(str)
{
    str = clean_str(str);
    parts = str.split(',');
    parts = jQuery.unique(parts);
    str = parts.join();
    return str;
}

/**
 * 
 * @param {type} str
 * @returns {unresolved}
 */
function clean_str(str)
{

    str = str.replace(/^,+/, '');
    str = str.replace(/,+$/, '');
    str = str.replace(/,+/g, ',');
    return str;
}

/**
 * 
 * @param {type} source_div_id
 * @param {type} target_div_id
 * @returns {Array|condarr|String}
 * 
 */
function get_overlay_val(source_div_id, target_div_id)
{

    attribute_type = '';
    if ($("#" + source_div_id).attr('method') == 'get_ifelse')
    {
        attribute_type = 'condtionvalues';
    }
    else
    {
        attribute_type = 'nodepath';
    }

    node_path = condtionvalues = $("#" + source_div_id).attr(attribute_type);
    node_path = clean_path(node_path);
    target_node = $("#" + target_div_id).attr('id') + '_' + $("#" + target_div_id).attr('method');
    nodes_arr = node_path.split(',');
    for (i = 0; i < nodes_arr.length; i++)
    {
        condarr = [];
        condarr = nodes_arr[i].split('&');
        if (condarr[1] == target_node)
        {
            return condarr[0];
        }
    }

    return '';
}

/**
 * 
 * @param {type} isload
 * @returns {undefined}
 */
function makeloop(isload)
{
    //when connection established @todo: upgradation required
    //jsPlumb.bind("jsPlumbConnection", 
    jsPlumb.bind("connection",
            function (e)
            {
                srcmethod = $("#" + e.sourceId).attr('method');

                if (srcmethod == 'get_ifelse')
                {
                    if (isload != 'load')
                    {
                        $("#ifelse_popup_div").dialog({
                            bgiframe: true,
                            modal: true,
                            width: 500,
                            height: 230,
                            title: 'Label',
                            buttons: {
                                'Cancel': function ()
                                {
                                    jsPlumb.detach(e);
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    label_error = 0;
                                    is_else = false;
                                    if ($('#assign_label_else_checkbox').is(':checked'))
                                    {
                                        is_else = true;
                                        else_str = $("#" + e.sourceId).attr('condtionvalues');
                                        else_str = clean_str(else_str);
                                        //parts = else_str.split(',');
                                        if (else_str.indexOf("else&") >= 0)
                                        {
                                            bootbox.alert('ELSE is already added, Only single ELSE is allowed.');
                                            label_error = 1;
                                            jsPlumb.detach(e);
                                        }


                                    }

                                    if ($('#ifelse_assign_label').val() == '' && is_else == 'false')
                                    {
                                        bootbox.alert('All fields are required, Please fill all fields.');
                                        label_error = 1;
                                        jsPlumb.detach(e);
                                    }
                                    else
                                    {

                                        labelval = $('#ifelse_assign_label').val();
                                        labelvalarr = labelval.split('=');
                                        newlabel = $('#ifelse_assign_label').val() + $('#assign_label_operator').val() + $('#assign_label_value').val();
                                        if (is_else)
                                        {
                                            newlabel = 'else';
                                        }


                                        //if(labelvalarr.length==2 && labelvalarr[1]!= '')
                                        if (($('#ifelse_assign_label').val() != '' && $('#assign_label_operator').val() != '' && $('#assign_label_value').val() != '') || is_else)
                                        {
                                            jsPlumb.select(e).addOverlay(["Label", {
                                                    location: 0.45,
                                                    id: "label",
                                                    cssClass: "aLabel",
                                                    label: newlabel
                                                }]);
                                        }
                                        else
                                        {

                                            bootbox.alert('All fields are required, Please fill all fields.');
                                            label_error = 1;
                                            jsPlumb.detach(e);
                                        }



                                    }

                                    if (label_error == 0)
                                    {
                                        condtionvalues = '';
                                        condtionvalues = $("#" + e.sourceId).attr('condtionvalues');
                                        if (condtionvalues != undefined)
                                        {
                                            context = $("#" + e.targetId).attr('id') + '_' + $("#" + e.targetId).attr('method');
                                            condtionvalues = condtionvalues + ',' + newlabel + '&' + context;
                                        }
                                        else
                                        {
                                            context = $("#" + e.targetId).attr('id') + '_' + $("#" + e.targetId).attr('method');
                                            condtionvalues = newlabel + '&' + context;
                                        }

                                        condtionvalues = clean_path(condtionvalues);
                                        $("#" + e.sourceId).attr('condtionvalues', condtionvalues);
                                    }

                                    $('#assign_label_else_checkbox').attr('checked', false);
                                    $('#ifelse_assign_label').val('');
                                    $('#assign_label_operator').val('');
                                    $('#assign_label_value').val('');
                                    $('.assign_label_tr').show();
                                    // $("#" + $(elem).attr("id")).attr("announce_path", $('#announce_info_path').val());
                                    $(this).dialog('close');
                                }
                            }
                        });
                    }


                }

                if (srcmethod == 'user_input')
                {
                    if (isload != 'load')
                    {
                        // alert('without load');
                        $("#assign_label_div").dialog({
                            bgiframe: true,
                            modal: true,
                            width: 500,
                            height: 230,
                            title: 'Label',
                            buttons:
                                    {
                                        'Cancel': function ()
                                        {
                                            jsPlumb.detach(e);
                                            $(this).dialog('close');
                                        },
                                        'Save': function ()
                                        {


                                            label_error = 0;
                                            if ($('#assign_label').val() == '')
                                            {
                                                bootbox.alert('Please give lable to connection,otherwise connection can not be made');
                                                label_error = 1;
                                                jsPlumb.detach(e);
                                            }
                                            else
                                            {
                                                // alert();
                                                labelvalinput = $('#assign_label').val();
                                                is_valid_input = false;
                                                in_valid_input_msg = "Format of connection label not correct,Please lable connection with only number like 1,2 or i, *, # \n";
                                                in_valid_input_msg += "For input *, # 'Max no of digits expected should' be 1 ";
                                                if ((/^\d+$/.test(labelvalinput)) || labelvalinput == 'i')
                                                {
                                                    is_valid_input = true;
                                                }
                                                else
                                                if (labelvalinput == '*' || labelvalinput == '#')
                                                {

                                                    if ($("#" + e.sourceId).attr('max_digits') == '1')
                                                    {
                                                        is_valid_input = true;
                                                    }

                                                }

                                                if (is_valid_input)
                                                {
                                                    jsPlumb.select(e).addOverlay(["Label", {
                                                            location: 0.45,
                                                            id: "label",
                                                            cssClass: "aLabel",
                                                            label: $('#assign_label').val()
                                                        }]);
                                                }
                                                else
                                                {
                                                    bootbox.alert(in_valid_input_msg);
                                                    jsPlumb.detach(e);
                                                    label_error = 1;
                                                }

                                            }

                                            if (label_error == 0)
                                            {
                                                condtionvalues = '';
                                                condtionvalues = $("#" + e.sourceId).attr('nodepath');
                                                if (condtionvalues != undefined)
                                                {
                                                    //alert(condtionvalues);
                                                    context = $("#" + e.targetId).attr('id') + '_' + $("#" + e.targetId).attr('method');
                                                    condtionvalues = condtionvalues + ',' + $('#assign_label').val() + '&' + context;
                                                }
                                                else
                                                {
                                                    context = $("#" + e.targetId).attr('id') + '_' + $("#" + e.targetId).attr('method');
                                                    condtionvalues = $('#assign_label').val() + '&' + context;
                                                }

                                                condtionvalues = clean_path(condtionvalues);
                                                $("#" + e.sourceId).attr('nodepath', condtionvalues);
                                            }

                                            $('#assign_label').val('');
                                            $(this).dialog('close');
                                        }
                                    }
                        });
                    }

                }


            });
}

$(".ivr-icon").tooltip({
    position: {my: "center top+3", at: "center bottom"}
});

var x = null;
var counter = 0;

//Make element draggable
$(".drag").draggable({
    helper: 'clone',
    cursor: 'move',
    revert: true
});


$("#frame").droppable({
    accept: '.drag',
    activeClass: "drop-area",
    drop: function (e, ui)
    {

        if ($(ui.draggable)[0].id != "")
        {

            counter++;
            x = ui.helper.clone();
            var isGrp = false;
            var grpId = "";
            ui.helper.remove();

            if ($(x).attr('method') == 'make_group')
            {
                grpId = "div" + counter;
                x = groupTemplate.replace(/<grp_id>/g, grpId);
                x = $(x);
                isGrp = true;

            }
            else
            {
                $(x).attr("id", "div" + counter);
                $(x).removeClass('ivr-icons-wrap-tb');
                $(x).addClass('ivr-icons-wrap');
            }


            $(x).addClass("dragged");

            var dropPositionX = event.pageX - $(this).offset().left;
            var dropPositionY = event.pageY - $(this).offset().top;
            var dragItemOffsetX = event.offsetX;
            var dragItemOffsetY = event.offsetY;
            var dragItemPositionX = dropPositionX - dragItemOffsetX;
            var dragItemPositionY = dropPositionY - dragItemOffsetY;

            $(x).css("top", dragItemPositionY);
            $(x).css("left", dragItemPositionX);

            $(x).removeClass("drag");
            x.appendTo('#frame');


            if (isGrp)
            {
                jsPlumb.addGroup({
                    el: document.getElementById(grpId),
                    id: $(x).attr("id"),
                    orphan: true,
                    anchor: "Continuous",
                    endpoint: ["Dot", {radius: 3}],
                    dropOptions: {
                        accept: ".dragged"
                    }
                });

                $("#" + grpId).resizable({
                    aspectRatio: false
                });
            }
            else
            {
                curdivlblclass = "#" + $(x).attr('id') + " .ivr-icon-lable";
                divtxt = $(curdivlblclass).text();

                switch (divtxt)
                {
                    case "Answer":
                        $("#answer_div").draggable("option", "disabled", true);
                        break;

                    case "Start":
                        $("#start_div").draggable("option", "disabled", true);
                        break;

                    case 'Hang Up':
                        $("#hangup_div").draggable("option", "disabled", true);
                        break;
                }

                $(curdivlblclass).removeClass("no-ivr-icon-lable");

                var divId = "div" + counter;

                jsPlumb.draggable(divId);
                jsPlumb.addEndpoint(divId, sourceEndpoint, {anchor: [0.5, 1, 0, 1, 0, -15], uuid: "ep_" + divId + "_waq"});

                delObjc(x, divtxt);
                makeloop('');
                getPopupDiv(x, divtxt);
            }
        }
    }
});

/**
 * 
 * @param {type} elem
 * @param {type} divtxt
 * @returns {undefined}
 */
function getPopupDiv(elem, divtxt)
{
    //assign_varibale_div
    switch (divtxt)
    {
        case 'Answer':
            break;
        case 'Hang Up':
            break;

        case 'Dial':
            elem.bind("dblclick", function ()
            {


                promptval = $("#" + $(elem).attr("id")).attr('dial_dial_string');

                if (promptval == undefined)
                {
                    promptval = "";
                }
                $('#dial_dial_string').val(promptval);
                // alert($('#announce_info_path').val())
                $("#getdial_popup").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Dial',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    $("#" + $(elem).attr("id")).attr("dial_dial_string", $('#dial_dial_string').val());
                                    $(this).dialog('close');

                                }
                            }
                });
            });
            break;

        case 'Announce':
            elem.bind("dblclick", function ()
            {


                promptval = $("#" + $(elem).attr("id")).attr('announce_path');
                promptparamval = $("#" + $(elem).attr("id")).attr('prompt_param');

                if (promptval == undefined)
                {
                    promptval = "";
                }
                $('#announce_info_path').val(promptval);
                $('#prompt_param').val(promptparamval);
                // alert($('#announce_info_path').val())
                $("#announce_info").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Announce',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    $("#" + $(elem).attr("id")).attr("announce_path", $('#announce_info_path').val());
                                    $("#" + $(elem).attr("id")).attr("prompt_param", $('#prompt_param').val());
                                    $(this).dialog('close');

                                }
                            }
                });
            });
            break;
        case 'Watch':
            elem.bind("dblclick", function ()
            {

                //alert($(elem).attr("id")+"_"+$(elem).attr("method"));

                //watch_prompt_param
                watchpromptval = $("#" + $(elem).attr("id")).attr('watch_prompt_param');
                // promptparamval=$("#" + $(elem).attr("id")).attr('prompt_param');

                if (watchpromptval == undefined)
                {
                    promptval = "";
                }
                $('#watch_prompt_param').val(watchpromptval);
                $("#watch_info").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Announce',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    $("#" + $(elem).attr("id")).attr("watch_prompt_param", $('#watch_prompt_param').val());
                                    $(this).dialog('close');

                                }
                            },
                    open: function(event, ui) {

                        if($('.ui-dialog-buttonpane').has('.modal_footer').length > 0) {
                            $('.ui-dialog-buttonpane').find('span.modal_footer').html($(elem).attr("id")+"_"+$(elem).attr("method"));
                        } else {
                            $('.ui-dialog-buttonpane').append('<span class="modal_footer" style="color:grey;">' + $(elem).attr("id") + "_" + $(elem).attr("method") + '</span>');
                        }
                    }
                });
            });
            break;
        case 'Set Variable':
            elem.bind("dblclick", function ()
            {

                currelement = $(elem).attr("id") + "_class";
                promptval = $("#" + $(elem).attr("id")).attr('var_name');
                //alert(promptval);
                if (promptval != undefined)
                {
                    varnameclassremove = ".varname_" + currelement;
                    varvalueclassremove = ".varvalue_" + currelement;
                    $('#myTable  .newtr').remove();

                    // $(varnameclassremove).remove();
                    // $(varvalueclassremove).remove();
                    promptvalarr = promptval.split(',');
                    total_var = ((promptvalarr.length) - 1);
                    //alert(total_var);

                    for (i = 0; i < total_var; i = i + 2)
                    {
                        //curdiv=i+1;
                        addMore(promptvalarr[i + 1]);
                        curdiv = promptvalarr[i].split('-');
                        //alert(curdiv);
                        $("#varname" + curdiv[1]).val(curdiv[0]);

                    }




                }
                if (promptval == undefined)
                {
                    $('#myTable  .newtr').remove();
                }
                $('#assign_var').val(promptval);


                $("#assign_varibale_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Assign Variable',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    //class=""
                                    var numItems = $('.varname_' + currelement).length;
                                    //alert(numItems);
                                    assign_var = '';
                                    for (i = 1; i <= numItems; i++)
                                    {
                                        assign_var = assign_var + $("#varname" + i).val() + '-' + i + ',' + $("#varvalue" + i).val() + ',';
                                    }

                                    $("#" + $(elem).attr("id")).attr("var_name", assign_var);
                                    $(this).dialog('close');
                                }
                            }
                });

            });
            break;

        case 'User Input':
            elem.bind("dblclick", function ()
            {
                prompt_path_user_input = $("#" + $(elem).attr("id")).attr('prompt_path_user_input');
                wrong_entry_file = $("#" + $(elem).attr("id")).attr("wrong_entry_file");
                min_digits = $("#" + $(elem).attr("id")).attr("min_digits");
                max_digits = $("#" + $(elem).attr("id")).attr("max_digits");
                expected_digits = $("#" + $(elem).attr("id")).attr("expected_digits");
                retries = $("#" + $(elem).attr("id")).attr("retries");
                retry_timeout = $("#" + $(elem).attr("id")).attr("retry_timeout");
                input_var = $("#" + $(elem).attr("id")).attr("input_var");

                if (prompt_path_user_input != undefined)
                {
                    $('#prompt_path_user_input').val(prompt_path_user_input);
                }

                if (wrong_entry_file != undefined)
                {
                    $('#wrong_entry_file').val(wrong_entry_file);
                }
                if (min_digits != undefined)
                {
                    $('#min_digits').val(min_digits);
                }
                else
                {
                    $('#min_digits').val('');
                }
                if (max_digits != undefined)
                {
                    $('#max_digits').val(max_digits);
                }
                else
                {

                    $('#max_digits').val('');
                }
                if (expected_digits != undefined)
                {
                    $('#expected_digits').val(expected_digits);
                }
                else
                {
                    $('#expected_digits').val('');

                }
                if (retries != undefined)
                {
                    $('#retries').val(retries);
                }
                else
                {
                    $('#retries').val('');
                }
                if (retry_timeout != undefined)
                {
                    $('#retry_timeout').val(retry_timeout);
                }
                else
                {
                    $('#retry_timeout').val('');
                }
                if (input_var != undefined)
                {
                    $('#input_var').val(input_var);
                }
                else
                {
                    $('#input_var').val(input_var);
                }
                $("#user_input_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Assign Variable',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {

                                    $("#" + $(elem).attr("id")).attr("prompt_path_user_input", $('#prompt_path_user_input').val());
                                    $("#" + $(elem).attr("id")).attr("wrong_entry_file", $('#wrong_entry_file').val());
                                    $("#" + $(elem).attr("id")).attr("min_digits", $('#min_digits').val());
                                    $("#" + $(elem).attr("id")).attr("max_digits", $('#max_digits').val());
                                    $("#" + $(elem).attr("id")).attr("expected_digits", $('#expected_digits').val());
                                    $("#" + $(elem).attr("id")).attr("retries", $('#retries').val());
                                    $("#" + $(elem).attr("id")).attr("retry_timeout", $('#retry_timeout').val());
                                    $("#" + $(elem).attr("id")).attr("input_var", $('#input_var').val());
                                    $(this).dialog('close');

                                }
                            }
                });

            });
            break;
        case 'Context':
            elem.bind("dblclick", function ()
            {
                promptval = $("#" + $(elem).attr("id")).attr('context_path');
                context_exten = $("#" + $(elem).attr("id")).attr('context_exten');
                context_priority = $("#" + $(elem).attr("id")).attr('context_priority');


                if (promptval == undefined)
                {
                    promptval = "";
                }

                $('#context_path').val(promptval);
                $('#context_exten').val(context_exten);
                $('#context_priority').val(context_priority);

                $("#context_info").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Announce',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    $("#" + $(elem).attr("id")).attr("context_path", $('#context_path').val());
                                    $("#" + $(elem).attr("id")).attr("context_exten", $('#context_exten').val());
                                    $("#" + $(elem).attr("id")).attr("context_priority", $('#context_priority').val());

                                    $(this).dialog('close');

                                }
                            }
                });
            });
            break;
        case 'Local Context':
            elem.bind("dblclick", function ()
            {

                //alert();
                promptval = $("#" + $(elem).attr("id")).attr('local_context_name');
                //  alert(promptval);

                if (promptval == undefined)
                {
                    promptval = "";
                }
                $('#local_context_name').val(promptval);
                // alert($('#announce_info_path').val())
                $("#get_local_context_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Announce',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    $("#" + $(elem).attr("id")).attr("local_context_name", $('#local_context_name').val());
                                    $(this).dialog('close');

                                }
                            }
                });
            });
            break;

        case 'Set Header':
            elem.bind("dblclick", function ()
            {


                set_header_varname = $("#" + $(elem).attr("id")).attr('set_header_varname');

                if (set_header_varname == undefined)
                {
                    set_header_varname = "";
                }

                $('#set_header_var').val(set_header_varname);

                set_header_varvalue = $("#" + $(elem).attr("id")).attr('set_header_varvalue');

                if (set_header_varvalue == undefined)
                {
                    set_header_varvalue = "";
                }

                $('#set_header_var_val').val(set_header_varvalue);

                // alert($('#announce_info_path').val())
                $("#set_header_popup_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Set Header',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    $("#" + $(elem).attr("id")).attr("set_header_varname", $('#set_header_var').val());
                                    $("#" + $(elem).attr("id")).attr("set_header_varvalue", $('#set_header_var_val').val());
                                    $(this).dialog('close');

                                }
                            }
                });
            });
            break;
        case 'Agi':
            elem.bind("dblclick", function ()
            {


                total_agi_input = $("#" + $(elem).attr("id")).attr('total_agi_input');
                //alert(total_agi_input);
                if (total_agi_input == undefined)
                {
                    total_agi_input = "";
                }
                else
                {
                    //alert($(elem).attr('agi_file'));
                    getAgiParam($(elem).attr('agi_file'));
                    $("#agi_files").val($(elem).attr('agi_file'));

                    //alert(total_agi_input)
                    for (agiinput = 1; agiinput <= total_agi_input; agiinput++)
                    {
                        $("#param_" + agiinput).val($(elem).attr("agi_param" + agiinput));
                    }


                }

                // alert($('#announce_info_path').val())
                $("#set_agi_popup_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Set Header',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    agi_param = 1;
                                    total_agi_param = $('.agi_param_class').length;
                                    $("#" + $(elem).attr("id")).attr("agi_file", $("#agi_files").val());
                                    $('.agi_param_class').each(function ()
                                    {
                                        $("#" + $(elem).attr("id")).attr("agi_param" + agi_param, $(this).val());
                                        agi_param++;
                                    });
                                    $("#" + $(elem).attr("id")).attr("total_agi_input", total_agi_param);
                                    $(this).dialog('close');

                                }
                            }
                });
            });
            break;
        case 'Voicemail':
            elem.bind("dblclick", function ()
            {


                voicemail_path = $("#" + $(elem).attr("id")).attr('voicemail_path');
                voicemail_field = $("#" + $(elem).attr("id")).attr('voicemail_field');
                voicemail_files = $("#" + $(elem).attr("id")).attr('voicemail_files');


                if (voicemail_path != undefined)
                {
                    $('#voicemail_path').val(voicemail_path);
                }
                if (voicemail_field != undefined)
                {
                    $('#voicemail_field').val(voicemail_field);
                }
                if (voicemail_files != undefined)
                {
                    $('#voicemail_files').val(voicemail_files);

                }

                // alert($('#announce_info_path').val())
                $("#set_voicemail_popup_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Set Header',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    //alert($("#voicemail_files").val());
                                    $("#" + $(elem).attr("id")).attr("voicemail_path", $("#voicemail_path").val());
                                    $("#" + $(elem).attr("id")).attr("voicemail_field", $("#voicemail_field").val());
                                    $("#" + $(elem).attr("id")).attr("voicemail_files", $("#voicemail_files").val());
                                    $(this).dialog('close');


                                }
                            }
                });
            });
            break;
        case 'SayDigit':
            elem.bind("dblclick", function ()
            {


                saydigits_lang = $("#" + $(elem).attr("id")).attr('saydigits_lang');
                saydigits_digit = $("#" + $(elem).attr("id")).attr('saydigits_digit');


                if (saydigits_lang != undefined)
                {
                    $('#saydigits_lang').val(saydigits_lang);
                }
                if (saydigits_digit != undefined)
                {
                    $('#saydigits_digit').val(saydigits_digit);
                }


                // alert($('#announce_info_path').val())
                $("#saydigits_popup_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Set Header',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    //alert($("#voicemail_files").val());
                                    $("#" + $(elem).attr("id")).attr("saydigits_lang", $("#saydigits_lang").val());
                                    $("#" + $(elem).attr("id")).attr("saydigits_digit", $("#saydigits_digit").val());
                                    $(this).dialog('close');


                                }
                            }
                });
            });
            break;
        case 'GetData':
            elem.bind("dblclick", function ()
            {
                getdata_prompt_path = $("#" + $(elem).attr("id")).attr('getdata_prompt_path');
                getdata_wrong_entry_file = $("#" + $(elem).attr("id")).attr("getdata_wrong_entry_file");
                getdata_min_digits = $("#" + $(elem).attr("id")).attr("getdata_min_digits");
                getdata_max_digits = $("#" + $(elem).attr("id")).attr("getdata_max_digits");
                getdata_expected_digits = $("#" + $(elem).attr("id")).attr("getdata_expected_digits");
                getdata_retries = $("#" + $(elem).attr("id")).attr("getdata_retries");
                getdata_retry_timeout = $("#" + $(elem).attr("id")).attr("getdata_retry_timeout");
                getdata_input_var = $("#" + $(elem).attr("id")).attr("getdata_input_var");

                if (getdata_prompt_path != undefined)
                {
                    $('#getdata_prompt_path').val(getdata_prompt_path);
                }

                if (getdata_wrong_entry_file != undefined)
                {
                    $('#getdata_wrong_entry_file').val(getdata_wrong_entry_file);
                }
                if (getdata_min_digits != undefined)
                {
                    $('#getdata_min_digits').val(getdata_min_digits);
                }
                else
                {
                    $('#getdata_min_digits').val('');
                }
                if (getdata_max_digits != undefined)
                {
                    $('#getdata_max_digits').val(getdata_max_digits);
                }
                else
                {

                    $('#getdata_max_digits').val('');
                }
                if (getdata_expected_digits != undefined)
                {
                    $('#getdata_expected_digits').val(getdata_expected_digits);
                }
                else
                {
                    $('#getdata_expected_digits').val('');

                }
                if (getdata_retries != undefined)
                {
                    $('#getdata_retries').val(getdata_retries);
                }
                else
                {
                    $('#getdata_retries').val('');
                }
                if (getdata_retry_timeout != undefined)
                {
                    $('#getdata_retry_timeout').val(getdata_retry_timeout);
                }
                else
                {
                    $('#getdata_retry_timeout').val('');
                }
                if (getdata_input_var != undefined)
                {
                    $('#getdata_input_var').val(getdata_input_var);
                }
                else
                {
                    $('#getdata_input_var').val(getdata_input_var);
                }

                $("#getdata_div_form").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Assign Variable',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {

                                    $("#" + $(elem).attr("id")).attr("getdata_prompt_path", $('#getdata_prompt_path').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_wrong_entry_file", $('#getdata_wrong_entry_file').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_min_digits", $('#getdata_min_digits').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_max_digits", $('#getdata_max_digits').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_expected_digits", $('#getdata_expected_digits').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_retries", $('#getdata_retries').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_retry_timeout", $('#getdata_retry_timeout').val());
                                    $("#" + $(elem).attr("id")).attr("getdata_input_var", $('#getdata_input_var').val());
                                    $(this).dialog('close');

                                }
                            }
                });

            });
            break;

        case 'Set Language':
            elem.bind("dblclick", function ()
            {
                lang = $("#" + $(elem).attr("id")).attr('set_lang');

                if (lang != undefined)
                {
                    $('#set_lang').val(lang);
                }
                // alert($('#announce_info_path').val())
                $("#set_lang_popup_div").dialog({
                    bgiframe: true,
                    modal: true,
                    width: 500,
                    height: 230,
                    title: 'Set Header',
                    buttons:
                            {
                                'Cancel': function ()
                                {
                                    $(this).dialog('close');
                                },
                                'Save': function ()
                                {
                                    //alert($("#voicemail_files").val());
                                    $("#" + $(elem).attr("id")).attr("set_lang", $("#set_lang").val());
                                    $(this).dialog('close');


                                }
                            }
                });
            });
            break;

    }

}

jsPlumb.bind("click",
        function (conn)
        {
            bootbox.confirm("Are you sure to delete this connection?",
                    function (result)
                    {
                        if (result)
                        {


                            var source1 = conn.sourceId;
                            var target1 = conn.targetId;

                            srcmethod = $("#" + conn.sourceId).attr('method');
                            destmethod = $("#" + conn.targetId).attr('method');
                            curstr = $("#" + conn.sourceId).attr('condtionvalues');

                            //user_input
                            if (srcmethod == 'get_ifelse')
                            {
                                var label = conn.getOverlay("label");
                                var lbl = label.getLabel();
                                context = $("#" + conn.targetId).attr('id') + '_' + $("#" + conn.targetId).attr('method');
                                strfind = lbl + '&' + context;
                                curstr1 = curstr.replace(strfind, '');
                                curstr1 = clean_path(curstr1);
                                $("#" + conn.sourceId).attr('condtionvalues', curstr1);


                            }
                            if (srcmethod == 'user_input')
                            {
                                // alert('here');
                                var label = conn.getOverlay("label");
                                var lbl = label.getLabel();
                                var oldnodepath = $("#" + conn.sourceId).attr('nodepath');
                                var oldnodepatharr = oldnodepath.split(',');
                                var total_len = (oldnodepatharr.length) - 1;
                                var nodestrfind = lbl + '&' + target1 + '_' + destmethod;
                                var nodestrepl = '';
                                //alert(oldnodepath);
                                var nodepathloc = jQuery.inArray(nodestrfind, oldnodepatharr);
                                if (total_len == nodepathloc)
                                {
                                    //alert(total_len);
                                    if (total_len == 0)
                                    {
                                        nodestrepl = lbl + '&' + target1 + '_' + destmethod;
                                    }
                                    else
                                    {
                                        nodestrepl = ',' + lbl + '&' + target1 + '_' + destmethod;
                                    }

                                }
                                else
                                {
                                    //alert('in else');
                                    nodestrepl = lbl + '&' + target1 + '_' + destmethod + ',';
                                }
                                //alert(nodestrepl);
                                var newnodepath = oldnodepath.replace(nodestrepl, '');
                                $("#" + conn.sourceId).attr('nodepath', newnodepath);

                            }

                            jsPlumb.deleteConnection(conn);
                        }
                    }
            );


        });

function showvardiv(divval)
{

    curdivval = divval;

    if (curdivval == 'custom')
    {
        $('.system_div_class').hide();
        $('.custom_div_class').show();
    }
    if (curdivval == 'system')
    {
        $('.custom_div_class').hide();
        $('.system_div_class').show();
    }



}

function getAgiParam(agiId)
{
    $.get(baseURL + '/ivrs/get_agi_params/' + agiId,
            function (params)
            {
                $('#agi_param_div').html("");
                html = "<table>";
                cnt = 0;

                for (var param in params)
                {
                    param = params[param];
                    html += "<tr>";
                    html += "<td>" + param.param_name + "</td>";
                    html += "<td><input class='agi_param_class' type='text' name='" + param.param_name + "' id='param_" + cnt + "'></td>";
                    html += "<td>" + param.param_desc + "</td>";
                    html += "</tr>";

                    cnt++;
                }

                html += "</table>";

                $('#agi_param_div').html(html);
            });
}


jsPlumb.bind("ready",
        function ()
        {
            jsPlumb.setContainer('frame');
            jsPlumb.importDefaults({

                DragOptions: {cursor: 'pointer', zIndex: 2000},
                ConnectionOverlays: [
                    ["Arrow", {
                            location: 0.5,
                            visible: true,
                            width: 11,
                            length: 11,
                            id: "ARROW",

                        }]
                ],
            });


            var basicType = {
                connector: "StateMachine",
                paintStyle: {stroke: "transparent", strokeWidth: 4},
                hoverPaintStyle: {stroke: "blue"},
                overlays: [
                    "Arrow"
                ]
            };
            jsPlumb.registerConnectionType("basic", basicType);

            loadivrChart();
            $(".group-container").resizable({
                aspectRatio: false
            });

            jsPlumb.on(document.getElementById('frame'), "click", ".node-collapse", function ()
            {
                var g = this.parentNode.getAttribute("group"), collapsed = jsPlumb.hasClass(this.parentNode, "collapsed");

                jsPlumb[collapsed ? "removeClass" : "addClass"](this.parentNode, "collapsed");
                jsPlumb[collapsed ? "expandGroup" : "collapseGroup"](g);
            });

            jsPlumb.on(document.getElementById('frame'), "click", ".del", function ()
            {
                var g = this.parentNode.getAttribute("group");
                jsPlumb.removeGroup(g, this.getAttribute("delete-all") != null);

            });

        });



