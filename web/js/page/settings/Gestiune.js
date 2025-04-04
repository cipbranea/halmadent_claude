$(document).ready(function(){
		loadGridDepozite();
		//showUserData();		
});

	function loadGridDepozite(){
		var dataTable = $('#gridDepozite').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
	        "ajax":{
	        	url : req + 'getDepoziteList',
	            type: "POST",
	        },
	        "scrollY": 500,
	        "scrollX": true,	           
	        "dom": "ZrtiS",
	        //"dom": "BfrtiS",
            "deferRender": true,
	        "responsive": false,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        //"rowReorder": false,
	        "rowReorder": {
	        	//"selector": 'tr',
	            "update": false,
	        },
	        "columns": [
	            {title:"Id", "data": "catID", "className": "reorder"},
	            {title:"Depozit", "data": "catName"},
	            {title:"Parentid", "data": "parent"},
	            {title:"Parent", "data": "parentName"},
	            {title:"angajatid", "data": "obs",bVisible: false},
	            {title:"Gestionar", "data": "gestionar"}	 	 	           
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [9] },
				{ "bAutoWidth": false, "aTargets": [0]},
				//{ "className": "dt-body-center", "targets": [2]},
				//{ "className": "dt-body-right", "targets": [9]},
				//{ "width": "50px", "targets": [0]},
				{"sWidth": "1px", "aTargets": [ 0 ]}, 
				{"bVisible": false, "aTargets": [ 2 ]}, 
			],      
	        "order": [
	            [0, "desc"]
	        ],
	    });
		
		//var table = $('#gridUsers').DataTable();
		dataTable.on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTable.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = dataTable.row(this).data();
	        $("#catID").val( data['catID'] );
	        $("#catName").val( data['catName'] );
	        $("#parent").val( data['parent'] );
	        $("#angajatid").val( data['obs'] );
	    });
		
	}
	
	
	function showData() {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getUserDetail',
	        data: {angajatid:$("#angajatid").val()},
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if (obj.err != true) {	
	        		$("#angajatid_p").val(obj.date.angajatid);
	        		$("#nume").val(obj.date.nume);
	        		$("#email").val(obj.date.email);		        		
	        		$("#grad").val(obj.date.grad);
	        		$("#acces").val(obj.date.acces);
	        		$("#meserie").val(obj.date.meserie);
	        		$("#cnp").val(obj.date.cnp);
	        		$("#licenta").val(obj.date.licenta);
	        		if (obj.date.comision == '1') $('#comision').prop('checked',true);
	        		$("#adresa").val(obj.date.adresa);
	        		$("#oras").val(obj.date.oras);
	        		$("#judet").val(obj.date.judet);
	        		$("#telefonacasa").val(obj.date.telefonacasa);
	        		$("#telefonservici").val(obj.date.telefonservici);
	        		$("#datanasterii").val(obj.date.nascut);
	        		$("#id").val(obj.date.id);
				}
	        }
	    });
	     
	}
	
	$('#EditDepoziteForm_add').click(function(){
		var $Form = $("#EditDepoziteForm");		
 		$("input[type=text]").val("");
 		$("#parent").val("");
 		$("#catID").val("");
 		$("#angajatid").val("");
	})
	
	$('#EditDepoziteForm_save').click(function(){
		var Form = $("#EditDepoziteForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'EditDepozite',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridDepozite').DataTable().ajax.reload();
	        		$("#catID").val(obj.catID);
	        	}
	        }
	    }); 
	})
	
	$('#EditDepoziteForm_delete').click(function(){
		if ($(this).text() == "Sterge" && $("#catID").val())	{
			$.ajax({  
		        type: "POST",  
		        url: req + 'DeleteDepozite',
		        data: 'catID=' + $("#catID").val(),
		        context: this,
		        success: function(responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		//var $Form = $("#EditAbonamenteForm");
		        		$("input[type=text]").val("");
		         		$("#catID").val("");
		         		$('#gridDepozite').DataTable().ajax.reload();
		        	}
		        }
		    });
		};
	})
