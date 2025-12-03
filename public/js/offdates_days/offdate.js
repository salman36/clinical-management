	function setUpAjax()
	{
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});	
	}
	//_____________________________________________________________________________________________________________________________________________

	function actionStatus(id, status){
		setUpAjax();
		params	=	"id=" + id + "&status=" + status;
		
		$.ajax({
			type: 		"POST",
			url: 		statusControllerPath ,
			data: 		params,
			dataType: 	'json',

			success: function (resp) {
				
				if(resp	==	"done" && status == "Y"){
					$('#div_' + id).html("<a title='Enabled' href='javascript:;' onclick='actionStatus("+ id + ",\"N\")'><span class=\"fa fa-circle text-success\" aria-hidden=\"true\"></span></a>");
				}
				else if(resp	==	"done" && status == "N")
				{
					$('#div_' + id).html("<a title='Disabled' href='javascript:;' onclick='actionStatus("+ id + ",\"Y\")'><span class=\"fa fa-circle text-danger\" aria-hidden=\"true\"></span></a>");
				}
			}});		
	}
	//_____________________________________________________________________________________________________________________________________________

	function showClientCampaign(campid, skillid)
	{
		const level	=	$('#level').val();
		
		if(level == "client" )
		{
			$("#div_campaign").hide();
			$("#div_skill").hide();
		}

		else if(level=="skill")
		{
			$("#div_campaign").show();
			$("#div_skill").show();
			
			if(typeof(campid) != 'undefined' && campid != null)
			{
				getCampaigns(campid);
			}
			
			if(typeof(skillid) != 'undefined' && skillid != null)
			{
				showSkill(skillid);
			}			
			
		}
		else
		{
			$("#div_campaign").show();
			$("#div_skill").hide();
			
			if(typeof(campid) != 'undefined' && campid != null)
			{
				getCampaigns(campid);
			}

		}
	}
	//_____________________________________________________________________________________________________________________________________________
	
	function showSkill(skillName)
	{
		const	campaign_id		=	$("#campaign_name").val();

		if(campaign_id != ""){
			$("#skill").html("<option value=''>Loading...</option>");
			
			const level 	=	$("#level").val();
			const params	=	"campaign_id="+ campaign_id;
			
			if(level=="campaign" || level=="skill" || level=="")
			{
				setUpAjax();
				$.ajax({
					type: 		"POST",
					url: 		skillsControllerPath ,
					data: 		params,
					dataType: 	'json',
	
					success: function (skill) {
					
						options		=	"<option value=''>All</option>";
						selected 	= 	"";
						
						for(i = 0; i < skill.length; i++)
						{
							selected	=	skillName == skill[i].name?   'selected= "selected"' : '';
							options += "<option value='" + skill[i].name + "' " + selected + ">" + skill[i].name + "</option>";
						}
						
						if(options=="")
						{
							options	+="<option>No Skill Found</option>"
						}
						
						$("#skill").html(options);
						
				}});
				
			}
		}
	}
	//_____________________________________________________________________________________________________________________________________________
	function getCampaigns(icampID)
    { 
		const level	 		= 	$('#level').val();
        const client_id 	= 	$('#client_id').val();
		
		
			const params	=	"client_id=" + client_id;
			
			if(level	==	"campaign" || level	==	"skill" || level	==	"")
			{
				$("#div_campaign").show();
				$("#campaign_name").html("<option value=''>Loading...</option>");
				
				setUpAjax();
				$.ajax({
					type: "POST",
					url: campaignControllerPath ,
					data: params,
					dataType: 'json',
					success: function (campaigns) {
					
						options 	  	=	"<option value=''>All</option>";
						selected 		=	"";
							
						for(i = 0; i < campaigns.length; i++)
						{
							selected	=	icampID == campaigns[i].id?   'selected= "selected"' : '';
							
							options += "<option value='" + campaigns[i].id + "' " + selected + ">" + campaigns[i].campaign_name + "</option>";
						}
						
						
						if(options == "")
						{
							options = "<option value=''>No Campaign Found</option>";
						}
						
						$("#campaign_name").html(options);
					},
					error: function (data) {
						console.log('Error:', data);
					}});
			}
			else
			{
				$("#div_campaign").hide();
			}
		
	}
	
	//_____________________________________________________________________________________________________________________________________________
	
	function getIvrFiles(selected)
	{
		const client_id	=	$('#client_id').val();
		
		 
			const params	=	"client_id=" + client_id;
			$('#play_file').html("<option>Loading...</option>");
			
			setUpAjax();
			$.ajax({
				type: "POST",
				url: IVRControllerPath ,
				data: params,
				dataType: 'json',
				success: function (files) {
					options			=	"";
					optionsSelect 	= 	'<option value="">Select</option>';
					selected 		= 	"";
					
					for(i = 0; i < files.length; i++)
					{
						options += "<option value='" + files[i].file_path + "' " + selected + ">" + files[i].file_detail + " - " + files[i].file_name + "</option>";
					}
					
					if(options!="")
					{
						options = optionsSelect+options;
					}
					
					if(options == "")
					{
						options = "<option value=''>No File Found</option>";
					}
					
					$("#play_file").html(options);		
					$("#play_file");
				
				},
				error: function (data) {
					console.log('Error:', data);
				}
        	});
		
	}

