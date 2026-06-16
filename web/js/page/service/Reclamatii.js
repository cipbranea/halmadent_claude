var dataTable, det_data;

$(document).ready(function(){
	
	loadReclamatii();
	var table = $('#gridReclamatii').DataTable();
	
	$('#search_furnizorid').change(function(){				 
		table.rows('.selected').deselect();
		$('#gridReclamatii').DataTable().ajax.reload();
		
	})	
	$('#status_search').change(function(){
		table.rows('.selected').deselect();
		$('#gridReclamatii').DataTable().ajax.reload();
	})
	
	$( "#search_furnizor" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: web_path + lang + '/articole/ajax/searchFurnizor',
				dataType: "json",
				data: {search_key: request.term},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.furnizor,
								value: item.furnizor,
								id: item.furnizorid,							
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#search_furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
			$("#search_furnizor").data("old", ui.item.value);
			table.rows('.selected').deselect();
			$('#gridReclamatii').DataTable().ajax.reload();
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#search_furnizorid").val('');
	            table.rows('.selected').deselect();
	    		$('#gridReclamatii').DataTable().ajax.reload();
	        }	        
	    }		 
	});		

	$( "#search_furnizor" ).bind( "keyup", function(e) {
		$("#search_furnizorid").val('');		
		if(e.keyCode == 13) {
			$('#gridReclamatii').DataTable().ajax.reload();
        }  
	});	
		
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

function loadReclamatii(){
	//datatable
	var dataTable = $('#gridReclamatii').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridReclamatii',
            type: "POST",
	        data: function(d) {
	        	d.status_search = $("#status_search").val(),
	            d.furnizorid = $("#search_furnizorid").val()
	        },
	        "deferRender": true
        },
        "scrollY": calcDataTableHeight(70),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": false,
        "responsive": false,
        "autoWidth": true,
        "colReorder": false,
        //"searchDelay": 1000,
        "columns": [
        	{data:"claimid", "className": "claimid", 'checkboxes': {
	               'selectRow': false
	            }
	        },
        	{title: "Nr.claim", data:"claimid"},
        	{title: "Data", data:"data"},
        	{title: "Nr.Fisa", data:"serviceid"},
        	{title: "Status", data:"status"},
        	{title: "Producator", data:"nume_producator"},
        	{title: "Cod ref.", data: "cod_ext"},
        	{title: "Denumire", data: "denumire", "width":"200px"},
        	{title: "Serie", data: "serie"},
            {title: "Defect", data: "defect"},
            {title: "Piesa solicitata", data: "cod_ext_replace1"},
            {title: "Piesa solicitata", data: "cod_ext_replace2"},
            {title: "Piesa solicitata", data: "cod_ext_replace3"},
                         
        ],
        /*
        "select": {
            "style": "multi"
         },
        */
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [3,4,5,6] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": [3,4,5,6]},
			//{"width": "50px", "targets": [0]},
			//{"bVisible": false, "aTargets": [3,5,6,7]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           //{"visible": false, "searchable": false, "targets": [0,3,4]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        "order": [
            [1, "desc"]
        ],
        "buttons": [
        	{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
				action: function ( e, dt, node, config ) {
			        editClaim('edit');
			    }				
			},		
        	{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i> Export', titleAttr: 'trimite',
			 action: function ( e, dt, node, config ) {
				var ids = [];
				
				var dataTableCD = $('#gridReclamatii').DataTable();
				var rows = $( dataTable.$('input:checked').map(function () {
					var rw = $(this).closest('tr');
					ids.push(dataTable.row(rw).data()['claimid']);					
				}));
				
			     if (ids.length > 0 && $('#search_furnizorid').val()){
			    	  $.ajax({
				  		type : "POST",
				  		url: req +'exportClaims',
				  		//dataType: "json",
				  		data: {claimids: ids, furnizorid: $('#search_furnizorid').val()},
				  		//contentType: 'application/json; charset=utf-8',
				  		success : function(data) {
				  			var obj = jQuery.parseJSON(data);			  			
				  			var $a = $("<a>");
				  		    $a.attr("href",obj.file);
				  		    $("body").append($a);
				  		    $a.attr("download","export_claim.xlsx");
				  		    $a[0].click();
				  		    $a.remove();				  		    
				  		}
				  	});
			      }
			      else {
						alert('Nu ati selectat nici un furnizor sau inregistrare pentru export.');
						return false;
					}
			     
			    }				
			}
        ],        
        initComplete: function(){  
        	$('#selector').appendTo( $('#toolbar') );
        	
        	$('#gridReclamatii_filter input').unbind();
            $('#gridReclamatii_filter input').bind('keyup', function(e) {
                if(e.keyCode == 13) {
                	dataTable.search( this.value ).draw();
                }
            });        
        }      
    });
	
	$('#gridReclamatii tbody').on('click', 'tr', function () {
		
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }		
		
        data = dataTable.row(this).data();        
        $("#claimid").val( data['claimid'] );         
        
    });

}

function getClaim(){
	if ($('#claimid').val() != ''){
		/* preiau datele salvate din claim */
		$.ajax({  
	        type: "POST",  
	        url : req + 'getClaim',
	        data: 'claimid=' + $('#claimid').val(),
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		
	        		resetareForm('GenerateClaimForm');
	        		
		            $.each(obj.rows, function (name, val) {		
		            	if ( val ){val = '' + val.replace(/\\n|\\r\\n/g, '\n')};
		            	var $el = $('[name="'+name+'"]');
					    var type = $el.attr('type');
		            	/* loop si asignare valori retunate de json direct in formular, fara a le mai scrie pe fiecare in parte */
					    switch(type){
					        case 'checkbox':
					        	var $ele = $('[name="'+name+'"][value="'+val+'"]');
					        	$ele.prop('checked', true);
					            break;
					        case 'radio':
					            $el.filter('[value="'+val+'"]').attr('checked', 'checked');
					            break;
					        default:
					            $el.val(val);
					    }
		            })

	        	}
	        }        
	    }); 
	}
}

function editClaim(){
	var claimid = $("#claimid").val();
	if (claimid) {
		getClaim();
		$('#generate_claim').modal('show');		
	}
	else {
		alert('Nu ati selectat nici o fisa pentru modificare');
		return false;
	}
}


$('#exportExcel').click(function(){		
	$.ajax({
		type : "POST",
		url: req +'exportExcel',
		dataType: "json",
		data : {
			date_start: $("#print_date_start").val(),
            date_end: $("#print_date_end").val()
		},
		success : function(data) {
			var $a = $("<a>");
		    $a.attr("href",data.file);
		    $("body").append($a);
		    $a.attr("download","raport_zilnic.xlsx");
		    $a[0].click();
		    $a.remove();
		}
	});
});

	