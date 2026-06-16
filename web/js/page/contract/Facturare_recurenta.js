$(document).ready(function(){

	if($('#gridFacturare').length == 0) return;

	loadGridFacturare();
	loadGridIstoricFacturi();
	SearchClientFact();

});

	function calcDataTableHeightFact() {
		return $(window).height() * 30 / 100;
	}


	// =============================================
	// AUTOCOMPLETE CLIENT
	// =============================================
	function SearchClientFact(){
		$( "#numeclient_fact" ).autocomplete({
			source: function( request, response ) {
				$.ajax({
					type: "POST",
					url: web_path + lang + '/info-clienti/ajax/searchClient',
					dataType: "json",
					data: {search_key: request.term},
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
				$("#clientid_fact").val( ui.item.desc );
			},
			change: function(event,ui)	{
	        if (ui.item==null)	{
	            $(this).val('');
	            $("#clientid_fact").val('');
	            $(this).focus();
	            }
	        }
		});
	}


	// =============================================
	// DATATABLE - LISTA CONTRACTE FACTURARE
	// =============================================
	function loadGridFacturare(){

		var dataTable = $('#gridFacturare').DataTable({
	        "processing": true,
	        "serverSide": true,
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        "ajax":{
	        	url : req + 'LoadGridFacturare',
	            type: "POST",
	            data: function(d) {
	                d.status_filter = $("#filter_status").val()
	            }
	        },
	        "scrollY": 250,
            "dom": "ZBfrtiS",
            "deferRender": true,
            "colReorder": true,
	        "columns": [
                {title:"Id", data: "contract_facturare_id", className: "dt-body-right"},
	            {title:"Nr. Contract", data: "nrcontract"},
	            {title:"Client", data: "client"},
	            {title:"Val. Contract (EUR)", data: "valoare_contract_eur", className: "dt-body-right"},
	            {title:"Rata (EUR)", data: "valoare_rata_eur", className: "dt-body-right"},
	            {title:"Rate total", data: "nr_rate_total", className: "dt-body-center", bSearchable: false},
	            {title:"Rata start", data: "nr_rata_start", className: "dt-body-center", bSearchable: false},
	            {title:"Emise", data: "nr_rate_emise", className: "dt-body-center", bSearchable: false},
	            {title:"Ramase", data: "nr_rate_ramase", className: "dt-body-center", bSearchable: false},
	            {title:"Status", data: "status_contract", className: "dt-body-center", bSearchable: false},
	            {title:"Ultima factura", data: "data_ultima_factura", bSearchable: false},
	            {title:"Cont", data: "cont_contabil", bSearchable: false},
	            {title:"Contractid", data: "contractid", bSearchable: false}
	        ],
	        "columnDefs": [
               {"visible": false, "searchable": false, "targets": [0, 11, 12]}
            ],
	        "order": [
	            [0, "desc"]
	        ],
	        "buttons": [
				/*
	            { extend: 'print',
	          	  customize: function ( win ) {
	                  $(win.document.body).find('table').addClass('compact')
	                  $(win.document.body).addClass('print');
	              },
	              className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste',
			    },
				*/
	            { extend: 'pdf', className: 'btn btn-outline-success', text:'<i class="fa fa-file-pdf-o fa-lg"></i>', titleAttr: 'Descarca pdf'},
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
	            { extend: 'colvis', className: 'btn btn-outline-dark', text: 'Columns'},
	            { text: 'Reload', className: 'btn default',
	                action: function ( e, dt, node, config ) {
	                    dt.ajax.reload();
	                }
	            }
	        ],
	    });

		var table = $('#gridFacturare').DataTable();
		$('#gridFacturare tbody').on('click', 'tr', function () {
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	            table.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }
	        var data = table.row(this).data();
   	        resetareForm('ContractFactForm');
	        $("#contract_facturare_id").val( data['contract_facturare_id'] );
			detaliiContractFact( data['contract_facturare_id'] );
			$('#gridIstoricFacturi').DataTable().ajax.reload();
	    });

	    // search custom
	    $('#gridFacturare_search').bind('keyup', function(e) {
	        if(e.keyCode == 13) {
	        	$('#gridFacturare').DataTable().search( this.value ).draw();
	        }
	    });

	    // filtru status
	    $('#filter_status').on('change', function(){
	    	$('#gridFacturare').DataTable().ajax.reload();
	    });
	}


	// =============================================
	// DETALII CONTRACT FACTURARE (populate form)
	// =============================================
	function detaliiContractFact(id) {
		$.ajax({
	        type: "POST",
	        url: req + 'getContractFacturare',
	        context: this,
	        data: 'contract_facturare_id=' + id,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.rows) {
		            $.each(obj.rows, function (field, value) {
		            	if ( value ){
		            		value = '' + value;
		            	};
		            	$('#' + field).val( value );
		            });
					// populate form fields cu sufixul _fact
		            $('#nrcontract_fact').val(obj.rows.nrcontract);
		            $('#clientid_fact').val(obj.rows.clientid);
		            $('#contractid_fact').val(obj.rows.contractid);
		            $('#observatii_fact').val(obj.rows.observatii);
		            $('#numeclient_fact').val(obj.rows.numeclient);
		            $('#fact_client_name').text(obj.rows.numeclient);
		            // populate info panel
		            $('#info_rate_emise').text(obj.rows.nr_rate_emise);
		            $('#info_rate_total').text(obj.rows.nr_rate_total);
		            $('#info_rate_ramase').text(obj.rows.nr_rate_ramase);
		            $('#info_status').text(obj.rows.status_contract);
		            $('#info_ultima_factura').text(obj.rows.data_ultima_factura || '-');
		            $('#new_status').val(obj.rows.status_contract);
	        	}
	        }
	    });
	}


	// =============================================
	// DATATABLE - ISTORIC FACTURI (DETAIL GRID)
	// =============================================
	function loadGridIstoricFacturi(){

		var dataTable = $('#gridIstoricFacturi').DataTable({
	        "processing": true,
	        "serverSide": true,
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
	        "ajax":{
	        	url : req + 'LoadGridIstoricFacturi',
	            type: "POST",
	            data: function(d) {
	                d.contract_facturare_id = $("#contract_facturare_id").val()
	            }
	        },
			"scrollY": 400,
	        "scrollX": true,
	        "dom": 'ZBfrtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": true,
	        "columns": [
                {title:"Id", data: "factura_rec_id", className: "dt-body-right"},
	            {title:"Nr. rata", data: "nr_rata", className: "dt-body-center"},
	            {title:"Data factura", data: "data_factura"},
	            {title:"EUR", data: "valoare_eur", className: "dt-body-right"},
	            {title:"Curs", data: "curs_eur_ron", className: "dt-body-right"},
	            {title:"RON", data: "valoare_ron", className: "dt-body-right"},
	            {title:"Export Saga", data: "status_export", className: "dt-body-center"},
	            {title:"Operator", data: "angajat"},
	        ],
	        "columnDefs": [
	           {"visible": false, "searchable": false, "targets": [0]}
	        ],
	        "order": [
	            [1, "asc"]
	        ],
	        "buttons": [
	        ]
	    });

	}


	// =============================================
	// ADAUGA (RESET FORM)
	// =============================================
	$('#ContractFactForm_add').click(function(){
		resetareForm("ContractFactForm");
		$('#contract_facturare_id').val('');
		$('#contractid_fact').val('0');
		$('#clientid_fact').val('');
		$('#nr_rata_start').val('2');
		$('#cont_contabil').val('708');
		$('#numeclient_fact').val('');
		$('#fact_client_name').text('');
		$('#gridFacturare').find('.selectat').removeClass('selectat');
		$('#gridIstoricFacturi').DataTable().ajax.reload();
	})


	// =============================================
	// SALVARE CONTRACT FACTURARE
	// =============================================
	$('#ContractFactForm_save').click(function(){
		var Form = $("#ContractFactForm");
		$.ajax({
	        type: "POST",
	        url: req + 'saveContractFacturare',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridFacturare').DataTable().ajax.reload();
	        		$("#contract_facturare_id").val(obj.contract_facturare_id);
	        	}
	        }
	    });
	})


	// =============================================
	// STERGE CONTRACT FACTURARE
	// =============================================
	$('#ContractFactForm_delete').click(function(){
		if(!$(this).hasClass("cancel")) {
			if ($('#contract_facturare_id').val()){
				if(confirm('Doriti stergerea acestui contract de facturare?')){
					$.ajax({
						type: "POST",
						url: req + 'deleteContractFacturare',
						dataType: "json",
						context: this,
						data: "contract_facturare_id=" + $('#contract_facturare_id').val(),
						success: function(responseText){
				        	if(responseText.err != true) {
				        		resetareForm("ContractFactForm");
				        		$('#gridFacturare').DataTable().ajax.reload();
				        		$('#gridIstoricFacturi').DataTable().ajax.reload();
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


	// =============================================
	// SCHIMBA STATUS
	// =============================================
	$('#btn_save_status').click(function(){
		if ($('#contract_facturare_id').val()){
			$.ajax({
				type: "POST",
				url: req + 'updateStatusContractFacturare',
				dataType: "json",
				data: {
					contract_facturare_id: $('#contract_facturare_id').val(),
					status_contract: $('#new_status').val()
				},
				success: function(responseText){
					$('#info_status').text($('#new_status').val());
		        	$('#gridFacturare').DataTable().ajax.reload();
		        }
			});
		}
		else {
			alert('Nu ati selectat nici un contract');
		}
	})


	// =============================================
	// GENEREAZA FACTURA PT CONTRACTUL SELECTAT
	// =============================================
	$('#btn_factura_selectat').click(function(){
		if ($('#contract_facturare_id').val()){
			if(confirm('Generati factura pentru luna curenta?')){
				$.ajax({
					type: "POST",
					url: req + 'genereazaFacturaRecurenta',
					dataType: "json",
					data: { contract_facturare_id: $('#contract_facturare_id').val() },
					success: function(data){
						alert(data.msg);
						if(!data.err) {
							$('#gridFacturare').DataTable().ajax.reload();
							$('#gridIstoricFacturi').DataTable().ajax.reload();
							detaliiContractFact($('#contract_facturare_id').val());
						}
					}
				});
			}
		}
		else {
			alert('Nu ati selectat nici un contract');
		}
	})


	// =============================================
	// PREVIEW FACTURI LUNA CURENTA
	// =============================================
	$('#btn_preview_facturi').on('click', function(e){
		e.preventDefault();
		$.ajax({
			type: "POST",
			url: req + 'previewFacturiRecurente',
			dataType: "json",
			success: function(data){
				$('#preview_curs').text(data.curs);
				$('#preview_total').text(data.data.length);

				var html = '';
				for(var i=0; i<data.data.length; i++){
					var r = data.data[i];
					html += '<tr>';
					html += '<td>' + r.nrcontract + '</td>';
					html += '<td>' + r.client + '</td>';
					html += '<td class="text-right">' + r.valoare_rata_eur + '</td>';
					html += '<td class="text-right">' + r.curs_eur_ron + '</td>';
					html += '<td class="text-right"><strong>' + r.valoare_ron + '</strong></td>';
					html += '<td class="text-right">' + r.valoare_ron_ftva + '</td>';
					html += '<td class="text-right">' + r.valoare_tva + '</td>';
					html += '<td class="text-center">' + r.nr_rata_curenta + '</td>';
					html += '<td class="text-center">' + r.nr_rate_ramase + '</td>';
					html += '</tr>';
				}
				$('#preview_tbody').html(html);
				$('#modal_preview_facturi').modal('show');
			}
		});
	});


	// =============================================
	// GENERARE BATCH
	// =============================================
	$('#btn_confirm_batch, #btn_genereaza_batch').on('click', function(e){
		e.preventDefault();
		if(!confirm('Sigur doriti sa generati facturile pentru TOATE contractele active?')) return;

		$.ajax({
			type: "POST",
			url: req + 'genereazaFacturiBatch',
			dataType: "json",
			success: function(data){
				alert(data.msg);
				$('#modal_preview_facturi').modal('hide');
				$('#gridFacturare').DataTable().ajax.reload();
				$('#gridIstoricFacturi').DataTable().ajax.reload();
			}
		});
	});
