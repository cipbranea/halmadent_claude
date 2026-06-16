$(document).ready(function(){	
	
	loadGridConfigClient();
	
});	


function loadGridConfigClienti(){
	//datatable
	var dataTable = $('#gridConfigClient').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
        //"language": {"processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"},	        
        "ajax":{
        	url : req + 'LoadGridConfigClient',
            type: "POST",
        },
        "scrollY": calcDataTableHeight(),	           
        "dom": "BfrtiS",
        "deferRender": true,
        "responsive": true,
        "searching": true,
        "ordering": true,
        "bPaginate": true,
        "columns": [
            {"data": "clientid", responsivePriority: 1},
            {"data": "nume", responsivePriority: 2},
            {"data": "cif", responsivePriority: 3},
            {"data": "adresa"},
            {"data": "localitate"},
            {"data": "reprezentant"},
            {"data": "telefon"},
            {"data": "deplata"},
            {"data": "achitat"},
            {"data": "sold"},
            //{"data": "sql"}
        ],
        "aoColumnDefs": [
			{ "bSortable": false, "aTargets": [9] },
			{ "bSearchable": false, "aTargets": [9] },
			//{ "bAutoWidth": false, "aTargets": [1]},
			//{ "className": "dt-body-center", "targets": [2, 3]},
			{ "className": "dt-body-right", "targets": [7,8,9]},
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
          { extend: 'print', 
        	  customize: function ( win ) {
                  //$(win.document.body).css('font-size', '8px')//
                      //.prepend('<img src="http://datatables.net/media/images/logo-fade.png" style="position:absolute; top:0; left:0;" />');
                  $(win.document.body).find('table').addClass('compact')
                  $(win.document.body).addClass('print');
                  //.css( 'font-size', 'inherit' );
              },
              className: 'btn btn-outline-dark',
              //autoPrint: false,
          },              
          { extend: 'pdf', className: 'btn btn-outline-success' },
          { extend: 'excel', className: 'btn btn-outline-secondary-secondary ' }
        ],
        //"dom": "<'row'<'col-md-6 col-sm-12'f><'col-md-6 col-sm-12'B>r><'table-scrollables't><'row'<'col-md-5 col-sm-12'i>>",
        //"dom": "<'row' <'col-md-12'B>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r><'table-scrollable't><'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
        //"dom": "<'row' <'col-md-12'T>><'row'<'col-md-6 col-sm-12'l><'col-md-6 col-sm-12'f>r>t<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
    });
	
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
        $("#cli_clientid").val( data['clientid'] );
        $("#client_name").text( data['nume'] );
        detaliiClient( $("#cli_clientid").val() );
        
        //_log(data);
    } );
}
	
function loadGridConfigClient1() {	
	$("#gridConfigClient").flexigrid({
		url: req + 'LoadGridConfigClient',
		dataType: 'json',
		colModel : [				
			{display: 'setclient_id', name : 'setclient_id', unit:'px', width : 50, sortable : true, align: 'left', hide:true},	
			{display: 'Tip', name : 'tip', width : 80, sortable : true, align: 'left', hide:false},
			{display: 'Model', name : 'model', width : 100, sortable : true, align: 'left', hide:false},
			{display: 'Serie', name : 'sn', width : 80, sortable : true, align: 'left', hide:false},
			{display: 'IP', name : 'ip', width : 90, sortable : true, align: 'left', hide:false},
			{display: 'Gateway', name : 'gateway', width : 90, sortable : true, align: 'left', hide:false},
			{display: 'Port', name : 'port', width : 50, sortable : true, align: 'left', hide:false},			
			{display: 'User', name : 'user', width : 80, sortable : true, align: 'left', hide:false},
			{display: 'Parola user', name : 'user_pass', width : 80, sortable : true, align: 'left', hide:false},
			{display: 'Parola master', name : 'master_pass', width : 80, sortable : true, align: 'left', hide:false},			
			{display: 'Observatii', name : 'observatii', width : 300, sortable : true, align: 'left'}			
			],		
		sortname: "tip",
		sortorder: "asc",
		usepager: true,
		useRp: true,
		rp: 20,		
		singleSelect: true,
		showTableToggleBtn: true,
		showToggleBtn: false,
		nowrap: false,	
		onSubmit: function(){ 
			$('#gridConfigClient').flexOptions({params: [ 
              	{name:'clientid', value: $("#clientid").val()},
              	{name:'adresaid', value: $("#adresaid").val()},
              	{name:'lucrareid', value: $("#lucrareid").val()}
	        ]}); 
	        return true; 
	    }
	})
	$('#gridConfigClient').flexReload();
}

$('#gridConfigClient').click(function(event){
	resetFormConfig();
	$('.trSelected', this).each( function(){    		
		$("#setclient_id").val( $('td[abbr="setclient_id"] >div', this).text().trim() );
		$("#tip").val( $('td[abbr="tip"] >div', this).text().trim() ).change();
		$("#model").val( $('td[abbr="model"] >div', this).text().trim() );
		$("#sn").val( $('td[abbr="sn"] >div', this).text().trim() );	
		$("#ip").val( $('td[abbr="ip"] >div', this).text().trim() );
		$("#gateway").val( $('td[abbr="gateway"] >div', this).text().trim() );	
		$("#port").val( $('td[abbr="port"] >div', this).text().trim() );
		$("#user").val( $('td[abbr="user"] >div', this).text().trim() );
		$("#user_pass").val( $('td[abbr="user_pass"] >div', this).text().trim() );
		$("#master_pass").val( $('td[abbr="master_pass"] >div', this).text().trim() );
		$("#config_observatii").val( $('td[abbr="observatii"] >div', this).text().trim() );
	})
});


$('#ConfigClientForm_add').click(function(){
	resetFormConfig();
})


$('#ConfigClientForm_save').click(function(){	
	if ($('#lucrareid').val())	{				
		var Form = $("#ConfigClientForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveConfigClient',
	        data: Form.serialize()+"&clientid="+$('#clientid').val()+"&adresaid="+$('#adresaid').val(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridConfigClient').flexReload();
	        		$("#setclient_id").val(obj.eventId);
	        	}
	        }
	    }); 
	}
	else {
		alert('Nu aveti nici o lucrare selectata sau salvata.');
	}
})

$('#ConfigClientForm_delete').click(function(){
	if ($('#setclient_id').val())	{
		if(confirm('Doriti stergerea acestei inregistrari?')){
			var Form = $("#ConfigClientForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'deleteConfigClient',
		        data: Form.serialize(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridConfigClient').flexReload();
		        		resetFormConfig();
		        	}
		        }
		    }); 
		}
	}
	else {
		alert('Nu aveti nici o inregistrare selectata.');
	}
})

function resetFormConfig(){
	$("#ConfigClientForm").get(0).reset();
	$("#ConfigClientForm").find('.check-error').removeClass('check-error');
	$("#ConfigClientForm").find('.error').removeClass('error');
}


	