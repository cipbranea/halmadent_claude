$(document).ready(function(){
	
	$("#data_executat").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) ).datepicker('disable');	

	$( "#denumire" ).autocomplete({	
		source: function( request, response ) {	
			$.ajax({
				type: "POST",
				url: req + 'searchMatMan',
				dataType: "json",
				data: {search_key: request.term, tip_det: $('#cat').val()},
				context: this,
				success: function(data) {
					if (data != null) {
						response($.map(data.date, function(item) {
							return {
								label: item.value,
								value: item.value,
								id: item.id,
								pret: item.pret,
								um: item.um,
								cost: item.cost
							}
						}))
					};
				}
			});	
		},	
		minLength: 2,
		select: function( event, ui ) {	
			$("#operatiuneid").val( ui.item.id );
			$("#um").val( ui.item.um );
			$("#pret").val( ui.item.pret );
			$("#cost").val( ui.item.cost );
			//$("#det_valoare").val( $("#pret").val() * $("#cant").val()  );
			calcValoare();
		},
		change: function(event,ui)	{
	        if (ui.item==null)	{
	            //$(this).val('');
	            $("#operatiuneid").val('');
	            //$(this).focus();
	        }	        
	    }		 
	});	
	
	
	$( "#denumire" ).bind( "keyup", function() {
			$("#operatiuneid").val('');
	});
	
	disableIfChecked = function(elem){
        if ($(elem).is(':checked')) {
            $(elem).attr('disabled',true);
        }
    };		

	$('#cat').change(function(){
		$("#denumire").val('');
		$("#operatiuneid").val('');
		var tip_det = $('#cat').val();
		if (tip_det == 'mat') {
			$('#for_comanda').css({'display':'block'});
		}
		if (tip_det == 'man') {
			$('#for_comanda').css({'display':'none'});
		}
	});
	
	loadGridDetaliiLucrare();
	
	
});	

function loadGridDetaliiLucrare(){
	
	var dataTable = $('#gridDetaliiLucrare').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	        
        "ajax":{
        	url : req + 'loadGridDetaliiLucrare',
            type: "POST",
            data: function(d) {
            	d.lucrareid = $("#lucrareid").val()            	
	        }
        },
        "scrollY": calcDataTableHeight(),	           
        "dom": "BfrtiS",
        "deferRender": true,
        "responsive": true,
        "searching": true,
        "ordering": true,
        "bPaginate": true,
        "bAutoWidth": true,
        "columns": [
            {"data": "detaliuid"},
            {"data": "check"},
            {"data": "comanda"},
            {"data": "cat"},
            {"data": "angajatid"},
            {"data": "data"},
            {"data": "angajat"},
            {"data": "denumire"},
            {"data": "operatiuneid"},
            {"data": "um"},
            {"data": "cant"},
            {"data": "cost"},
            {"data": "pret"},
            {"data": "valoare"},
            {"data": "det_observatii"},
        ],	        
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [] },
			{ "bSearchable": false, "aTargets": [1,3] },
			{ "bVisible": false, "aTargets": [0,2,3,4,8,11,12,13] },
			{ "bAutoWidth": false, "aTargets": [1,14]},
			{ "className": "dt-body-center", "targets": [1, 2, 3, 9, 10]},
			{ "className": "dt-body-right", "targets": [11]},
			{ "sWidth": "200px", "aTargets": [7,14] },
			{ "sWidth": "100px", "aTargets": [7,14] },
			//{ "width": "50px", "targets": [0]},
		],	
		/*
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           {"visible": false, "targets":[0]},
           {"searchable": false, "targets": [0,2,4,6]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
        */
        responsive: {
            details: {                   
            }
        },
        "order": [
            [0, "desc"]
        ],
        "buttons": [
            { extend: 'print', 
          	  customize: function ( win ) {
                  $(win.document.body).find('table').addClass('compact')
                  $(win.document.body).addClass('print');
              },
              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
		  },
            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
          ],	     
    });
	
	var table = $('#gridDetaliiLucrare').DataTable();
	$('#gridDetaliiLucrare tbody').on('click', 'tr', function () {
		
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }
		
        var data = table.row(this).data();   
        //resetFormDetalii();
        //$("#lucrareid").val( data['lucrareid'] );
		//detaliiLucrare( $("#lucrareid").val() );
    });
}

	function loadGridDetaliiLucrare1() {	
		$("#gridDetaliiLucrare").flexigrid({
			url: req + 'LoadGridDetaliiLucrare',
			dataType: 'json',
			colModel : [				
				{display: 'Exec.', name : 'check', unit:'px', width : 30, sortable : false, align:'center', process:procMe},
				{display: 'detaliuid', name : 'detaliuid', unit:'px', width : 50, sortable : true, align: 'left', hide:true},	
				{display: 'cat', name : 'cat', width : 30, sortable : true, align: 'left', hide:true},
				{display: 'comanda', name : 'comanda', width : 30, sortable : true, align: 'left', hide:true},
				{display: 'angajatid', name : 'angajatid', width : 30, sortable : true, align: 'left', hide:true},
				{display: 'Data', name : 'data', width : 70, sortable : true, align: 'right'},
				{display: 'Angajat', name : 'angajat', width : 150, sortable : true, align: 'left'},
				{display: 'Denumire', name : 'denumire', width : 200, sortable : true, align: 'left'},
				{display: 'operatiuneid', name : 'operatiuneid', width : 300, sortable : true, align: 'left', hide:true},
				{display: 'UM', name : 'um', width : 30, sortable : true, align: 'center', },
				{display: 'Cant.', name : 'cant', width : 50, sortable : true, align: 'right', },
				{display: 'Cost', name : 'cost', width : 50, sortable : true, align: 'right'},
				{display: 'Pret', name : 'pret', width : 50, sortable : true, align: 'right', },
				{display: 'Valoare', name : 'valoare', width : 50, sortable : true, align: 'right', },
				{display: 'Observatii', name : 'det_observatii', width : 200, sortable : true, align: 'left', },
				],		
			sortname: "detaliuid",
			sortorder: "asc",
			usepager: true,
			useRp: false,
			rp: 50,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			nowrap: false,
			height:250,
			onSubmit: function(){ 
	        $('#gridDetaliiLucrare').flexOptions({params: [ 
  	                  	{name:'lucrareid', value: $("#lucrareid").val()},
  			        ]}); 
  			        return true; 
  		    },
  		    onSuccess: function (g, data, p) {
  			  $('#gridDetaliiLucrare .for_order').closest('tr').removeClass('erow').addClass('for_order');
  			  $('#gridDetaliiLucrare .for_delete').closest('tr').addClass('for_delete');
  			  if (tehnician == '1') $('#gridDetaliiLucrare').flexToggleCol(0,true).flexToggleCol(11,false);	 
  			  $('.pTotal').remove();
  			  //$('div:has(#gridDetaliiLucrare)').next('div').find('.pDiv2')[0].append('<div class="pGroup pTotal"><span class="pTotals">Total neexecutat: <input type="text" id="valTotal" readonly disabled style="width:100px;text-align:right;"/></span></div>');
  			  $('#detalii_lucrare').find('.pDiv2').append('<div class="pGroup pTotal"><span class="pTotals">Total neexecutat: <input type="text" id="valTotal" readonly disabled style="width:100px;text-align:right;"/></span></div>');
  			  $('#valTotal').val(data.total_neexecutat);
  			  
  			  return true;
  		    }
		})
		$('#gridDetaliiLucrare').flexReload();
	}
	
	$('#gridDetaliiLucrare').click(function(event){
		//$('#LucrareDetaliiForm').find('.form-group').removeClass('has-error');
		//$('#LucrareDetaliiForm').find('.tooltip.error').css({'display':'none'});
		resetFormEvent();
		$('#selectAngajat').css({'display':'none'});
		$('#for_comanda').css({'display':'none'});
		$('#comanda').attr('checked',false);
    	$('.trSelected', this).each( function(){    		
    		$("#detaliuid").val( $('td[abbr="detaliuid"] >div', this).text().trim() );
    		$("#l_angajatid").val( $('td[abbr="angajatid"] >div', this).text().trim() ).change();
    		//$("#comanda").val( $('td[abbr="comanda"] >div', this).text().trim() );
    		$("#cat").val( $('td[abbr="cat"] >div', this).text().trim() );
    		if ($('td[abbr="comanda"] >div', this).text().trim() == 1) $('#comanda').attr('checked', true);
    		$("#denumire").val( $('td[abbr="denumire"] >div', this).text().trim() );
    		$("#operatiuneid").val( $('td[abbr="operatiuneid"] >div', this).text().trim() );
    		$("#um").val( $('td[abbr="um"] >div', this).text().trim() );
    		$("#cost").val( $('td[abbr="cost"] >div', this).text().trim() );
    		$("#pret").val( $('td[abbr="pret"] >div', this).text().trim() );
    		$("#cant").val( $('td[abbr="cant"] >div', this).text().trim() );
    		$("#det_valoare").val( $('td[abbr="valoare"] >div', this).text().trim() );

    		var det_observatii = $('td[abbr="det_observatii"] >div', this).html().trim();    		
    		$("#det_observatii").val( det_observatii.replace(/&nbsp;/g, '').replace(/<br[^>]*>/g, '\n') );
    		
    		if ($('#cat').val() == 'man') $('#selectAngajat').css({'display':'block'});
    		if ($('#cat').val() == 'mat') $('#for_comanda').css({'display':'block'}); 
    		if ($('td[abbr="comanda"] >div', this).text().trim() == '1') $('#comanda').attr('checked', true);
    	})
	});
	
	function procMe( celDiv, id ) {
	    $( celDiv ).find('input[type=checkbox]').click( function() {
	    	//_log($(this).val());
	    	msgExecute($(this).val(), this);
	    });
	}
	
	function msgExecute(id, obiect) {	
		$('#exec_ID').val(id);
		$("#executeDetLucrare").dialog({
	        modal: true,
	        showTitle:false,
	        width: 500,
	        open: function(event, ui) {            
	            $('.ui-dialog-titlebar').removeClass('ui-corner-all').addClass('ui-corner-top');  
	            $("#data_executat").datepicker('enable');
	        } ,
	        close: function(event, ui) {
	        	$(obiect).attr('checked',false);
		    	$("#executeDetLucrare").dialog("destroy");
		   		$("#exec_accept").unbind('click');
		   		$("#exec_cancel").unbind('click');
		   		$("#data_executat").datepicker('disable');
	        },
	    }).show();
		
	    $("#exec_cancel").click(function(){
	    	$(obiect).attr('checked',false);
	    	$("#executeDetLucrare").dialog('close');
	    });
	    
	    $("#exec_accept").click(function(){
	    	$.ajax({
				type: "POST",
				url: req + 'executeDetLucrare',
				data: $('#executeDetLucrareForm').serialize(),//{ ID: id, data_executat: $("#data_executat").val()},
				dataType: "json",
				context: $('#executeDetLucrareForm'),
				success: function (message) {
					if (message.err != true) {	
						$('#gridDetaliiLucrare').flexReload();
						$("#valoare").val(message.valoare);
						$("#executeDetLucrare").dialog('close');
				    	disableIfChecked(obiect);
						//calculPlan();
					}
				}					
			}); 
	    });
	}
	
		
	$('#LucrareDetaliiForm_add').click(function(){
		resetFormDetalii();
	})
	
	
	$('#LucrareDetaliiForm_save').click(function(){		
		if ($('#lucrareid').val())	{			
			var addDetaliuId = false;			
			if (!$('#operatiuneid').val()){
				//permite adaugarea unui nou item in manopere/materiale
				if(confirm('Acesta manopera/material nu exista.\n\Doriti adaugarea lui?')){
					var addDetaliuId = true;
				}			
			}
						
			var Form = $("#LucrareDetaliiForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveDetaliiLucrare',
		        data: Form.serialize()+"&lucrareid="+$('#lucrareid').val()+"&addDetaliu="+addDetaliuId,
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridDetaliiLucrare').flexReload();
		        		$("#detaliuid").val(obj.detaliuid);
		        		$("#valoare").val(obj.valoare);
		        	}
		        }
		    }); 
		}
		else {
			alert('Nu aveti nici o comanda selectata sau salvata.');
		}
	})
	
	$('#LucrareDetaliiForm_delete').click(function(){
		if ($('#lucrareid').val())	{
			if ($(this).not('.cancel'))	{
				if(confirm('Doriti stergerea acestei inregistrari?')){
					var Form = $("#LucrareDetaliiForm");
					$.ajax({  
				        type: "POST",  
				        url: req + 'deleteDetaliiLucrare',
				        data: Form.serialize(),
				        context: this,
				        success: function (responseText){
				        	var obj = jQuery.parseJSON(responseText);
				        	if(obj.err != true) {
				        		$('#gridDetaliiLucrare').flexReload();
				        		$("#valoare").val(obj.valoare);
				        		resetFormDetalii();
				        	}
				        }
				    });
				}
			}
		}
		else {
			alert('Nu aveti nici o comanda selectata sau salvata.');
		}
	})
	
	
	$("#pret, #cant").keyup(function(){
		calcValoare();
	});	
	
	function calcValoare() {
		serv = $('#cant').val().replace(',', '.');
		pret = $('#pret').val().replace(',', '.');
		val = serv * pret;
		$('#det_valoare').val(val.toFixed(2));
	}
	
	function resetFormDetalii(){
		resetareForm("LucrareDetaliiForm");
		//$("#LucrareDetaliiForm").get(0).reset();
		//$("#comanda").attr('checked', false);
		$('#selectAngajat').css({'display':'none'});
		//$('#LucrareDetaliiForm').find('.form-group').removeClass('has-error');
		//$('#LucrareDetaliiForm').find('.tooltips.error').css({'display':'none'});
		$('#gridDetaliuLucrare').find('.trSelected').removeClass('trSelected');
	}
	