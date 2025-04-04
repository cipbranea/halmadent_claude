$(document).ready(function(){	
	
	eventData = new Array();
		
	$("#eventStart, #eventEnd, #efectivStart, #efectivEnd").datetimepicker({
		dateFormat: 'dd.mm.yy',
		timeFormat: 'HH:mm',
		hourGrid: 4,
		minuteGrid: 15,
		hourMin: 8,
		hourMax: 22,
		showOn: 'focus',
		stepMinute: 15,
		currentText: 'Acum',
		closeText: 'Select',
    });	
	
	loadGridEventLucrare();
	loadGridExecLucrare();
	
});	

	
function loadGridEventLucrare() {	
	$("#gridEventLucrare").flexigrid({
		url: req + 'LoadGridEventLucrare',
		dataType: 'json',
		colModel : [				
			{display: 'eventId', name : 'eventId', unit:'px', width : 50, sortable : true, align: 'left', hide:true},	
			{display: 'eventStart', name : 'eventStart_h', width : 100, sortable : true, align: 'left', hide:true},
			{display: 'eventEnd', name : 'eventEnd_h', width : 100, sortable : true, align: 'left', hide:true},
			{display: 'Data', name : 'eventStart', width : 80, sortable : true, align: 'left', hide:false},
			{display: 'Programat', name : 'programat', width : 80, sortable : false, align: 'left', hide:false},
			{display: 'efectivStart', name : 'efectivStart', width : 80, sortable : true, align: 'left', hide:true},
			{display: 'efectivEnd', name : 'efectivEnd', width : 80, sortable : true, align: 'left', hide:true},
			{display: 'Efectiv', name : 'efectiv', width : 80, sortable : false, align: 'left', hide:false},
			{display: 'Ore', name : 'ore', width : 50, sortable : false, align: 'left', hide:false},
			{display: 'eventUser', name : 'eventUser', width : 30, sortable : true, align: 'left', hide:true},
			{display: 'Angajati', name : 'angajati', width : 300, sortable : true, align: 'left'},
			{display: 'Angajati', name : 'angajatid', width : 300, sortable : true, align: 'left', hide:true},			
			],		
		sortname: "eventStart",
		sortorder: "asc",
		usepager: true,
		useRp: true,
		rp: 50,		
		singleSelect: true,
		showTableToggleBtn: true,
		showToggleBtn: false,
		nowrap: false,	
		onSubmit: function(){ 
			$('#gridEventLucrare').flexOptions({params: [ 
              	{name:'lucrareid', value: $("#lucrareid").val()},
	        ]}); 
	        return true; 
	    },
		onSuccess: function (g, data, p) {
			$('#gridExecLucrare, #gridExecLucrare1').flexAddData(data).trigger("reloadGrid");
	    }
	})
	$('#gridEventLucrare').flexReload();
}

$('#gridEventLucrare').click(function(event){
	$("#tehnicieni").multiselect("uncheckAll");
	resetFormEvent();
	$('.trSelected', this).each( function(){    		
		$("#eventId").val( $('td[abbr="eventId"] >div', this).text().trim() );
		$("#eventUser").val( $('td[abbr="eventUser"] >div', this).text().trim() ).change();
		$("#eventStart").val( $('td[abbr="eventStart_h"] >div', this).text().trim() );
		$("#eventEnd").val( $('td[abbr="eventEnd_h"] >div', this).text().trim() );	
		$("#efectivStart").val( $('td[abbr="efectivStart"] >div', this).text().trim() );
		$("#efectivEnd").val( $('td[abbr="efectivEnd"] >div', this).text().trim() );
    	//showTehnicieni( $('td[abbr="angajatid"] >div', this).text().trim() );		
	})
});


$('#LucrareEventForm_add').click(function(){
	resetFormEvent();
	angajatid.length = 0;
	$("#tehnicieni").multiselect("uncheckAll");
})


$('#LucrareEventForm_save').click(function(){	
	if ($('#lucrareid').val())	{				
		var Form = $("#LucrareEventForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveEventLucrare',
	        data: Form.serialize()+"&lucrareid="+$('#lucrareid').val()+"&clientid="+$('#clientid').val()+"&adresaid="+$('#adresaid').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridEventLucrare').flexReload();
	        		$("#eventId").val(obj.eventId);
	        	}
	        }
	    }); 
	}
	else {
		alert('Nu aveti nici o programare selectata sau salvata.');
	}
})

$('#LucrareEventForm_delete').click(function(){
	if ($('#eventId').val())	{
		if(confirm('Doriti stergerea acestei inregistrari?')){
			var Form = $("#LucrareEventForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'deleteEventLucrare',
		        data: Form.serialize(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridEventLucrare').flexReload();
		        		resetFormEvent();
		        	}
		        }
		    }); 
		}
	}
	else {
		alert('Nu aveti nici o inregistrare selectata.');
	}
})

function resetFormEvent(){
	$("#LucrareEventForm").get(0).reset();
	$("#LucrareEventForm").find('.check-error').removeClass('check-error');
	$("#LucrareEventForm").find('.error').removeClass('error');
}

//executie lucrare

function loadGridExecLucrare() {	
	$("#gridExecLucrare, #gridExecLucrare1").flexigrid({
		dataType: 'json',
		colModel : [				
			{display: 'eventId', name : 'eventId', unit:'px', width : 50, sortable : true, align: 'left', hide:true},				
			{display: 'Data', name : 'eventStart', width : 80, sortable : true, align: 'left', hide:false},
			{display: 'Programat', name : 'programat', width : 80, sortable : false, align: 'left', hide:true},
			{display: 'Efectiv', name : 'efectiv', width : 80, sortable : true, align: 'left', hide:true},
			{display: 'Ore', name : 'ore', width : 50, sortable : false, align: 'left', hide:true},
			{display: 'eventUser', name : 'eventUser', width : 30, sortable : true, align: 'left', hide:true},
			{display: 'Angajati', name : 'angajati', width : 300, sortable : false, align: 'left'},			
			],		
		sortname: "eventStart",
		sortorder: "asc",
		usepager: false,
		useRp: false,
		rp: 50,	
		height: 150,
		singleSelect: true,
		showTableToggleBtn: true,
		showToggleBtn: false,
		nowrap: false,
		onSuccess: function (g, data, p) {
			$('#gridExecLucrare tr').each( function(){
	    		efectiv = $('td[abbr="efectiv"] >div', this).text().trim();
	    		if (efectiv == 0){
		    		$(this).closest('tr').removeClass('erow').addClass('hidden');
	    		}
	    	});
			
	    }
	});
	$("#gridExecLucrare, #gridExecLucrare1").flexReload();
}

$('#gridExecLucrare').click(function(event){
	$('.trSelected', this).each( function(){    		
		$("#exec_eventId").val( $('td[abbr="eventId"] >div', this).text().trim() );
		$("#exec_eventUser").val( $('td[abbr="eventUser"] >div', this).text().trim() ).change();
		$("#exec_data").val( $('td[abbr="eventStart"] >div', this).text().trim() );		
	})
});
	