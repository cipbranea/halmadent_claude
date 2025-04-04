jQuery(document).ready(function(){
	loadGridTehnician();
});


function loadGridTehnician(){
	 
	$('#TehnicianList').GridUnload();

	$('#TehnicianList').jqGrid({
		url: req + 'getTehnicianList',
		postData: {
			//tehnicianid : $("#tehnicianid").val()
		},
		datatype: "json",
		jsonReader : {
			repeatitems : false, 
		},
	   	colNames:['ID','Nume','CIF','Reg.Com.','Adresa','Localitate','Judet','Telefon','Tel2'],
	   	colModel:[
	   		{name:'tehnicianid',index:'tehnicianid', hidden:true, width:50, search:false, editable:true},
	   		{name:'nume',index:'nume',hidden:false, editable:true, sortable:true},	
	   		{name:'cif',index:'cif',hidden:true, editable:true, sortable:true},
	   		{name:'regcom',index:'regcom',hidden:true, editable:true, sortable:true},
	   		{name:'adresa',index:'adresa',hidden:true, width:20, editable:true},
	   		{name:'localitate',index:'localitate',hidden:true, width:20, editable:true},
	   		{name:'judet',index:'judet',hidden:true, width:20, editable:true},
	   		{name:'tel1',index:'tel1',hidden:false, width:80, editable:true},
	   		{name:'tel2',index:'tel2',hidden:true, width:20, editable:true},
	   	],
	   	rowNum:300,
	   	rowList:[10,20,30],
	   	mtype: "POST", 
	   	scroll:1,
	   	ignoreCase:true,
	   	height: 120,
	   	pager: '#TehnicianListPaginator',
	   	//caption:"Tehnicieni",
	   	sortorder: "asc",
	   	gridview: false,
	   	viewrecords: true,
	   	//userDataOnFooter : true, 
	   	//multiselect: true,
	   	altRows : true,
	   	autowidth:true,				
		onSelectRow: function(id,status) {
			showTehnician(id);
			loadGridPrice(id);
		}			
	});
	 
	
 }

	
	function showTehnician(row_id) {	    
		var fields = $('#EditTehnicianForm').find('input').serializeArray();				
	    $.each(fields, function(i, field){	 	    	
	    	fname = field.name;
	    	$('#' + fname).val(''); //curat campurile
	    	var s = $('#TehnicianList').jqGrid('getCell', row_id, fname);
	    	if (s != false) $('#' + fname).val(s);	    	
	    });	
	    $('#trat_lab_tehn').val($('#tehnicianid').val());
	}
	
	$('#EditTehnicianForm_add').click(function(){
		var $Form = $("#EditTehnicianForm");
 		$Form.find("input[type=text]").val("");
 		$("#tehnicianid").val("");
 		$("#trat_lab_tehn").val("");
	})
	
	$('#EditTehnicianForm_save').click(function(){
		var Form = $("#EditTehnicianForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'editTehnician',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#TehnicianList").trigger("reloadGrid");
	        		$("#tehnicianid").val(obj.tehnicianid);
	        	}
	        }
	    }); 
	})
	
	$('#EditTehnicianForm_delete').click(function(){ 		
 		if ($(this).text() == "Sterge" && $("#tehnicianid").val())	{
			$.ajax({  
		        type: "POST",  
		        url: req + 'DeleteTehnician',
		        context: this,
		        data: 'tehnicianid=' + $("#tehnicianid").val(),
		        success: function(responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		var $Form = $("#EditTehnicianForm");
		        		$Form.find("input[type=text]").val("");		        		
		        		
		        		var $Form1 = $("#EditTehnicianPriceForm");		        		
		        		$Form1.find("input[type=text]").val("");
		        		$Form1.find("#trat_lab_id").val("");
		        		
		         		$("#tehnicianid").val("");
		         		$("#trat_lab_tehn").val("");
		         		$("#TehnicianList").trigger("reloadGrid");
		         		$("#PriceList").jqGrid("clearGridData");
		        	}
		        }
		    });
		};		
	})
	
		
	/* end Tehnicieni part */



 	function loadGridPrice(tehnicianid){
	 
	$('#PriceList').GridUnload();

	$('#PriceList').jqGrid({
		url: req + 'getPriceList',
		postData: {
			tehnicianid : $("#trat_lab_tehn").val()
		},
		datatype: "json",
		jsonReader : {
			repeatitems : false, 
		},
	   	colNames:['ID','Tehnician ID','Denumire manopera','Pret manopera'],
	   	colModel:[
	   		{name:'trat_lab_id',index:'trat_lab_id', hidden:true, width:50, search:false, editable:true},
	   		{name:'trat_lab_tehn',index:'trat_lab_tehn',hidden:true, width:20, editable:true},		   		
	   		{name:'trat_lab_den',index:'trat_lab_den', width:200, search:true, sorttype:"text", editable:true},
	   		{name:'trat_lab_pret',index:'trat_lab_pret', hidden:false, width:50, search:true, align:"right", editable:true},		   		
	   	],
	   	rowNum:300,
	   	rowList:[10,20,30],
	   	mtype: "POST", 
	   	scroll:1,
	   	ignoreCase:true,
	   	height: 200,
	   	width:700,
	   	pager: '#PriceListPaginator',
	   	//caption:"Manopere laborator",
	   	sortorder: "asc",
	   	gridview: true,
	   	//sortname:'ID',
	   	viewrecords: true,
	   	//userDataOnFooter : true, 
	   	//multiselect: true,
	   	altRows : true,
	   	autowidth:true,				
		onSelectRow: function(id,status) {
			showTreatment(id);
		}			
	});
	 
	function showTreatment(row_id) {	    
		var fields = $('#EditTehnicianPriceForm').find('input').serializeArray();				
	    $.each(fields, function(i, field){	    	
	    	fname = field.name;
	    	//alert(fname);
	    	$('#' + fname).val(); //curat campurile
	    	var s = $('#PriceList').jqGrid('getCell', row_id, fname);
	    	$('#' + fname).val(s);		    	
	    });		 
	}
 }
 	
 	
 	$('#EditTehnicianPriceForm_add').click(function(){
 		var $Form = $("#EditTehnicianPriceForm");
		if ($("#trat_lab_tehn").val() == ""){
			alert('Nu ati selectat tehnicianul !');
			return false;
		}
		else {
			$Form.find("input[type=text]").val("");
			$Form.find("#trat_lab_id").val("");			
		}
	})
	
	$('#EditTehnicianPriceForm_save').click(function(){
		var Form = $("#EditTehnicianPriceForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'EditTehnicianPrice',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#PriceList").trigger("reloadGrid");
	        		$("#trat_lab_id").val(obj.trat_lab_id);
	        	}
	        }
	    }); 
	})
	
	$('#EditTehnicianPriceForm_delete').click(function(){
		if ($(this).text() == "Sterge" && $("#trat_lab_id").val())	{
			$.ajax({  
		        type: "POST",  
		        url: req + 'DeleteTehnicianPrice',
		        data: 'trat_lab_id=' + $("#trat_lab_id").val(),
		        context: this,
		        success: function(responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		var $Form = $("#EditTehnicianPriceForm");
		        		$Form.find("input[type=text]").val("");
		         		$("#trat_lab_id").val("");
		         		$("#PriceList").trigger("reloadGrid");
		        	}
		        }
		    });
		};
	})
	
	