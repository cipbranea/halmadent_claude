	
$(document).ready(function(){		
	
	loadGridMateriale();	
	loadGridCategorii();
	loadSelectCategorii();
	
	
});


	function loadGridMateriale() {	
		$("#gridMateriale").flexigrid({
			url: req + 'LoadGridMateriale',
			dataType: 'json',
			colModel : [
				{display: 'materialid', name : 'materialid', unit:'px', width : 1, sortable : true, align: 'left', hide:true},
				{display: 'catID', name : 'catID', unit:'px', width : 1, sortable : true, align: 'left', hide:true},	
				{display: 'Categorie', name : 'catName', width : 80, sortable : true, align: 'left'},
				{display: 'Cod intern', name : 'cod_int', width : 80, sortable : true, align: 'right'},
				{display: 'Cod extern', name : 'cod_ext', width : 80, sortable : true, align: 'right'},
				{display: 'Denumire', name : 'denumire', width : 200, sortable : true, align: 'left'},
				{display: 'Um.', name : 'um', width : 50, sortable : true, align: 'left'},
				{display: 'Pret achiz.', name : 'cost', width : 70, sortable : true, align: 'right', },	
				{display: 'Pret vanzare', name : 'pret', width : 70, sortable : true, align: 'right', },				
				],		
			sortname: "materialid",
			sortorder: "asc",
			usepager: true,
			useRp: true,
			rp: 20,		
			singleSelect: true,
			showTableToggleBtn: true,
			showToggleBtn: false,
			height: $(document).height() - 250,
			searchitems : [			
				{display: 'Denumire', name : 'denumire', isdefault: true},
				{display: 'Cod intern', name : 'cod_int', isdefault: true},
				{display: 'Cod extern', name : 'cod_ext', isdefault: true},
				],
		})
	}
	
	$('#gridMateriale').click(function(event){
		$("#MaterialForm").find('.check-error').removeClass('check-error');
		$("#MaterialForm").find('.error').removeClass('error');
    	$('.trSelected', this).each( function(){
    		$("#materialid").val( $('td[abbr="materialid"] >div', this).text().trim() );
    		$("#catID").val( $('td[abbr="catID"] >div', this).text().trim() );
    		$("#denumire").val( $('td[abbr="denumire"] >div', this).text().trim() );
    		$("#cost").val( $('td[abbr="cost"] >div', this).text().trim() );
    		$("#pret").val( $('td[abbr="pret"] >div', this).text().trim() );
    		$("#um").val( $('td[abbr="um"] >div', this).text().trim() );    		
    		$("#cod_int").val( $('td[abbr="cod_int"] >div', this).text().trim() );
    		$("#cod_ext").val( $('td[abbr="cod_ext"] >div', this).text().trim() ); 	
    	})
	});

	$('#MaterialForm_add').click(function(event){
		$("#MaterialForm").get(0).reset();
		$("#MaterialForm").find('.check-error').removeClass('check-error');
		$("#MaterialForm").find('.error').removeClass('error');
		$('#gridMateriale').find('.trSelected').removeClass('trSelected');	
	});
	
	$('#MaterialForm_save').click(function(event){
		//if ($('#materialid').val())	{	
		/*
			var Form = $("#MaterialForm");
			$.ajax({  
		        type: "POST",  
		        url: req + 'saveMaterial',
		        data: Form.serialize(),
		        context: this,
		        success: function (responseText){
		        	var obj = jQuery.parseJSON(responseText);
		        	if(obj.err != true) {
		        		$('#gridMateriale').flexReload();
		        		$("#materialid").val(obj.materialid);
		        	}
		        }
		    }); 
		*/
		return false;
		
	});
	
	$('#MaterialForm_delete').click(function(event){
		if ($('#materialid').val()){				
			var content = $('#msgDelete');
			$(content).dialog({
				resizable: false,
				modal: true,
				buttons: {
					"Sterge": function() {
						$.ajax({
							type: "POST",
							url: req + 'DeleteMaterial',
							dataType: "json",
							data: "materialid=" + $('#materialid').val(),
							success: function(responseText){
					        	if(responseText.err != true) {
					        		$('#gridMateriale').flexReload();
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
		else {
			alert('Nu ati selectat nici o inregistrare pentru stergere');
		}
		return false;
	});
	
	function editMaterial(mode){	
		alert(mode);
		if (mode == 'edit') {			
			var materialid = $("#materialid").val();
			if (materialid) {
			}
			else {
				alert('Nu ati selectat nici o inregistrare pentru modificare');
				return false;
			}
		}
		
		if (mode == 'delete') {
			if ($('#materialid').val()){				
				var content = $('#msgDelete');
				$(content).dialog({
					resizable: false,
					modal: true,
					buttons: {
						"Sterge": function() {
							$.ajax({
								type: "POST",
								url: req + 'DeleteMaterial',
								dataType: "json",
								data: "materialid=" + $('#materialid').val(),
								success: function(responseText){
						        	if(responseText.err != true) {
						        		$('#gridMateriale').flexReload();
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
			else {
				alert('Nu ati selectat nici o inregistrare pentru stergere');
			}
			return false;
		}
		
		if (mode == 'add') {
			$("#MaterialForm").get(0).reset();
			$("#MaterialForm").find('.check-error').removeClass('check-error');
			$("#MaterialForm").find('.error').removeClass('error');
			$('#gridMateriale').find('.trSelected').removeClass('trSelected');
		}

	}
	
	$('#MaterialForm_save').click(function(){
		var Form = $("#MaterialForm");
		$.ajax({  
	        type: "POST",  
	        url: req + 'saveMaterial',
	        data: Form.serialize(),
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$('#gridMateriale').flexReload();
	        		$("#materialid").val(obj.materialid);
	        	}
	        }
	    }); 
	})

	// categorii
	
	function loadSelectCategorii(){
		var listItems = '<option selected="selected" value="0">nespecificat</option>';
		$.ajax({  
	        type: "POST",  
	        url: req + 'getSelectCat',
	        context: this,
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		temp = obj.sel_options;
	        		for (var i = 0; i < temp.length; i++) {
	                    listItems += "<option value='" + temp[i].id + "'>" + temp[i].name + "</option>";
	                }
	        		$('#MaterialForm').find('#catID').html(listItems);
	        		$('#MaterialCatForm').find('#parent').html(listItems);
	        	}
	        }
	    }); 		
	}

	function loadGridCategorii() {
		$("#gridCategorii").flexigrid({
			url:req + 'getMaterialeCatGrid',
			dataType:'json',
			colModel:[{display:'',name:'catID',unit:'px',width:1,sortable:true,align:'center',hide:true}, 
			          {display:'parent',name:'parent',unit:'proc',width:10,sortable:true,hide:true,align:'left'},
			          {display:'Denumire categorie',name:'den_cat',width:300,sortable:true,hide:false,align:'left'},
					],
			sortname: "angajatid",
			// sortorder: "asc",
			singleSelect:true,
			showTableToggleBtn:false,
			showToggleBtn:false,
			header:true,
			usepager:true,
			useRp:true,
			rp:100,
			height:'auto',
			width:'auto',
			onSuccess:function(g, data, p) {
				return true;
			}
		})
		$('#gridCategorii').flexReload();
	}
	
	$('#gridCategorii').click(function(event) {
		var cat_form = $('#MaterialCatForm');
		$('.trSelected', this).each(function() {
			cat_form.find("#catID").val($('td[abbr="catID"] >div', this).text().trim());
			cat_form.find("#catName").val($('td[abbr="den_cat"] >div', this).text().trim());
			cat_form.find("#parent").val($('td[abbr="parent"] >div', this).text().trim());
		})
	});
	
	$('#MaterialCatForm_add').click(function() {
		var Form = $("#MaterialCatForm");
		Form.find("input[type=text]").val("");
		Form.find("input[type=select]").val("0");
		Form.find("textarea").text("");
		$("#catID").val("");
	});
	
	$('#MaterialCatForm_save').click(function() {
		var Form = $("#MaterialCatForm");
		$.ajax({
			type:"POST",
			url:req + 'saveMaterialCat',
			data:Form.serialize(),
			context:this,
			success:function(responseText) {
				var obj = jQuery.parseJSON(responseText);
				if (obj.err != true) {
					$("#catID").val(obj.catID);
					$('#gridCategorii').flexReload();
					loadSelectCategorii();
				}
			}
		});
	});
	
	$('#MaterialCatForm_delete').click(function() {
		if ($(this).text() == "Sterge" && $("#cod_cat").val()) {
			$.ajax({
				type:"POST",
				url:req + 'deleteMaterialCat',
				data:'catID=' + $("#catID").val(),
				context:this,
				success:function(responseText) {
					if (responseText.err != true) {
						var Form = $("#MaterialCatForm");
						Form.find("input[type=text]").val("");
						$("#catID").val("");
						$('#gridCategorii').flexReload();
						loadSelectCategorii();
					}
				}
			});
		}
	});
	
	
