$(document).ready(function(){
	
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$("#data, #valabil").datepicker({dateFormat: 'dd.mm.yy'});//.datepicker('setDate', (new Date()) );
	$("#data").datepicker({dateFormat: 'dd.mm.yy'}).datepicker('setDate', (new Date()) );//.datepicker('disable');	
	
	$('#finalizate').change(function(){
		$('#gridSMS').DataTable().ajax.reload();
	})	

	loadgridSMS();

});

function calcDataTableHeight() {
	return $(window).height() * 70 / 100;
}

function loadgridSMS(){
	var dataTable = $('#gridSMS').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"}, 	        
        "ajax":{
        	url : req + 'loadgridSMS',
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
        "autoWidth": false,
        "colReorder": true,
        "columns": [
            {"data": "data", "width": 250},           
            {"data": "client"},           
            {"data": "telefon"},
            {"data": "mesaj"},
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [9] },
			//{ "bSearchable": false, "aTargets": [7,8] },
			//{ "bAutoWidth": true, "aTargets": [0,1]},
			//{ "className": "dt-body-center", "targets": [2,3]},
			//{ "className": "dt-body-right", "targets": [7,8,9]},
			//{"width": "100px", "targets": [0]},
			//{"bVisible": false, "aTargets": [7,8]}, 
			//{"sWidth": "10px", "aTargets": [ 0,1,2,3,6 ]}, 
		],
		"columnDefs": [
           //{"width": "40%", "targets": [0] },
           //{"visible": false, "searchable": false, "targets": [0,7]},
           //{ responsivePriority: 1, targets: 0 },
           //{ responsivePriority: 2, targets: 1 }
           //{ "width": "250", "targets": [0]},
        ],
        "order": [
            [0, "asc"]
        ],
        "buttons": []
    });
	
	var table = $('#gridSMS').DataTable();
	$('#gridSMS tbody').on('click', 'tr', function () {			
		if ( $(this).hasClass('selectat') ) {
            $(this).removeClass('selectat');
        }
        else {
            table.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }			
        var data = table.row(this).data();
        
    });

}