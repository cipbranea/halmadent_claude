$(document).ready(function(){
	
	//$('.combobox').combobox();
	/*
	$(function() {
	  $('.dropdown-menu a').click(function() {
	    console.log($(this).attr('data-value'));
	    $(this).closest('.dropdown').find('input#nrcontract')
	      .val('(' + $(this).attr('data-value') + ')');
	  });
	});
	*/
	
	
	$("#data_contract, #end_contract, #data_garantie, #data_pv").datepicker({dateFormat: 'dd.mm.yy'}).datepicker();
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	
	/*	
	$('#data_contract, #end_contract, #data_garantie, #data_pv').datepicker({
        //defaultDate: "11/1/2013",
        language: 'ro',
        format: "dd.mm.yyyy",
        todayBtn: true,
        minView: 2,
        autoclose: true,        
    });
    */
	
	/*
	$('#data_contract').datetimepicker()
	.on('changeDate', function(ev){
	    //if (ev.date.valueOf() < date-start-display.valueOf()){
		newdate = ComputeInterval( $(this).val(), $("#recall_value").val(), $("#recall_unit").val() );
	    _log($(this).val()); 
	    _log(newdate);
	    //}
	});
	*/
	$( "#c_denumire" ).autocomplete({	
		source: data_mat,
		minLength: 2,
		select: function( event, ui ) {				
			$("#c_operatiuneid").val( ui.item.id );
		},
		keyup: function(event, ui) {
			$("#c_operatiuneid").val('');
			//log('d');
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            $("#c_operatiuneid").val('');
	        }	        
	    }		 
	});	
	
	$( "#c_denumire" ).bind( "keyup", function() {
		$("#c_operatiuneid").val('');
	});
	
	$( "#obiect" ).bind( "keyup", function() {
		$("#obiectid").val('');
	});
	
	$( "#recall_value").on('keyup', function()	{
		$("#end_contract").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value").val(), $("#recall_unit").val() );
		if(newdate != false) $("#end_contract").datepicker('setDate', newdate);
	});
	
	$( "#recall_unit" ).on('change', function()	{
		$("#end_contract").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value").val(), $(this).val() );
		if(newdate != false) $("#end_contract").datepicker('setDate', newdate);
	})
	
	$( "#recall_value_g").on('keyup', function()	{
		$("#data_garantie").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value_g").val(), $("#recall_unit_g").val() );
		if(newdate != false) $("#data_garantie").datepicker('setDate', newdate);
	});
	
	$( "#recall_unit_g" ).on('change', function()	{
		$("#data_garantie").datepicker('setDate', '');
		var newdate = ComputeInterval( $("#data_contract").datepicker('getDate'), $("#recall_value_g").val(), $(this).val() );
		if(newdate != false) $("#data_garantie").datepicker('setDate', newdate);
	})
	
	
	loadGridContracte();
	loadGridDetaliiContracte();
	SearchClient();
	SearchContract();
	
	GetContractSerial('contract');
	
	//var table = $('#gridContracte').DataTable();	 
	//table.columns( [ 0, 1, 2, 3 ] ).visible( false, false );
	//table.columns.adjust().draw( false ); 

});

	function calcDataTableHeight() {
		return $(window).height() * 30 / 100;
	}
	

	$("#data_contract").datepicker({
		dateFormat: 'dd.mm.yy',
		onClose : function() {
		$(this).trigger( 'change' );
			$("#data_garantie, #end_contract").datepicker('setDate', '');
			newdate = ComputeInterval( $(this).datepicker( "getDate" ), $("#recall_value").val(), $("#recall_unit").val() );
			if(newdate != false)  $("#end_contract").datepicker('setDate', newdate);
			newdate_g = ComputeInterval( $(this).datepicker( "getDate" ), $("#recall_value_g").val(), $("#recall_unit_g").val() );
			if(newdate_g != false)  $("#data_garantie").datepicker('setDate', newdate_g);
		}
	});




	function GetContractSerial(doc_type){
		var select = $('.nrcontract').empty();	
		$.ajax({
			type: "POST",
			url: req + 'SerieDocAjax',
			dataType: "json",
			data: {doc_type: doc_type},
			context: this,
			success: function(responseText) {
			    for (var i=0; i<responseText.data.length; i++) {
			        select.append('<option value="' + responseText.data[i] + '">' + responseText.data[i] + '</option>');
			    }
			    if (responseText.data.length == 1) $('#nrcontract').val(responseText.data[0]);
			}
		});	
	}
	

	function SearchClient(){				
		$( "#numeclient" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchClient',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						if (data.date != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.nume,
									value: item.nume,
									desc: item.clientid
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#clientid").val( ui.item.desc );
				$('#adresaid').find('option').remove();
				
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchAdresa',
					dataType: "json",
					data: {clientid: $("#clientid").val()},
					context: this,
					success: function(data) {
						if (data != null) {
							$.each(data.date, function(i, value) {
								var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
					            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
					        });
						};					
					}
				});
				
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid").val('');
	            $('#adresaid').find('option').remove();
	            $(this).focus();
	            }
	        }						
		});		
	}
	
	
	
	function SearchContract(){				
		$( "#obiect" ).autocomplete({		
			source: function( request, response ) {			
				$.ajax({
					type: "POST",
					url: req + 'searchContract',
					dataType: "json",
					data: {search_key: request.term},
					context: this,
					success: function(data) {
						if (data != null) {
							response($.map(data.date, function(item) {
								return {
									label: item.catName,
									value: item.catName,
									desc: item.obs //valoarea igp
								}
							}))
						};					
					}
				});	
			},	
			minLength: 2,
			select: function( event, ui ) {				
				$("#obiectid").val( ui.item.desc );
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            //$(this).val('');
	            $("#obiectid").val('');
	            //$(this).focus();
	            }
	        }						
		});		
	}


	function loadGridContracte(){
		//datatable
		var dataTable = $('#gridContracte').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
	        "ajax":{
	        	url : req + 'LoadGridContracte',
	            type: "POST",
	        },
	        "scrollY": 250,//calcDataTableHeight(),	           
            "dom": "ZBfrtiS",
            //"dom": "Zlfrtip",
            "deferRender": true,
	        //"responsive": true,
	        //"searching": true,
	        //"ordering": true,
	        //"bPaginate": true,
	        //"autoWidth": false,
            "colReorder": true,
            //"sScrollX": "100%",
	        "columns": [
                {"data": "contractid"},
                {"data": "data_contract"},
                {"data": "nrcontract"},
                {"data": "lucrareid"},
                {"data": "tipcontract"},
                {"data": "client"},
                {"data": "adresaid"},
                {"data": "adresa"},
                {"data": "localitate"},
                {"data": "valoare"},
                {"data": "end_contract"},
                {"data": "nr_pv"},
                {"data": "data_pv"}
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [9] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				{ "className": "dt-body-center", "targets": [2]},
				{ "className": "dt-body-right", "targets": [9]},
				//{ "width": "50px", "targets": [0]},
				{"bVisible": false, "aTargets": [ 0,1,3,6 ]}, 
				{"sWidth": "20%", "aTargets": [ 5 ]}, 
			],
			"columnDefs": [
               //{"width": "10%", "targets": [0,1,2] },
               {"visible": false, "searchable": false, "targets": [0,6]},
               { responsivePriority: 1, targets: 0 },
               { responsivePriority: 2, targets: 1 }
            ],
            /*
            "colResize": {
            	"handleWidth": 10,
                "resizeCallback": function(column) {
                    alert("Column Resized");
                }
            },
            */
            /*
            responsive: {
                details: {                   
                }
            },    
            */        
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn dark btn-outline', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			    },
	            { extend: 'pdf', className: 'btn green btn-outline', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn purple btn-outline', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
	            { extend: 'colvis', className: 'btn dark btn-outline', text: 'Columns'},
	            { text: 'Reload', className: 'btn default',
	                action: function ( e, dt, node, config ) {
	                    dt.ajax.reload();
	                    //alert('Custom Button');
	                }
	            }
	            ],	     
	    });
		
		var table = $('#gridContracte').DataTable();
		$('#gridContracte tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $("#contractid").val( data['contractid'] );
	        detaliiContract( $("#contractid").val() );
	        $('#gridDetaliiContracte').DataTable().ajax.reload();
	    });
		
	}
	
	/*
	function loadGridContracte1() {	
		$("#gridContracte").flexigrid({
			url: req + 'LoadGridContracte',
			dataType: 'json',
			colModel : [
				{display: 'contractid', name : 'contractid', unit:'px', width : 1, sortable : true, align: 'left', hide:true},			            
				{display: 'Data', name : 'data_contract', width : 70, sortable : true, align: 'right'},
				{display: 'Numar', name : 'nrcontract', width : 50, sortable : true, align: 'right'},
				{display: 'Lucrare', name : 'lucrareid', width : 50, sortable : true, align: 'right'},
				{display: 'Tip', name : 'tipcontract', width : 80, sortable : true, align: 'left'},
				{display: 'Client', name : 'client', width : 200, sortable : true, align: 'left'},
				{display: 'Adresaid', name : 'adresaid', width : 50, sortable : true, align: 'left', hide:true},
				{display: 'Adresa', name : 'adresa', width : 200, sortable : true, align: 'left', },
				{display: 'Localitate', name : 'localitate', width : 100, sortable : true, align: 'left', },
				{display: 'Valoare', name : 'valoare', width : 80, sortable : true, align: 'right'},
				{display: 'Expira la', name : 'end_contract', width : 80, sortable : true, align: 'right'},
				{display: 'Proces-verbal', name : 'nr_pv', width : 80, sortable : true, align: 'left'},
				{display: 'Data', name : 'data_pv', width : 80, sortable : true, align: 'left'},
				],		
			sortname: "contractid",
			sortorder: "desc",
			usepager: true,
			useRp: true,
			rp: 20,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			searchitems : [			
			{display: 'Client', name : 'c.nume', isdefault: true},
			{display: 'Adresa', name : 'a.adresa1'},
			],
		})
	}
	
	$('#gridContracte').click(function(event){
		$("#ContractForm").find('.check-error').removeClass('check-error');
		$("#ContractForm").find('.error').removeClass('error');
		$("#ContractForm").get(0).reset();
		$("#ContractDetaliiForm").get(0).reset();
		$('#ContractForm_lucrare').prop("disabled", false);
		var select = $('.nrcontract').empty();
    	$('.trSelected', this).each( function(){
    		$("#contractid").val( $('td[abbr="contractid"] >div', this).text().trim() );
    		$("#lucrareid").val( $('td[abbr="lucrareid"] >div', this).text().trim() );
    		if($('#lucrareid').val()) $('#ContractForm_lucrare').prop("disabled", true);
    		detaliiContract( $("#contractid").val() );
    	})
	});
	*/
	
	function detaliiContract(contractid) {
		//$('#igp').attr('checked',false);
		$.ajax({  
	        type: "POST",  
	        url: req + 'getContractDetails',
	        context: this,
	        data: 'contractid=' + contractid,
	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(responseText.err != true) {
	        		//select adrese
	        		$('#adresaid').find('option').remove();
	        		if (obj.date != null) {
						$.each(obj.date, function(i, value) {
							var sediu = (value.sediu == 1) ? 'sediu - ' : ''; 
				            $('#adresaid').append($('<option>').text(sediu + value.adresa).attr('value', value.adresaid));
				        });
					};     		
	        		
		            $.each(obj.rows, function (field, value) {
		                $('#' + field).val( value );
		                //$('#igp').val('1');
		                if (field == 'nrcontract'){
		            		var select = $('#nrcontract').empty();
		            		select.append('<option value="' + value + '">' + value + '</option>');
		                }
		                //if (field == 'igp' && value == '1') $('#igp').attr('checked',true);
		                $('#gridDetaliiContracte').DataTable().ajax.reload();
		            });
	        	}
	        }
	    });		
	}
	
	$('#ContractForm_add').click(function(){
		resetareFom("ContractForm");
		resetareFom("ContractDetaliiForm");
		//$("#ContractForm").get(0).reset();
		$('#adresaid').find('option').remove();
		//$("#ContractDetaliiForm").get(0).reset();
		//$('#igp').attr('checked',false);
		$('#gridDetaliiContracte').DataTable().ajax.reload();
		$('#ContractForm_lucrare').prop("disabled", false);
		GetContractSerial('contract');
	})
	

	$('#ContractForm_save').click(function(){
		var Form = $("#ContractForm");		
		var addDetaliuId = false;		
		
		$.ajax({  
	        type: "POST",  
	        url: req + 'checkObiect',
	        data: 'obiect=' + $('#obiect').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.exist == false) {
	        		if(confirm('Acest tip de contract nu exista.\n\Doriti adaugarea lui?')){
        				addDetaliuId = true;
        			}
	        		else {
	        			addDetaliuId = false;
	        		}
	        	}
	        	
	        	$.ajax({  
	    	        type: "POST",  
	    	        url: req + 'saveContract',
	    	        data: Form.serialize()+"&addDetaliu="+addDetaliuId,
	    	        context: this,
	    	        success: function (responseText){
	    	        	var obj = jQuery.parseJSON(responseText);
	    	        	if(obj.err != true) {
	    	        		$('#gridContracte').DataTable().ajax.reload();
	    	        		$("#contractid").val(obj.contractid);
	    	        	}	        	
	    	        }
	    	    });	        	
	        }
	    });
		
		
	})


	$('#ContractForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#contractid').val()){
				if(confirm('Doriti stergerea acestui contract? \n\Aceasta operatiune va sterge si lucrarile aferente!')){
					$.ajax({
						type: "POST",
						url: req + 'DeleteContract',
						dataType: "json",
						context: this,
						data: "contractid=" + $('#contractid').val(),
						success: function(responseText){
				        	var obj = jQuery.parseJSON(responseText);
				        	if(responseText.err != true) {
				        		$("#ContractForm").get(0).reset();
				        		$('#gridContracte').DataTable().ajax.reload();
				        		$('#gridDetaliiContracte').DataTable().ajax.reload();
				        	}
				        }
					});	
				}
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
		}
	})

	
	
	function loadGridDetaliiContracte(){
		//datatable
		var dataTable = $('#gridDetaliiContracte').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
	        "ajax":{
	        	url : req + 'LoadGridDetaliiContracte',
	            type: "POST",
	            data: function(d) {
	                d.contractid = $("#contractid").val()
	            }
	        },
	        "scrollY": 170,	           
            //"dom": "frti",
            "deferRender": true,
	        //"responsive": true,
	        //"searching": true,
	        //"ordering": true,
	        //"bPaginate": true,
	        //"autoWidth": false,
	        "columns": [
                {"data": "c_detaliid"},
                //{"data": "operatiuneid"},
                {"data": "denumire"},
                {"data": "cant"},
                {"data": "pret"}
	        ],
	        "fixedHeader": true,
	        "aoColumnDefs": [
				{"bVisible": false, "aTargets": [ 0,1,2,3 ]}, 
				{ "className": "dt-body-right", "targets": [2,3]},
			],
			"columnDefs": [  
               {"visible": false, "searchable": false, "targets": [0,1]},
               {"width": 30, "targets" : [0,2,3] },
               
            ],     
	        "order": [
	            [0, "desc"]
	        ],
	        "dom": "<'row'<'col-md-6 col-sm-12'><'col-md-6 col-sm-12'>r><''t><'row'<'col-md-5 col-sm-12'i>>",
		});
	        
        var table = $('#gridDetaliiContracte').DataTable();
		$('#gridDetaliiContracte tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $("#c_detaliid").val( data['c_detaliid'] );
//	        /detaliiContract( $("#contractid").val() );
	        $('#gridDetaliiContracte').DataTable().ajax.reload();
	    });
    };
	
	
	function loadGridDetaliiContracte1() {	
		$("#gridDetaliiContracte").flexigrid({
			url: req + 'LoadGridDetaliiContracte',
			dataType: 'json',
			colModel : [
				{display: 'c_detaliid', name : 'c_detaliid', unit:'px', width : 1, sortable : true, align: 'left', hide:true},
				{display: 'operatiuneid', name : 'operatiuneid', unit: 'proc', width : 90, sortable : true, align: 'left', hide:true},
				{display: 'Denumire servicii', name : 'denumire', unit: 'proc', width : 70, sortable : true, align: 'left'},
				{display: 'Cant.', name : 'cant', unit: 'proc', width : 10, sortable : true, align: 'right'},
				{display: 'Pret', name : 'pret', unit: 'proc', width : 20, sortable : true, align: 'right'},
				],		
			sortname: "c_detaliid",
			sortorder: "asc",
			usepager: false,
			useRp: false,
			width: 'auto',
			rp: 100,
			height: 150,
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			nowrap: false,
			onSubmit: function(){ 
		        $('#gridDetaliiContracte').flexOptions({params: [ 
		            {name:'contractid', value : $("#contractid").val()}, 
		        ]}); 
		        return true; 
		    },	    
		})
		$('#gridDetaliiContracte').DataTable().ajax.reload();
	}
	
	$('#gridDetaliiContracte').click(function(event){
    	$('.trSelected', this).each( function(){
    		$("#c_detaliid").val( $('td[abbr="c_detaliid"] >div', this).text().trim() );
    		$("#c_operatiuneid").val( $('td[abbr="operatiuneid"] >div', this).text().trim() );
    		$("#c_denumire").val( $('td[abbr="denumire"] >div', this).text().trim() );
    		$("#c_cant").val( $('td[abbr="cant"] >div', this).text().trim() );
    		$("#c_pret").val( $('td[abbr="pret"] >div', this).text().trim() );
    	})
	});
	
	
	
	$('#ContractDetaliiForm_add').click(function(){
		if ($('#contractid').val()){
			$("#ContractDetaliiForm").get(0).reset();
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	})
	

	$('#ContractDetaliiForm_save').click(function(){
		if ($('#contractid').val()){
			var Form = $("#ContractDetaliiForm");
			var addDetaliuId = false;			
			if (!$('#c_operatiuneid').val()){
				//permite adaugarea unui nou item in manopere/materiale
				if(confirm('Acesta manopera/material nu exista.\n\Doriti adaugarea lui?')){
					var addDetaliuId = true;
				}			
			}
			
			$.ajax({
				type: "POST",
				url: req + 'saveDetaliiContract',
				dataType: "json",
		        context: this,
				data:  $('#ContractDetaliiForm').serialize()+"&addDetaliu="+addDetaliuId+"&contractid="+$('#contractid').val(),
				success: function(responseText){
		        	if(responseText.err != true) {
		        		$('#gridDetaliiContracte').DataTable().ajax.reload();
		        		$("#ContractDetaliiForm").get(0).reset();
		        	}
		        }
			});	
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	})


	$('#ContractDetaliiForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#contractid').val()){
				if(confirm('Doriti stergerea acestei inregistrari?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteDetaliiContract',
						dataType: "json",
				        context: this,
						data: "c_detaliid=" + $('#c_detaliid').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		$("#ContractDetaliiForm").get(0).reset();
				        		$('#gridDetaliiContracte').DataTable().ajax.reload();
				        	}
				        }
					});
				}
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
		}
	})
	
	
	
	function editServicii(type){
		if ($('#contractid').val()){

			if (type == 'add'){
        		$("#ContractDetaliiForm").get(0).reset();
			}
			
			if (type == 'edit'){
				
				var addDetaliuId = false;			
				if (!$('#c_operatiuneid').val()){
					//permite adaugarea unui nou item in manopere/materiale
					if(confirm('Acesta manopera/material nu exista.\n\Doriti adaugarea lui?')){
						var addDetaliuId = true;
					}			
				}
				
				$.ajax({
					type: "POST",
					url: req + 'saveDetaliiContract',
					dataType: "json",
			        context: this,
					data:  $('#ContractDetaliiForm').serialize()+"&addDetaliu="+addDetaliuId+"&contractid="+$('#contractid').val(),
					success: function(responseText){
			        	if(responseText.err != true) {
			        		$('#gridDetaliiContracte').DataTable().ajax.reload();
			        		$("#ContractDetaliiForm").get(0).reset();
			        	}
			        }
				});	
			}
			
			else if (type == 'delete'){
				$.ajax({
					type: "POST",
					url: req + 'deleteDetaliiContract',
					dataType: "json",
			        context: this,
					data: "c_detaliid=" + $('#c_detaliid').val(),
					success: function(responseText){
			        	if(responseText.err != true) {
			        		$("#ContractDetaliiForm").get(0).reset();
			        		$('#gridDetaliiContracte').DataTable().ajax.reload();
			        	}
			        }
				});
			}
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	}
	
	$('#ContractForm_print').click(function(){
		if ($('#contractid').val()){
			PrintSetup({'type':'contract', 'data': {contractid : $('#contractid').val()} });
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	});
	
	$('#ProcesVerbal_print').click(function(){
		if ($('#contractid').val()){
			PrintSetup({'type':'proces_verbal', 'data': {contractid : $('#contractid').val()} });
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	})
	
	$('#ContractForm_lucrare').click(function(){
		if ($('#contractid').val()){
			$.ajax({
				type: "POST",
				url: req + 'ContractToLucrare',
				dataType: "json",
		        context: this,
				data: "contractid=" + $('#contractid').val(),
				success: function(responseText){
		        	if(responseText.err != true) {
		        		$('#gridContracte').DataTable().ajax.reload();
		        		$('#ContractForm_lucrare').prop("disabled", true);
		        	}
		        }
			});
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	})
	
	function editProcesVerbal(){
		if ($('#contractid').val()){
			$("#proces-verbal").dialog({
		        modal: true,
		        title: 'Procese verbale',
		        showTitle:true,
		        minWidth: 300,
		        width: 400,
		        open: function(event, ui) {            
		            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top'); 
		            if ($('#nr_pv').val() == '') {
		            	$.ajax({
							type: "POST",
							url: req + 'SerieDocAjax',
							dataType: "json",
					        context: this,
					        data: {doc_type: 'proces-verbal'},
							success: function(responseText){
					        	if(responseText.err != true) {
					        		$('#nr_pv').val(responseText.data);
					        	}
					        }
						});
		            	$('#data_pv').prop("readonly", false);
		        		$('#ProcesVerbalForm_save').prop("disabled", false);
		        		$('#ProcesVerbal_print').prop("disabled", true);
		            }
		            else{
		        		$('#ProcesVerbalForm_save').prop("disabled", true);
		        		$('#ProcesVerbal_print').prop("disabled", false);
		            }
		        },
		        close: function(event, ui) {
			    	$("#proces-verbal").dialog("destroy");
		        },
		    }).show();
		}
		else {
			alert('Salvati prima data datele contractului, sau selectati un contract din lista.');
		}		
	}
	
	$('#ProcesVerbalForm_save').click(function(){		
		$.ajax({
			type: "POST",
			url: req + 'saveProcesVerbal',
			dataType: "json",
	        context: this,
			data:  $('#ProcesVerbalForm').serialize()+"&contractid="+$('#contractid').val(),
			success: function(responseText){
	        	if(responseText.err != true) {
	        		$('#gridContracte').DataTable().ajax.reload();
	        		$('#ProcesVerbalForm_save').prop("disabled", true);
	        		$('#ProcesVerbal_print').prop("disabled", false);
	        	}
	        }
		});		
	})

	
