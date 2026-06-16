var data, det_data;
var editor;

$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#date_from_mag, #date_to_mag").datepicker({dateFormat: 'dd.mm.yy'});

	loadGridMagazie();
	SearchArticol();
	
	$('#tab_magazie').click(function(){
		$('#gridMagazie').DataTable().ajax.reload();      
	});
	
	$('#date_from_mag, #date_to_mag, #column_search, #transferuri').change(function(){
		$('#gridMagazie').DataTable().ajax.reload();
	});
	
	$('#column_search').on('change', function(){
		SearchArticol();
	})	
	
});

function calcDataTableHeight(val) {
	return $(window).height() * val / 100;
}

	function loadGridMagazie(){
		//datatable
		var dataTableMag = $('#gridMagazie').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
	        "ajax":{
	        	url : req + 'loadGridJurnalVanzari',
	            type: "POST",
		        data: function(d) {
		        	d.column_search = $("#column_search").val(),
		        	d.date_from = $("#date_from_mag").val(),
		        	d.date_to = $("#date_to_mag").val(),
		        	d.furnizorid = $("#furnizorid").val(),
		        	d.articolid = $("#articolid").val()
		        	//d.transfer = $("#transfer").is(':checked')
		        	//d.transfer = $("#transferuri").val()
		        },
		        dataSrc: function (json){
		            $('.totalOut').text(json.total_out);
		            $('.valoare_ron').text(json.valoare_ron);
		            $('.valoare_euro').text(json.valoare_euro);
		        	return json.data;
		        },		
		        "deferRender": true
	        },
	        "scrollY": calcDataTableHeight(65),
	        "scrollX": true,
	        "dom": 'ZB<"#toolbar_magazie">rtiS',
	        "deferRender": true,
	        "responsive": false,
	        "autoWidth": false,
	        "colReorder": false,
	        "columns": [
	        	{title: "Articolid", "data": "articolid", className: "dt-body-right"},
	        	{title: "Saga", "data": "ext_articolid", className: "dt-body-right"},
	        	{title: "Denumire", "data": "denumire", bSearchable: false},
	            {title: "Data", "data": "data", "width":"50px", bSearchable: false},
	            {title: "Document", "data": "document", "width":"50px", bSearchable: false}, 
	            {title: "Tip", "data": "tip", "width":"20px", bSearchable: false}, 
	            {title: "Factura", "data": "factura", "width":"50px", bSearchable: false}, 
	            {title: "Partener", "data": "partener", className:"col-wrap", bSearchable: false}, 
	            {title: "Iesit", "data": "iesit", "width":"50px", className: "dt-body-right", bSearchable: false},
	            {title: "Pret", "data": "pret", "width":"50px", className: "dt-body-right", bSearchable: false},
	            {title: "PretEuro", "data": "pretEuro", "width":"50px", className: "dt-body-right", bSearchable: false},
	            {title: "Furnizor", "data": "furnizor", bSearchable: false},
	            //{title: "Serie", "data": "serie"},
	        ],
			"columnDefs": [
	           //{"width": "10%", "targets": [0,1,2] },
	           //{"visible": false, "searchable": false, "targets": [0,3,4]},
	           //{ responsivePriority: 1, targets: 0 },
	           //{ responsivePriority: 2, targets: 1 }
	        ],
	        "order": [
	            [3, "asc"]
	        ],
	        "buttons": [
	            { extend: 'excel', className: 'btn btn-outline-secondary-secondary btn-sm', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel',
	          	  filename: 'Fisa produs',
	          	  title: '*',
	          	  action: newExportAction
	            }
	        ],
	        initComplete: function(){	    		
	            $('#denumire').bind('keyup', function(e) {
	                if(e.keyCode == 13) {
	                    dataTableMag.search( this.value ).draw();
	                }
	                if(this.value.length == 0) dataTableMag.search('');
	            });	            
	            $('#selector_magazie').appendTo( $('#toolbar_magazie') );
	        }
	    });
	
		$('#gridMagazie tbody').on('click', 'tr', function () {			
			if ( $(this).hasClass('selectat') ) {
	            $(this).removeClass('selectat');
	        }
	        else {
	        	dataTableMag.$('tr.selectat').removeClass('selectat');
	            $(this).addClass('selectat');
	        }			
	        data = dataTableMag.row(this).data();
	    });
	}
	
	function SearchArticol(){
		
		//_log($('#column_search').val());
		
		var dataTableMag = $('#gridMagazie').DataTable();
		if( $('#column_search').val() == 'denumire') {
			$( "#denumire" ).autocomplete({	
				source: function( request, response ) {	
					$.ajax({
						type: "POST",
						url: web_path + lang + '/articole/ajax/searchArticol',
						dataType: "json",
						data: {search_key: request.term, tip_det: $('#cat').val()},
						context: this,
						success: function(data) {
							if (data != null) {
								response($.map(data.date, function(item) {
									return {
										label: item.ext_articolid + ' - ' + item.value + ' - ' + item.stoc + ' buc.',
										value: item.value,
										id: item.id
									}
								}))
							};
						}
					});	
				},	
				minLength: 2,
				select: function( event, ui ) {	
					$("#articolid").val( ui.item.id ).data("saga", ui.item.saga);
					$("#ext_articolid").val( ui.item.id ).val(ui.item.ext_articolid);
					$("#denumire").data("old", ui.item.value);
					//dataTableMag.search(this.value).draw();
					$('#gridMagazie').DataTable().ajax.reload();
				},
				change: function(event,ui)	{
			        if (ui.item==null)	{
			            $("#articolid").val('');
			        }	        
			    }		 
			});
		};
		
		if( $('#column_search').val() == 'furnizor') {
			$( "#denumire" ).autocomplete({	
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
					$("#furnizorid").val( ui.item.id );//.data("furnizorid", ui.item.id);			
					$("#furnizor").data("old", ui.item.value);
					$('#gridMagazie').DataTable().ajax.reload();
				},
				change: function(event,ui)	{
			        if (ui.item==null)	{
			            $("#furnizorid").val('');
			        }	        
			    }
			});
		}
		
		$( "#denumire" ).bind( "keyup", function() {
			$("#articolid").val('');
			$("#furnizorid").val('');
		});	
		
	}
	
	