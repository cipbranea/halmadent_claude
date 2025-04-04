$(document).ready(function(){
		
	loadGridUsers();
	showUserData();	
	
	$('.selectpicker').selectpicker({
		style: "btn-default btn-sm"
    });
	
});

	function loadGridUsers(){
		var dataTable = $('#gridUsers').DataTable({
	        "processing": true,
	        "serverSide": true,        
	        "language": {"url": web_path + "web/assets/datatables/ro.txt"},        
	        "ajax":{
	        	url : req + 'getUsersList',
	            type: "POST",	
            	dataSrc: function (json){
		            var sch_ang = json.sched_angajatid;
		            $('#sched_angajatid').selectpicker('val', sch_ang.split(','));
		            //_log(sch_ang.split(','));
		        	return json.data;
		        },		 
	        },
		        
	        "scrollY": "auto",	           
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
	            {"data": "angajatid", "className": "reorder"},
	            {"data": "nume"}	           
	        ],
	        "aoColumnDefs": [
				//{ "bSortable": false, "aTargets": [9] },
				//{ "bSearchable": false, "aTargets": [9] },
				{ "bAutoWidth": false, "aTargets": [0]},
				//{ "className": "dt-body-center", "targets": [2]},
				//{ "className": "dt-body-right", "targets": [9]},
				//{ "width": "50px", "targets": [0]},
				{"sWidth": "1px", "aTargets": [ 0 ]}, 
				//{"bVisible": false, "aTargets": [ 0 ]}, 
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
	        resetareForm('EditUsersForm');
	        $("#angajatid").val( data['angajatid'] );
	        //$("#PermissionForm").get(0).reset(); 
	        //$("#PermissionForm").find("input[type=checkbox]").removeAttr("checked");
	        showUserData();
	    });
		
		dataTable.on('row-reorder.dt', function ( e, diff, edit ) {
			//alert(diff);
		    var sorted = '';
		    for (var i = 1; i < e.target.rows.length; i++) {	
		        var b = e.target.rows[i].cells[0].innerHTML;
		    	//var b = e.target.rows[i].data()[0];//.innerHTML;
		        sorted = sorted + "'" + b + "',";
		    };
		    if (diff.length > 0){
		    	$.ajax({
					type: "POST",  
			        url: req + 'sortUsersList',
			        data: { sorted: sorted },
			        success: function (responseText){
			        	var obj = jQuery.parseJSON(responseText);
			        	if(obj.err != true) {

			        	}
			        }
				});
		    }
		    //_log(sorted);
		});
		
	}
	
	$('#EditUserPasswordForm_save').click(function(){
		var Form = $("#EditUserPasswordForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'EditUserPassword',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#parola").val("");
	        		$("#c_parola").val("");
	        	}
	        }
	    }); 
	});
	
	
	function showUserData() {
		$('#comision').prop('checked',false);
		$("#PermissionForm").find("input:checkbox").prop("checked",false);
		//$("#UsersPage").find("input[type=checkbox]").prop("checked", false);
		//$('.check-inline').removeAttr('checked');;//removeAttr('checked');
		$.ajax({  
	        type: "POST",  
	        url: req + 'getUserDetail',
	        data: {angajatid:$("#angajatid").val()},
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if (obj.err != true) {	
	        		//$("#angajatid").val(obj.date.angajatid);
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
	        		
	        	//	bind default permission when user has some
	        		if(typeof(obj.permission)=='object'){
	        			var perms = obj.permission;
	        			var a = ['C', 'R', 'U', 'D'];
	        			for(var index in perms){
	        				var p = perms[index];
	        				for(var i=0;i<4;i++){
	        					var el = a[i];
	        					if(p[el]==1 || p[el]=="1"){
	        						$('#' + p.PermissionID+'_'+el).prop('checked', 'checked');
	        					}
	        				}
	        			}
	        		}
				}
	        }
	    });
	     
	}
	
	$('#EditUsersForm_add').click(function(){
		var $Form = $("#EditUsersForm");		
 		$("input[type=text], input[type=password]").val("");
 		$Form.find("option").removeAttr("selected");
 		$("#angajatid").val("");
	})
	
	$('#EditUsersForm_save').click(function(){
		var Form = $("#EditUsersForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'EditUser',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridUsers').DataTable().ajax.reload();
	        		$("#angajatid").val(obj.angajatid);
	        		$("#angajatid_p").val(obj.angajatid);
	        	}
	        }
	    }); 
	})
	
	$('#EditUsersForm_delete').click(function(){
		if ($(this).text() == "Sterge" && $("#angajatid").val())	{
			$.ajax({  
		        type: "POST",  
		        url: req + 'DeleteUser',
		        data: 'angajatid=' + $("#angajatid").val(),
		        context: this,
		        success: function(responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		var $Form = $("#EditAbonamenteForm");
		        		$("input[type=text]").val("");
		         		$("#angajatid").val("");
		         		$('#gridUsers').DataTable().ajax.reload();
		        	}
		        }
		    });
		};
	})

	$("#PermissionForm_save").click(function(){	
		var chk = []; 
		$('#user_access input[type=checkbox]:checked').map(function(e){
			chk.push($(this).attr('id'));
		});
		//$('#msgPermissionForm').html('').css({"visibility": "hidden"});;
		$.ajax({  
	        type: "POST",  
	        url: req + 'savePermission',
	        context: this,
	        data:{
	        	angajatid:$("#angajatid").val(),
	        	chk: chk
	        },
	        success: function(res){
	        	var obj = jQuery.parseJSON(res);
	        	if(obj.err){
	        		//$('#msgPermissionForm').html(obj.msg).css({"visibility": "visible","opacity":1});
	        	}
	        }
	    }); 	
	})
	
	function select_all(id) {
		$('#' + id + '_C').prop("checked",true);
		$('#' + id + '_R').prop("checked",true);
		$('#' + id + '_U').prop("checked",true);
		$('#' + id + '_D').prop("checked",true);
	} 	
	
	function unselect_all(id) {
		$('#' + id + '_C').prop("checked",false);
		$('#' + id + '_R').prop("checked",false);
		$('#' + id + '_U').prop("checked",false);
		$('#' + id + '_D').prop("checked",false);
	} 
	
	$('#UserSchedForm_save').click(function(){
		var Form = $("#UserSchedForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'EditUserSchedule',
	        context: this,
	        data: Form.serialize(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		
	        	}
	        }
	    }); 
	})