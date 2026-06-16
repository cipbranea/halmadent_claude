$(document).ready(function(){		
	
	loadGridClienti();
	loadGridAdrese();
	//loadGridLucrari();	
	//loadGridSolicitari();	

	
	//$('#gridClienti').find('tbody').addClass('loading');

	/*
	var dtable = $("#gridClienti").dataTable().api();
_log(dtable);
	// Grab the datatables input box and alter how it is bound to events
	$('#gridClienti').find(".dataTables_filter input")
	    .unbind() // Unbind previous default bindings
	    .bind("keyup", function(e) { // Bind our desired behavior
	    	_log('binf');
	        // If the length is 3 or more characters, or the user pressed ENTER, search
	        if(this.value.length >= 3 || e.keyCode == 13) {
	            // Call the API search function
	        	_log('3');
	            dtable.search(this.value).draw();
	        }
	        // Ensure we clear the search if they backspace far enough
	        if(this.value == "") {
	            dtable.search("").draw();
	        }
	        return;
	    });
	 	
	
	var oTable = $("#gridClienti").dataTable().api();
	
	$(document).on('keyup', "input[type='search']", function(){
	    //var oTable = $('#gridClienti').dataTable();
	    //oTable.fnFilter($(this).val());
	    $(this).unbind()
	    .bind("keyup", function(e) { // Bind our desired behavior
	        // If the length is 3 or more characters, or the user pressed ENTER, search
	    	_log($(this).val());
	        if($(this).val().length >= 3 || e.keyCode == 13) {
	        	_log('binf');
	            // Call the API search function
	            oTable.search(this.value).draw();
	        	//oTable.fnFilter($(this).val());
	        }
	        // Ensure we clear the search if they backspace far enough
	        if(this.value == "") {
	            oTable.search("").draw();
	        }
	        return;
	    });
	    
	    //_log($(this).val());
	});
*/
	/*
	// Grab the datatables input box and alter how it is bound to events
	$("#gridClienti_filter").find('input').val('test');
	
	$("#gridClienti .dataTables_filter input")
	    .unbind() // Unbind previous default bindings
	    .bind("input", function(e) { // Bind our desired behavior
	        // If the length is 3 or more characters, or the user pressed ENTER, search
	        if(this.value.length >= 3 || e.keyCode == 13) {
	            // Call the API search function
	            dtable.search(this.value).draw();
	        }
	        // Ensure we clear the search if they backspace far enough
	        if(this.value == "") {
	            dtable.search("").draw();
	        }
	        return;
	    });
	    */
	
});

	function calcDataTableHeight() {
		return $(window).height() * 55 / 100;
	}

	function loadGridClienti(){
		//datatable
		var dataTable = $('#gridClienti').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
	        "ajax":{
	        	url : req + 'loadGridClienti',
	            type: "POST",
	        },
	        "scrollY": 500,//calcDataTableHeight(),	           
            "dom": "BfrtiS",
            "deferRender": true,
            "scroller": true, 
            /*
            "scroller": {
                serverWait: 500
            },
            */
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        //"paginate": true,
	        "bPaginate": true,
	        "columns": [
	              /*       
                {"data": "clientid", "name": "clientid"},
                {"data": "nume", "name": "nume"},
                {"data": "cif", "name": "cif"},
                {"data": "adresa", "name": "adresa"},
                {"data": "localitate", "name": "localitate"},
                {"data": "reprezentant", "name": "reprezentant"},
                {"data": "telefon", "name": "reprezentant"}
              */
	            {"data": "clientid"},
                {"data": "nume"},
                {"data": "cif"},
                {"data": "adresa"},
                {"data": "localitate"},
                {"data": "reprezentant"},
                {"data": "telefon"} 
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [] },
				{ "bSearchable": false, "aTargets": [0] },
				{ "bVisible": false, "aTargets": [] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2, 3]},
				{ "className": "dt-body-right", "targets": []},
				//{ "width": "50px", "targets": [0]},
			],
			/*
			"columnDefs": [
               { "width": "10%", "targets": [0,1,2] },
               { responsivePriority: 1, targets: 0 },
               { responsivePriority: 2, targets: -1 }
            ],
            */
            responsive: {
                details: {                   
                }
            },
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
				{ className: 'btn btn-primary btn-success btn-sm', text:'Import SAGA', titleAttr: 'Import SAGA',
					action: function ( e, dt, node, config ) {
				        importClientiSaga();
				    }
				}
	            /*
	            { extend: 'print', 
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			  },
	            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'}
	          */
	          ],
	          initComplete: function() {
	              $('#gridClienti_filter input').unbind();
	              $('#gridClienti_filter input').bind('keyup', function(e) {
	                  if(e.keyCode == 13) {
	                	  dataTable.search(this.value).draw();
	                  }
	              });
	          },
	    });
		
		//$("#gridClienti_filter input[type='search']").unbind();
		
		var table = $('#gridClienti').DataTable();
		$('#gridClienti tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        resetareForm('ClientForm');
	        $("#clientid").val( data['clientid'] );
	        crmLoadProfil(data['clientid']);
	        $("#cli_clientid").val( data['clientid'] );
	        $("#client_name").text( data['nume'] );
	        detaliiClient( $("#cli_clientid").val() );   
			$('#gridAdrese').DataTable().ajax.reload();
	        $("#adresaid").val('');
	        //getClient();

	    });
	}
	
	function loadGridAdrese(){
		//datatable
		var dataTableAdrese = $('#gridAdrese').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
	        "ajax":{
	        	url : req + 'loadGridAdrese',
	            type: "POST",
	            data: function(d) {
		            d.clientid = $("#cli_clientid").val()
		        }
	        },
	        "scrollY": 200,//calcDataTableHeight(),	           
            "dom": "BfrtiS",
            "deferRender": true,
            "scroller": true, 
	        "responsive": false,
	        "searching": false,
	        "ordering": true,
	        //"paginate": true,
	        "bPaginate": true,
	        "columns": [
	            {"data": "adresaid"},
                {"data": "adresa1", "width": 200, className: "col-wraps"},
                {"data": "adresa2", className: "col-wraps"},
                {"data": "strada", className: "col-wraps"},
                {"data": "nr"},
                {"data": "bl"},
                {"data": "sc"},
                {"data": "ap"},
                {"data": "localitate"},
                {"data": "judet"},
                {"data": "codpost"},
                {"data": "telefon"},
                {"data": "gps"}
	        ],
	        "aoColumnDefs": [
	        	/*
				{ "bSortable": false, "aTargets": [] },
				{ "bSearchable": false, "aTargets": [0] },
				{ "bVisible": false, "aTargets": [0] },
				//{ "bAutoWidth": false, "aTargets": [1]},
				//{ "className": "dt-body-center", "targets": [2, 3]},
				{ "className": "dt-body-right", "targets": []},
				{ "width": "250", "targets": [1,2]},
				*/
			],
            responsive: {
                details: {                   
                }
            },
	        "order": [
	            [0, "asc"]
	        ],
	        "buttons": [
				{ className: 'btn btn-primary btn-outlines btn-sm', text:'<i class="fa fa-save fa-lg"></i>', titleAttr: 'Salveaza',
					action: function ( e, dt, node, config ) {
				        //importClientiSaga();
						if( $("#adresaid").val() != "" ) {
							$('#editAdresa').modal('show');
						} else{
							alert("Nu ati selectat nici o adresa pentru modificare.");
						}
				    }
				},
				{ className: 'btn btn-danger btn-outlines btn-sm', text:'<i class="fa fa-times fa-lg"></i>', titleAttr: 'Sterge adresa',
					action: function ( e, dt, node, config ) {
						if( $("#adresaid").val() != "" ) {
							if(confirm('Doriti stergerea acestei inregistrari?')){
								$.ajax({  
							        type: "POST",  
							        url : web_path + lang + '/info-clienti/ajax/deleteAdresa',
							        data: 'adresaid=' + $('#adresaid').val(),
							        success: function (responseText){	        	
							        	var obj = jQuery.parseJSON(responseText);
							        	if(obj.err != true) {
							        		$('#gridAdrese').DataTable().ajax.reload();
							        	}
							        }        
							    }); 
							}
						} else{
							alert("Nu ati selectat nici o adresa pentru stergere.");
						}
				    }				
				}
	          ]
	    });
		
		var table = $('#gridAdrese').DataTable();
		$('#gridAdrese tbody').on('click', 'tr', function () {
			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        var data = table.row(this).data();
	        $("#ad_clientid").val( $("#cli_clientid").val() );
	        $("#adresaid").val(data['adresaid']);
	    });
	}
		
	function detaliiClient(clientid) {
		$.ajax({  
	        type: "POST",  
	        url: req + 'getClientDetails',
	        context: this,
	        data: 'clientid=' + clientid,

	        success: function (responseText){	        	
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
		            $.each(obj.rows, function (name, val) {
		            
		            	var $el = $('[name="cli_'+name+'"]'),
					        type = $el.attr('type');
		            	
		            	if (name == 'pj') $('#cli_pj-' + val).prop('checked', true);
		                if (name == 'urban') $('#cli_urban-' + val).prop('checked', true);
		                if (name == 'rate') $('#cli_star').rateit('value', val);
		                //$.uniform.update();
		                
					    switch(type){
					        case 'checkbox':
					        	var $ele = $('[name="cli_'+name+'"][value="'+val+'"]');
					        	$ele.prop('checked', true);
					        	//$.uniform.update($ele);
					            break;
					        case 'radio':
					            $el.filter('[value="'+val+'"]').attr('checked', 'checked');
					            break;
					        default:
					            $el.val(val);
					    }
		            
		                //$('#cli_' + field).val( value );
		                //if (field == 'pj') $('#cli_pj-' + value).attr('checked',true);
		                //if (field == 'urban') $('#cli_urban-' + value).attr('checked',true);
		            });
		            
		            //$('#gridLucrari').DataTable().ajax.reload();
		            //$('#gridSolicitari').DataTable().ajax.reload();
		            //$('#gridPlati').DataTable().ajax.reload();
		           // $('#gridConfigClient').DataTable().ajax.reload();
	        	}
	        }
	        
	    }); 
	}
	
	$('#ClientForm_add').click(function(){
		resetareForm("ClientForm");
	})

	$('#ClientForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#cli_clientid').val()){
				$('#mesaj_stergere').html('');
					DeleteClient();	
				$( this ).dialog( "close" );			
			}
			else {
				alert('Nu ati selectat nici un client pentru stergere');
			}
		}
	})
	

	function DeleteClient() {	
		var content = $('#msgDelete');
		$(content).dialog({
			resizable: false,
			//height:140,
			modal: true,
			buttons: {
				"Sterge": function() {
					$.ajax({
						type: "POST",
						url: req + 'DeleteClient',
						dataType: "json",
						context: this,
						data: "clientid=" + $('#cli_clientid').val(),
						success: function(obj){
							//var obj = jQuery.parseJSON(responseText);
				        	if(obj.err != true) {
								$("#ClientForm").get(0).reset();
								$('#gridClienti').flexReload();		
				        	}
						}
					});
					$( this ).dialog( "close" );			
				},
				"Renunta": function() {
					$( this ).dialog( "close" );
				}
			},
			open:	function(event, ui) { 
				$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('btn-primary');
				$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('btn-danger');
	        }
		});
	}
	

	function loadGridLucrari(){
		var lucrari_dataTable = $('#gridLucrari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	               
	        "ajax":{
	        	url : req + 'LoadGridLucrari',
	            type: "POST",
	            data: function(d) {
	                d.clientid = $("#cli_clientid").val()
	            }
	        },
	        "scrollY": calcDataTableHeight(),	 
	        //"scrollX": true,
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "autoWidth": true,
	        //"select": false,
	        "columns": [
                {"data": "detaliuid", "width": "50px", "className": "dt-body-center", responsivePriority: 1},
                {"data": "contract", "width": "50px", responsivePriority: 2},
                {"data": "data", "width": "50px", responsivePriority: 3},
                {"data": "nrlucrare", "width": "50px", "className": "dt-body-center"},
                {"data": "denumire"},
                {"data": "cant", "width": "50px"},
                {"data": "pret", "width": "50px"},
                {"data": "valoare_det", "width": "50px"},
                {"data": "tehnicieni"}                
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [8] },
				{ "bSearchable": false, "aTargets": [1,8] },
				{ "className": "dt-body-right", "targets": [5,6,7]},
			],
	        "order": [
	            [0, "asc"]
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
            "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
	    });
	}
	
	function loadGridPlati(){
		var lucrari_dataTable = $('#gridPlati').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	               
	        "ajax":{
	        	url: web_path + lang +'/fisa_client/ajax/LoadPlatiGrid',
	            type: "POST",
	            data: function(d) {
	                d.clientid = $("#cli_clientid").val()
	            }
	        },
	        "scrollY": calcDataTableHeight(),	           
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "columns": [
                {"data": "datachit", "width": "50px", "className": "dt-body-center", responsivePriority: 1},
                {"data": "tipchit", "width": "50px", responsivePriority: 2},
                {"data": "chitanta", "width": "50px", responsivePriority: 3},
                {"data": "incasat", "width": "50px"}                
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [8] },
				//{ "bSearchable": false, "aTargets": [1,8] },
				{ "className": "dt-body-right", "targets": [3]},
			],
	        "order": [
	            [0, "asc"]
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
            "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
	    });
	}
	
	
	function loadGridSolicitari(){
		//_log('lucrari');
		var solicitari_dataTable = $('#gridSolicitari').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	               
	        "ajax":{
	        	url : req + 'LoadGridSolicitari',
	            type: "POST",
	            data: function(d) {
	                d.clientid = $("#cli_clientid").val()
	            }
	        },
	        "scrollY": calcDataTableHeight(),	           
            //dom: "Bfrtip",//"BfrtiS",
            "deferRender": true,
	        "responsive": true,
	        "searching": true,
	        "ordering": true,
	        "bPaginate": true,
	        "columns": [
                {"data": "solicitareid", "width": "50px", "className": "dt-body-center", responsivePriority: 1},
                {"data": "status", "width": "50px", responsivePriority: 2, "className": "dt-body-center"},
                {"data": "solData", "width": "50px", responsivePriority: 3},
                {"data": "urgenta", "width": "50px", "className": "dt-body-center"},
                {"data": "adresa"},
                {"data": "deranjament", "width": "50px"},
                {"data": "solicitant", "width": "50px"},
                {"data": "tel_solicitant", "width": "50px"},
                {"data": "remediere"},
                {"data": "observatii"}                
	        ],
	        "aoColumnDefs": [
				{ "bSortable": false, "aTargets": [1,3] },
				{ "bSearchable": false, "aTargets": [1,3] },
				//{ "className": "dt-body-right", "targets": [5,6,7]},
			],
	        "order": [
	            [0, "asc"]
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
            "dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
	    });
	}
	
	function importClientiSaga(){
		$.ajax({
	        type: "POST",
	        url: req + 'importClientiSaga',
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		alert('Import finalizat.');
	        	}
	        }
	    });
	}

// =============================================
// CRM PROFIL
// =============================================

var crmMedici      = [];
var crmEchipamente = [];

var CRM_BRANDS = {
    'Unit dentar':      ['A-dec','Anthos','Belmont','Castellini','Cefla','Diplomat','DentsplySirona','KaVo','Planmeca','Stern Weber','Altul'],
    'Autoclav':         ['Enbio','Euronda','MELAG','Mocom','SciCan','Tuttnauer','W&H','Altul'],
    'Compresor':        ['Cattani','EKOM','Gentilin','JUN-AIR','Metasys','Werther','Altul'],
    'Radiologie':       ['Carestream','DEXIS','DurrDental','MyRay','NewTom','Owandy','Planmeca','Vatech','Altul'],
    'Aspirator':        ['Cattani','DentalEZ','Gnatus','Ritter','Altul'],
    'Scanner intraoral':['3Shape','Carestream','iTero','Medit','Shining3D','Altul'],
    'Microscop':        ['CJ-Optik','Leica','Seiler','ZEISS','Altul'],
    'Piesa de mana':    ['Bien-Air','KaVo','NSK','W&H','Woodpecker','Altul'],
    'Altul':            ['Altul']
};

var CRM_FURNIZORI = ['Halmadent','Dentstore','Dentex','Dentotal','DDI','HTP','Labo Shop','Medical Partner','Nastimed','Poka','Simple&Smart','Sitea','Terra Dent','Upex','Altul'];

function crmInit() {
    $('#tab_crm_nav').show();
}

function crmLoadProfil(clientid) {
    if( !clientid ) return;

    $('#crm_clientid').val(clientid);
    $('#CrmForm')[0].reset();
    $('#crm_specializari_val').val('');
    $('#crm_specializari_tags .crm-spec-tag').removeClass('btn-primary').addClass('btn-light');
    crmMedici = []; crmRenderMedici();
    crmEchipamente = []; crmRenderEchipamente();
    $('#crm_vizite_tbody').html('');
    crmSetScorBadge(0);
    $('#crm_loading').show();

    $.post(req + 'getCrmProfil', { clientid: clientid }, function(resp) {
        $('#crm_loading').hide();

        if( resp.err ) return;

        var p = resp.profil;

        if( p ){
            var form = $('#CrmForm');
            $.each(p, function(k, v){
                form.find('[name="' + k + '"]').val(v);
            });
            if( p.lead_status ) form.find('[name="crm_lead_status"]').val(p.lead_status);

            crmSetSpecializari(p.specializari);
            $('#crm_score_live').text(p.score);
            crmSetScorBadge(parseInt(p.score));
        }

        crmMedici = resp.medici || [];
        crmRenderMedici();

        crmEchipamente = resp.echipamente || [];
        crmRenderEchipamente();

        crmRenderVizite(resp.vizite || []);

        if( resp.vizite && resp.vizite.length > 0 ){
            var v = resp.vizite[0];
            $('#crm_ultima_vizita').text(v.data_vizita ? v.data_vizita.substr(0,10) : '-');
            $('#crm_ultima_vizita_agent').text(v.angajat_nume || '-');
        }

        crmRecalcScore();
    }, 'json').fail(function(){
        $('#crm_loading').hide();
    });
}

function crmSetSpecializari(val) {
    var tags = val ? val.split(',').map(function(s){ return s.trim(); }) : [];
    var known  = [];

    $('#crm_specializari_tags .crm-spec-tag').each(function(){
        var btnVal = $(this).data('val');
        if( tags.indexOf(btnVal) >= 0 ){
            $(this).addClass('btn-primary').removeClass('btn-light');
            known.push(btnVal);
        } else {
            $(this).removeClass('btn-primary').addClass('btn-light');
        }
    });

    var altele = [];
    tags.forEach(function(t){
        if( known.indexOf(t) < 0 && t ) altele.push(t);
    });
    $('#crm_specializari_altele').val(altele.join(', '));
    crmUpdateSpecializariHidden();
}

function crmUpdateSpecializariHidden() {
    var selected = [];
    $('#crm_specializari_tags .crm-spec-tag.btn-primary').each(function(){
        selected.push($(this).data('val'));
    });
    var altele = $('#crm_specializari_altele').val().trim();
    if( altele ) selected.push(altele);
    $('#crm_specializari_val').val(selected.join(','));
}

function crmRenderMedici() {
    var html = '';
    crmMedici.forEach(function(m, idx){
        if( m._delete ) return;
        html += '<tr data-idx="' + idx + '">' +
            '<td><input type="text" class="form-control" value="' + (m.nume||'') + '" data-field="nume"></td>' +
            '<td><input type="text" class="form-control" value="' + (m.specialitate||'') + '" data-field="specialitate"></td>' +
            '<td><input type="text" class="form-control" value="' + (m.telefon||'') + '" data-field="telefon"></td>' +
            '<td><input type="text" class="form-control" value="' + (m.email||'') + '" data-field="email"></td>' +
            '<td><select class="form-control" data-field="activ">' +
                '<option value="1"' + (m.activ != '0' ? ' selected' : '') + '>Da</option>' +
                '<option value="0"' + (m.activ == '0' ? ' selected' : '') + '>Nu</option>' +
            '</select></td>' +
            '<td><button type="button" class="btn btn-danger btn-xs crm-del-medic"><i class="fa fa-trash"></i></button></td>' +
        '</tr>';
    });
    $('#crm_medici_tbody').html(html);
}

function crmRenderEchipamente() {
    var html = '';
    crmEchipamente.forEach(function(e, idx){
        if( e._delete ) return;

        var tipOpts = '<option value="">- tip -</option>';
        Object.keys(CRM_BRANDS).forEach(function(t){
            tipOpts += '<option value="' + t + '"' + (e.tip === t ? ' selected' : '') + '>' + t + '</option>';
        });

        var brands = CRM_BRANDS[e.tip] || [];
        var brandOpts = '<option value="">- brand -</option>';
        brands.forEach(function(b){
            brandOpts += '<option value="' + b + '"' + (e.brand === b ? ' selected' : '') + '>' + b + '</option>';
        });

        var furnOpts = '<option value="">- furnizor -</option>';
        CRM_FURNIZORI.forEach(function(f){
            furnOpts += '<option value="' + f + '"' + (e.furnizor === f ? ' selected' : '') + '>' + f + '</option>';
        });

        html += '<tr data-idx="' + idx + '">' +
            '<td><select class="form-control crm-echip-tip" data-field="tip" style="min-width:120px;">' + tipOpts + '</select></td>' +
            '<td><select class="form-control crm-echip-brand" data-field="brand" style="min-width:100px;">' + brandOpts + '</select></td>' +
            '<td><input type="text" class="form-control" value="' + (e.model||'') + '" data-field="model" style="min-width:80px;"></td>' +
            '<td><input type="number" class="form-control" value="' + (e.an||'') + '" data-field="an" style="width:70px;"></td>' +
            '<td><select class="form-control" data-field="stare">' +
                '<option value="">-</option>' +
                ['Buna','Medie','Rea'].map(function(s){ return '<option value="' + s + '"' + (e.stare === s ? ' selected' : '') + '>' + s + '</option>'; }).join('') +
            '</select></td>' +
            '<td><select class="form-control crm-score-echip" data-field="multumit">' +
                '<option value="">-</option>' +
                '<option value="Da"' + (e.multumit === 'Da' ? ' selected' : '') + '>Da</option>' +
                '<option value="Nu"' + (e.multumit === 'Nu' ? ' selected' : '') + '>Nu</option>' +
            '</select></td>' +
            '<td><select class="form-control" data-field="furnizor" style="min-width:100px;">' + furnOpts + '</select></td>' +
            '<td><select class="form-control" data-field="multumire_furnizor">' +
                '<option value="">-</option>' +
                ['Multumit','Neutru','Nemultumit'].map(function(s){ return '<option value="' + s + '"' + (e.multumire_furnizor === s ? ' selected' : '') + '>' + s + '</option>'; }).join('') +
            '</select></td>' +
            '<td><button type="button" class="btn btn-danger btn-xs crm-del-echip"><i class="fa fa-trash"></i></button></td>' +
        '</tr>';
    });
    $('#crm_echip_tbody').html(html);
}

function crmRenderVizite(vizite) {
    var html = '';
    vizite.forEach(function(v){
        var scor = parseInt(v.score_vizita);
        var cls = scor >= 60 ? 'danger' : (scor >= 35 ? 'warning' : 'default');
        html += '<tr>' +
            '<td>' + (v.data_vizita ? v.data_vizita.substr(0,16) : '') + '</td>' +
            '<td>' + (v.angajat_nume || '') + '</td>' +
            '<td>' + (v.sectiuni_modificate || '') + '</td>' +
            '<td><span class="label label-' + cls + '">' + scor + '</span></td>' +
        '</tr>';
    });
    $('#crm_vizite_tbody').html(html || '<tr><td colspan="4" class="text-center text-muted">Nicio vizita inregistrata</td></tr>');
}

function crmRecalcScore() {
    var score = 0;

    if( $('[name="locatii_noi"]').val() === 'Da' )       score += 20;
    if( $('[name="angajeaza_medici"]').val() === 'Da' )  score += 10;
    if( $('[name="furnizor_unic"]').val() === 'Da' )     score += 10;
    if( $('[name="satisfactie_service"]').val() === 'Nemultumit' ) score += 15;

    var nemultumite = 0;
    $('#crm_echip_tbody tr').each(function(){
        if( $(this).find('[data-field="multumit"]').val() === 'Nu' ) nemultumite++;
    });
    score += Math.min(nemultumite * 10, 30);

    $('#crm_score_display').text(score);
    $('#crm_score_live').text(score);
    crmSetScorBadge(score);
    return score;
}

function crmSetScorBadge(score) {
    var cls, label;
    if( score >= 60 )      { cls = 'danger';  label = 'A'; }
    else if( score >= 35 ) { cls = 'warning'; label = 'B'; }
    else                   { cls = 'default'; label = 'C'; }

    var badge = score + ' ' + label;
    $('#crm_score_badge').attr('class', 'label label-' + cls).text(badge);
    $('#crm_clasificare_badge').attr('class', 'label label-' + cls).text(label);
    $('#crm_clasificare_display').attr('class', 'label label-' + cls).text(label);
}

function crmSyncArraysFromDOM() {
    $('#crm_medici_tbody tr').each(function(){
        var idx = parseInt($(this).data('idx'));
        if( isNaN(idx) || !crmMedici[idx] ) return;
        $(this).find('[data-field]').each(function(){
            crmMedici[idx][$(this).data('field')] = $(this).val();
        });
    });

    $('#crm_echip_tbody tr').each(function(){
        var idx = parseInt($(this).data('idx'));
        if( isNaN(idx) || !crmEchipamente[idx] ) return;
        $(this).find('[data-field]').each(function(){
            crmEchipamente[idx][$(this).data('field')] = $(this).val();
        });
    });
}

// ---- EVENT HANDLERS ----

$(document).on('click', '.crm-spec-tag', function(){
    $(this).toggleClass('btn-primary btn-light');
    crmUpdateSpecializariHidden();
});

$(document).on('change', '#crm_specializari_altele', function(){
    crmUpdateSpecializariHidden();
});

$(document).on('change', '.crm-score-field, .crm-score-echip', function(){
    crmRecalcScore();
});

$(document).on('change', '.crm-echip-tip', function(){
    var tip    = $(this).val();
    var row    = $(this).closest('tr');
    var brands = CRM_BRANDS[tip] || ['Altul'];
    var opts   = '<option value="">- brand -</option>';
    brands.forEach(function(b){ opts += '<option value="' + b + '">' + b + '</option>'; });
    row.find('.crm-echip-brand').html(opts);
    crmRecalcScore();
});

$(document).on('click', '#crm_add_medic', function(){
    crmSyncArraysFromDOM();
    crmMedici.push({ medic_id: 0, nume: '', specialitate: '', telefon: '', email: '', activ: 1 });
    crmRenderMedici();
});

$(document).on('click', '.crm-del-medic', function(){
    var idx = parseInt($(this).closest('tr').data('idx'));
    if( crmMedici[idx] ){
        crmMedici[idx]._delete = true;
        crmRenderMedici();
    }
});

$(document).on('click', '#crm_add_echip', function(){
    crmSyncArraysFromDOM();
    crmEchipamente.push({ echipament_id: 0, tip: '', brand: '', model: '', an: '', stare: '', multumit: '', furnizor: '', multumire_furnizor: '' });
    crmRenderEchipamente();
    crmRecalcScore();
});

$(document).on('click', '.crm-del-echip', function(){
    var idx = parseInt($(this).closest('tr').data('idx'));
    if( crmEchipamente[idx] ){
        crmEchipamente[idx]._delete = true;
        crmRenderEchipamente();
        crmRecalcScore();
    }
});

$(document).on('click', '#crm_save_btn', function(){
    var clientid = $('#crm_clientid').val();
    if( !clientid ){ alert('Selecteaza un client mai intai.'); return; }

    crmSyncArraysFromDOM();
    crmUpdateSpecializariHidden();

    var formData = $('#CrmForm').serializeArray();
    formData.push({ name: 'medici_json',      value: JSON.stringify(crmMedici) });
    formData.push({ name: 'echipamente_json', value: JSON.stringify(crmEchipamente) });

    $('#crm_save_btn').prop('disabled', true);
    $('#crm_save_msg').text('Se salveaza...').show();

    $.post(req + 'saveCrmProfil', formData, function(resp){
        $('#crm_save_btn').prop('disabled', false);
        if( resp.err ){
            $('#crm_save_msg').text('Eroare: ' + resp.msg).css('color','red');
        } else {
            $('#crm_save_msg').text('Salvat!').css('color','green');
            crmSetScorBadge(resp.score);
            setTimeout(function(){ $('#crm_save_msg').fadeOut(); }, 3000);
            crmLoadProfil(clientid);
        }
    }, 'json').fail(function(){
        $('#crm_save_btn').prop('disabled', false);
        $('#crm_save_msg').text('Eroare de comunicare.').css('color','red');
    });
});

$(document).on('click', '#tab_crm_nav a', function(){
    var clientid = $('#clientid').val();
    if( clientid ) crmLoadProfil(clientid);
});
