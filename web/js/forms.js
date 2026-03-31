/*
 * $(function () {
 * 
 * $(document).ajaxError(
 * 
 * function (e, xhr, settings) { console.log(xhr); console.log('error'); //if
 * (xhr.status == 401) {
 * 
 * alert("Your Session time expired. You will be logged out.");
 * location.reload(true); return false; //location ='@Url.Action( "LoginPage",
 * "Account" )';
 * 
 * //}
 * 
 * });
 * 
 * });
 */

/*
 * $(function() { $('body').bind( 'ajaxSuccess', function(event, request,
 * settings) { if (request.getResponseHeader('Access') === 'denied') {
 * _log('denied'); } if (request.getResponseHeader('NOT_AUTHORIZED') === '499') {
 * //window.location = '/'; console.log('ceva1'); }; }); });
 */

	$(document).ajaxComplete(function(event, xhr, settings) {
		/*
		 * //console.log('ajaxComplete ' + xhr.getAllResponseHeaders());
		 * //_log(xhr.status); switch(xhr.status) { case 302: case 301: case
		 * 404: case 403:
		 * //window.location.replace("http://mysite.tld/login");
		 * 
		 * _log('alert ' + xhr.status); break; }
		 */
	});

	function ajaxCalls() {
		$(document).ajaxStart(function() {
			$(document).bind("ajaxComplete",
				function(event, xmlHttprequest, ajaxOptions) {
					//console.log('ceva');
					// alert('n');
					if (xmlHttprequest.status == 200
							&& xmlHttprequest.responseText.match(/LoginForm/)) {
						// this.location = '';//put login url here
						//console.log('ceva1');
						// return false;
					}
				});
		});
	}

	$(document).ready(function() {
		loadForms();
		// ajaxCalls();
	
		window.alert = function(message) {
			// var mess = message.toString;
			// $("body").append("<div id='window_alert'><p>" +
			// mess.replace(/(\r\n|\n|\r)/gm, "<br/>") + "</p></div>");
			$("body").append("<div id='window_alert' style='z-index:100000;'><p>" + message + "</p></div>");
			$('#window_alert p').text(message).dialog({
				// $('#window_alert p').dialog({
				modal : true,
				title : 'Mesaj',
				resizable : false,
				buttons : {
					'Inchide' : function() {
						$(this).dialog('close');
					}
				},
				open : function(event, ui) {
					$('.ui-dialog').css({"z-index" : 100000});
					// $('.ui-dialog-buttonpane').find('button:contains("Inchide")').addClass('red');
					$('.ui-dialog-buttonpane').find('button:contains("Inchide")').addClass('blue');
					// $('.ui-dialog-buttonpane').find('button:contains("Save")').addClass('green');
				},
			});
		}	
	});

	$(document).ajaxError(function(e, xhr, settings) {
		// console.log(xhr.getResponseHeader('Access'));
		// console.log('error');
		// if (xhr.status == 302) {
		if (xhr.getResponseHeader('Access') === 'denied') {
			alert("Nu aveti drepturi pentru aceasta operatiune.");
			// location.reload(true);
			// return false;
			// window.location = '/';
			// return true;
			// location ='@Url.Action( "LoginPage", "Account" )';
		}
	});

	$(document).ajaxSend(function(e, xhr, settings) {
		//console.log('ajaxSend' + e + ", " + xhr + ", " + settings);
		// console.log(xhr);
		// console.log('ajaxSend' + xhr.getResponseHeader('Access'));
		if (settings.data) {
			// settings.data += "&";
			// settings.data += "pacientid=" + $('#mainpacientid').val();
		}
		//console.log(settings.context);
		if (settings.context) {
			var form = $(settings.context).closest("form").attr('id');
			// $('#' + form).find('button').attr('disabled','disabled');
			if ($("#msg" + form)) {
				$("#msg" + form).css({"opacity" : 1});
				//$("#msg" + form).html("Loading data...");
				$('#msg' + form).find('.message').text("Loading data...");
				$("#msg" + form).removeClass("alert-danger").addClass("alert-success").css({"display" : "none"});
				
				//clear error fields
				$("#" + form).find('.form-group').removeClass('has-error');
				$("#" + form).find('.fa-warning.error').css({"display" : "none"});	
				
			}
			if ($("#preloader" + form)) {
				$("#preloader" + form).css({"visibility" : "visible"});
			}
			return true;
		}
	})

	
	
$(document).ajaxSuccess(function(evt, request, settings, xhr) {
	//console.log('ajaxSuccess' + request.getResponseHeader('Access'));
	// request.abort();
	// alert('x');
	/*
	 * console.log(request.responseText); if
	 * (request.responseText.indexOf('LoginForm') != -1){ console.log('error');
	 * return; } try { if(xhr.status == 200) { //handle response your way
	 * console.log('x'); } }catch(e) {}
	 * 
	 * console.log(xhr);
	 * console.log(request.getResponseHeader('NOT_AUTHORIZED'));
	 * 
	 * if (request.getResponseHeader('NOT_AUTHORIZED') === '499') {
	 * //window.location = '/'; console.log('redirect'); };
	 */
	try {

		if (settings.context) {
			// console.log(request.responseText);
			var responseText = jQuery.parseJSON(request.responseText);
			var form = $(settings.context).closest("form").attr('id');
			/*
			var context = settings.context;
			if (typeof context === 'string' || context instanceof String){
				context = settings.context.split('_');
				var form = context[0];
			}
			*/
			$('#' + form).find('.form-group').removeClass('has-error');
			$('#' + form).find('.tooltips.error').css({'display':'none'});
			// $('#' + form).find('button').removeAttr('disabled', 'disabled');

			if ($("#preloader" + form)) {
				$("#preloader" + form).css({"visibility" : "hidden"});
			}
			$('#msg' + form).css({"display" : "none"});
			if (responseText['msg']) {
				if ($('#msg' + form)) {
					$('#msg' + form).find('.message').text(responseText['msg']);					
					$('#msg' + form).css({"opacity" : 1}).animate({display : "toggle"}, 3500);
				}
			}
			
			if (responseText['url']) {
				// de vazut acest redirect;
				setTimeout("window.location.href='" + responseText['url'] + "';", 500);
				return;
			}
			callBkEnd(responseText);

			var err = responseText['err'];
			if (err === true) {
				$("#msg" + form).addClass("alert-danger").removeClass("alert-success");

				var errFields = responseText['errFields'];
				if (errFields && errFields.length > 0) {
					for (var i = 0; i < errFields.length; i++) {
						$("#" + errFields[i]).closest('.form-group').addClass('has-error');
						//$("#" + errFields[i]).closest('.form-group').find('.fa-warning.error').css({"display" : "block"});
					}
				}
				// return false;
			} else {
				$("#msg" + form).removeClass("alert-danger").addClass("alert-success");
				clear_crud(form);
			}
		}
	} catch (e) {
		//console.log(e);

	}
	$('#' + form).find('button').removeAttr('disabled');
});
	
	
	function loadSpecificForm(elId) {
		$('#' + elId + ' form').each(function(index, frm) {
			var id = $(frm).attr('id');
			$.get(web_path + "token.php?k=" + id, function(txt) {
				$('#' + id).append('<input type="hidden" name="ts" value="' + txt + '" />');
				$('#' + id).append('<input type="hidden" name="fn" value="' + id + '" />');
			});
	
			$('#' + id).submit(function() {
				$(this).ajaxSubmit({
					beforeSubmit : fFormBefore,
					success : fFormAfter,
					dataType : 'json',
				});
				return false;
			});	
			crud_operations(id);	
		});
	}
	

	function loadForms() {
		for (var x = 0; x < document.forms.length; x++) {
			var id = $(document.forms[x]).attr('id');
			if ($('#' + id)) {
				$.get(web_path + "token.php?k=" + id, function(txt) {
					$('#' + id).append('<input type="hidden" name="ts" value="' + txt + '" />');
					$('#' + id).append('<input type="hidden" name="fn" value="' + id + '" />');
				});
	
				$('#' + id).submit(function() {
					$(this).ajaxSubmit({
						beforeSubmit : fFormBefore,
						success : fFormAfter,
						dataType : 'json'
					});
					return false;
				});
				crud_operations(id);
			}
		}
	}

	function crud_operations(id) {
		$('#' + id + '_add').click(function() {
			$(this).attr('disabled', 'disabled');
			//$('#' + id + '_delete').html('Renunta').addClass('cancel');
			$('#' + id + '_delete').addClass('cancel');
			$('#' + id + '_delete ').not( ".icon" ).html('Renunta');
		});
	
		$('#' + id + '_save').find('.save').click(function() {
			clear_crud(id);
		});
	
		$('#' + id + '_delete').click(function() {
			clear_crud(id);
			$('#' + id).find('.form-group').removeClass('has-error');
			$('#' + id).find('.tooltips.error').css({'display':'none'});
		});
	}	

	function clear_crud(id) {
		$('#' + id + '_add').removeAttr('disabled');
		//$('#' + id + '_delete').html('Sterge').removeClass('cancel');
		$('#' + id + '_delete').removeClass('cancel');
		$('#' + id + '_delete ').not(".icon").html('Sterge');
		$('#preloader' + id).css({"visibility" : "hidden"});
	}
	
	function fFormBefore(formData, jqForm, options) {
		//console.log("fformbefore");
		form = jqForm[0].id;
		//console.log(form);
		$('#' + form).find('.form-group').removeClass('has-error');

		if ($("#preloader" + form)) {
			$("#preloader" + form).css({"visibility" : "hidden"});
		}
		$('#msg' + form).css({"display" : "none"});
		return true;
	}
	
	
	function fFormAfter(responseText, statusText, req, form) {
		//$(document).ajaxSuccess(function(evt, request, settings, xhr) {
		console.log('after');
		//console.log(form[0].id);
		try {
			//if (settings.context) {
				// console.log(request.responseText);

				//var responseText = jQuery.parseJSON(request.responseText);
				var form = form[0].id;

				if ($("#preloader" + form)) {
					$("#preloader" + form).css({"visibility" : "hidden"});
				}
				$('#msg' + form).css({"display" : "none"});
				if (responseText['msg']) {
					if ($('#msg' + form)) {
						$('#msg' + form).find('.message').text(responseText['msg']);					
						//console.log(form);
						//console.log(responseText['msg']);
						// $('#msg' + form + '.success')
						// $('#msg' + form).css({"opacity":1});
						/*
						 * $('#msg' + form) .animate({opacity: 1, }, 3500,
						 * function() { $(this).css({"display":"none"}); });
						 */
						$('#msg' + form).css({"opacity" : 1}).animate({display : "toggle"}, 3500);
					}
				}
				if (responseText['url']) {
					// de vazut acest redirect;
					setTimeout("window.location.href='" + responseText['url'] + "';", 500);
					return;
				}
				callBkEnd(responseText);
				//console.log(form);
				
				var err = responseText['err'];
				if (err === true) {
					$("#msg" + form).addClass("alert-danger").removeClass("alert-success");

					var errFields = responseText['errFields'];
					if (errFields && errFields.length > 0) {
						for (var i = 0; i < errFields.length; i++) {
							$("#" + errFields[i]).closest('.form-group').addClass('has-error');
							$("#" + errFields[i]).closest('.form-group').find('.fa-warning.error').css({"display" : "block"});
						}
					}
					// return false;
				} else {
					$("#msg" + form).removeClass("alert-danger").addClass("alert-success");
					clear_crud(form);
					//_log('clear_crud');
				}
				/*
				var err = responseText['err'];
				if (err == true) {
					//$('#msg' + form).removeClass('success');
					//$('#msg' + form).addClass('error').css({"display" : "block"});
					$("#msg" + form).addClass("alert-danger").removeClass("alert-success");

					var errFields = responseText['errFields'];
					if (errFields && errFields.length > 0) {
						for (var i = 0; i < errFields.length; i++) {
							$("#" + errFields[i]).closest('.form-group').addClass('has-error');
							$("#" + errFields[i]).closest('.form-group').find('.fa-warning.error').css({"display" : "block"});
						}
					}
					// return false;
				} else {
					$("#msg" + form).removeClass("alert-danger").addClass("alert-success");
					clear_crud(form);
				}
				*/
			//}
		} catch (e) {
			//console.log(e);

		}
		$('#' + form).find('button').removeAttr('disabled');
	}
	
	

	function callBkEnd(responseText) {
		if (responseText['callFn']) {
			var y = responseText['callFn'][1];
			var x;
			switch (typeof(y)) {
				case 'object' :
					var a = $.JSON.encode(y);
					x = responseText['callFn'][0] + '(' + a + ')';
					break;
				case 'string' :
					var a = $.JSON.encode(y);
					x = responseText['callFn'][0] + '("' + y + '")';
					break;
				case 'number' :
					x = responseText['callFn'][0] + '(' + y + ')';
					break;
				default :
					x = responseText['callFn'][0] + '()';
					break;
			}
			eval(x);
		}
	}

	
	

/*
function BeforeValidation(FormId) {
	try {
		var error = $('#' + FormId).find(".error");
		for (var i = 0; i < error.length; i++) {
			$("#" + error[i]['id']).removeClass("error");
			$("#err" + error[i]['id']).removeClass("check-error");
		}
	} catch (e) {
		console.log(e);
	}
}
*/
/*
function ErrField(FormId, Field, errText) {
	try {
		$("#" + Field).addClass('error');
		$("#err" + Field).addClass("check-error");
		$("#err" + Field)
				.attr('title', 'Campul "' + Field + '" nu este valid!');
	} catch (e) {
		console.log(e);
	}
}
*/

function resetareForm(FormId) {
    //$form.find('input:text, input:password, input:file, input:hidden, select, textarea').val('');
    //$form.find('input:radio, input:checkbox').removeAttr('checked').removeAttr('selected');
    //$form.find('input:radio, input:checkbox').uniform();
	$('#' + FormId).get(0).reset();
	$('#' + FormId).find('.form-group').removeClass('has-error');
	$('#' + FormId).find('.tooltips.error').css({'display':'none'});
	$('#' + FormId).find('.selectpicker').each(function() {
		$( this ).selectpicker('deselectAll');
	});	
	$('#' + FormId).find('input:text, select').each(function() {		
		if (typeof $(this).data('default-value') !== "undefined") {
			$( this ).val( $(this).data('default-value') );
		}
	});
	//$('#' + FormId).find('input:radio, input:checkbox').uniform.update();
    //$.uniform.update();
}

function resetareInput(ParentId) {
	$('#' + ParentId).find('input:text, input:password, input:file, input:hidden, select, textarea').val('');
	$('#' + ParentId).find('input:radio, input:checkbox').prop("checked",false);
    //$form.find('input:radio, input:checkbox').uniform();
	$('#' + ParentId).find('.form-group').removeClass('has-error');
	$('#' + ParentId).find('.tooltips.error').css({'display':'none'});
	$('#' + ParentId).find('.selectpicker').each(function() {
		$( this ).selectpicker('deselectAll');
	});
	//$('#' + FormId).find('input:radio, input:checkbox').uniform.update();
    //$.uniform.update();
    //console.log("ceva" + FormId);
}



