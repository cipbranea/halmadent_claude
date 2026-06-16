$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#contactData, termenData").datepicker({dateFormat: 'dd.mm.yy'});

	loadGridContacte();	

});

function calcDataTableHeight() {
	return $(window).height() * 30 / 100;
}

function loadGridContacte(){
	//datatable
	var dataTable = $('#gridContacte').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadGridContacte',
            type: "POST",
	        data: function(d) {
	            d.finalizate = $("#finalizate").is(':checked')
	        }
        },
        "scrollY": calcDataTableHeight(),
        "scrollX": true,
        "dom": 'ZBf<"#toolbar">rtiS',
        "deferRender": true,
        "responsive": false,
        "autoWidth": true,
        "colReorder": true,
        "columns": [
            {"data": "serviceid"},
            {"data": "data_intrare"},
            {"data": "status"},
            {"data": "clientid"},
            {"data": "nume"},
            {"data": "adresaid"},
            {"data": "adresa"}            
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [9] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": [7,8,9]},
			//{"width": "50px", "targets": [0]},
			{"bVisible": false, "aTargets": [3,5,6]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "10%", "targets": [0,1,2] },
           {"visible": false, "searchable": false, "targets": [0,6]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
        ],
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
            { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
            //{ extend: 'colvis', className: 'btn btn-outline-dark', text: 'Columns'},
            { text: 'Reload', className: 'btn default',
                action: function ( e, dt, node, config ) {
                    dt.ajax.reload();
                }
            }
        ]
    });
	
	
	var table = $('#gridContacte').DataTable();
	$('#gridContacte tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = table.row(this).data();
        $("#clientid").val( data['clientid'] );
        $('span#client_name').text(data['nume']);
        //alert(data['clientid']);
        //detaliiContract( $("#contractid").val() );
    });

}