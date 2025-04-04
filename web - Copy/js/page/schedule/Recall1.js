var post_data = null;

$(document).ready(function(){	

	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#recallStart").datepicker({dateFormat: 'dd.mm.yy'});	
	$('#recallStart').datepicker('setDate', new Date());
    loadFlexi();	
		
	//parametrii flexigrid pt. print
	$(document).ajaxSuccess(
	    function(ev, xhr, options) {
	    	if (options.data) {
		    	if (options.data.indexOf("all_recall") > -1) {
		    		post_data = options.data;
		    	}
	    	}
	    }
	);
	
	$("#angajatid").multiselect({
		multiple: true,
		checkAllText: 'Toti',
		uncheckAllText: 'Niciunul',
		noneSelectedText: 'Selectati',
		selectedText: '# selectati',
		classes: 'full-width',
		minWidth: '200',
	});		
});



$("#recall_cancel").click(function(){
	$("#recall").dialog('close');
});

$("#RecallForm_add").click(function(){	    	
	ClearFields();
});

$("#RecallForm_save").click(function(){
	var Form = $("#RecallForm");
	$.ajax({
		type: "POST",
		url: req + 'editRecall',
		context: this,
		data: Form.serialize(),
		dataType: "json",
		success: function (message) {
			if (message.err != true) {
				ClearFields();
				$('#gridRecall').flexReload();
			}
		}					
	}); 
});


$("#RecallForm_delete").click(function(){
	if ($(this).text() == "Sterge" && $("#recallId").val())	{
    	$.ajax({
			type: "POST",
			url: req + 'deleteRecall',
			data: { 
				recallId:  $("#recallId").val(),
  				},
  			context: this,
			dataType: "json",
			success: function (response) {
				if (response.err != true) {
					ClearFields();
					$('#gridRecall').flexReload();
				}
			}					
		})
	}
});


function loadFlexi() {		
	$("#gridRecall").flexigrid({
		url: req + 'loadRecall',
		dataType: 'json',
		colModel : [
		    {display: 'ID', name : 'recallId', width : 20, sortable : true, align: 'center', hide: true},
		    {display: 'RecallUser', name : 'recallUser', width : 80, sortable : true, align: 'right', hide: true},
		    {display: 'Data', name : 'recallStart', width : 80, sortable : true, align: 'right'},
			{display: 'Clientid', name : 'clientid', width : 50, sortable : true, hide: true},
			{display: 'Eveniment, client', name : 'client', width : 200, sortable : true},			
			{display: 'Motiv', name : 'recallType', width : 100, sortable : true, align: 'left', hide: true},
			{display: 'Observatii', name : 'recallObs', width : 400, sortable : true, align: 'left'},
			],
		sortname: "recallStart",
		sortorder: "asc",
		//title: 'Istoric recalluri',
		singleSelect: true,
		showToggleBtn: false,
		usepager: true,
		useRp: true,
		rp: 50,
		height: $(document).height() - 250,
		width: 'auto',
		/*
		searchitems : [			
		   			{display: 'Client', name : 'client', isdefault: true},
		   			{display: 'Observatii', name : 'recallObs'},
		   			],
		*/
		onSubmit: function(){ 
		        $('#gridRecall').flexOptions({params: [ 
		            {name:'date_start', value: $("#date_start").val()},
		            {name:'date_end', value: $("#date_end").val()},
		        ]}); 
		        return true; 
	    },
	    
	})   
}

$('#gridRecall').click(function(event){
	$("#angajatid").multiselect("uncheckAll");
    $('.trSelected', this).each( function(){
    	var recallId = $('td[abbr="recallId"] >div', this).html();
    	if (recallId > 0) {
    		$('#recallId').val(recallId);
    		$('#eveniment').val($('td[abbr="client"] >div', this).html());
    		$('#recallStart').val($('td[abbr="recallStart"] >div', this).html());
    		$('#recallObs').val($('td[abbr="recallObs"] >div', this).html());
    		//showTehnicieni( $('td[abbr="recallUser"] >div', this).text().trim() );		
    	}
    	else {
    		alert('Nu puteti modifica aceasta inregistrare.');
    	}
 
    });
});
	

function ClearFields(){
	$("#recallId").val("");
	$('#recallStart').datepicker('setDate', new Date());	
	$("#recall_value").val("");
	$("#recall_interval option").attr('selected', false);
	$("#recall_type option").attr('selected', false);
	$("#recallObs").val("");
	$("#eveniment").val("");
	$("#angajatid").multiselect("uncheckAll");
}


function RecallByDate(){
	$('#gridRecall').flexOptions({
		all_recall: $("input[name=all_recall]:checked").val(),
		date_start: $("#date_start").val(),
        date_end: $("#date_end").val(),
	}).flexReload();
}