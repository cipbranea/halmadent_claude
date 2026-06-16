$(document).ready(function() {	
	
	var daystoshow = 1;

	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
			
	$("#sel_angajatid").change(function() {
		var value = $(this).val();
		$("#calendar").weekCalendar("refresh");
	});
	
	$('#eveniment').keyup(function(){
		$("#ScheduleForm").get(0).reset();
	})
	

    $( "#datepicker" ).datepicker({
    	
		dateFormat: 'dd/mm/yy',
		showOtherMonths: true,
		selectOtherMonths: true,
		firstDay: 1,
		
	    onSelect: function(dateText, inst) {
			var myDateParts = dateText.split("/");
			var myJSDate = new Date(myDateParts[2], myDateParts[1]-1, myDateParts[0]);
			$calendar.weekCalendar('gotoWeek', myJSDate);	
		},

		onChangeMonthYear: function(year, month, inst) {
			UpdateCalendarMonth(year + '-' + month + '-01');
		},
		
		beforeShowDay: function(date) {
			function addZero(no) {
                if (no < 10){
                  return "0" + no;
                }  else {
                  return no; 
                }
            }

            var date_str = [
                addZero(date.getFullYear()),
                addZero(date.getMonth() + 1),
                addZero(date.getDate())      
            ].join('-');
			return [true, 'full_date_' + date_str, ''];
		}
	});
	    
	    
	    $('#showPrint').click(function(){		    	
    	   	var timpul = $( "#datepicker" ).datepicker("getDate");
			var day = $.datepicker.formatDate('dd.mm.yy',timpul);	    	
			var data = {
					activeday: day,//$( "#datepicker" ).datepicker("getDate"),
					period: $('input[name=period_option]:checked').val(),
					users: $('input[name=user_option]:checked').val(),
					angajatid: $('#sel_angajatid').val()
			}
			PrintSetup({'type':'programari', data: data });
		})
	
	    
	//########## schedule
	
	var $calendar = $('#calendar');
	    
	    //alert(perm.C);
	var readonly = (perm.C == '1' || perm.U == '1') ? false : true;
	
	$calendar.weekCalendar({
		readonly: readonly,
		timeslotsPerHour : 4,
		timeslotHeigh: 30,
		hourLine: true,
		allowCalEventOverlap : true,
		overlapEventsSeparate: true,
		firstDayOfWeek : 1,
		use24Hour : true,
		businessHours :{start: 8, end: 23, limitDisplay: true },
		daysToShow : daystoshow,
		newEventText : "Programare",
		displayFreeBusys: false,//true
		defaultFreeBusy: {free: true},
		displayOddEven: true,
		textSize : 10,
		showHeader: false,
		totalEventsWidthPercentInOneColumn: 99,
		//switchDisplay: {'1 zi': 1, '3 zile': 3, '5 zile': 5, '7 zile': 7},
		height : function($calendar) {
			return $(window).height() - $("h1").outerHeight() - 1;// -150;
		},
		buttons : false,
		
		// I18N - LOCALIZARE
		firstDayOfWeek: $.datepicker.regional['ro'].firstDay,
		shortDays: $.datepicker.regional['ro'].dayNamesShort,
		longDays: $.datepicker.regional['ro'].dayNames,
		shortMonths: $.datepicker.regional['ro'].monthNamesShort,
		longMonths: $.datepicker.regional['ro'].monthNamesShort,//$.datepicker.regional['ro'].monthNames,
		dateFormat: 'd F Y',
		timeFormat: 'H:i',
				
		draggable : function(calEvent, $event) {
			return calEvent.readOnly != true;
		},
		
		resizable : function(calEvent, $event) {
			return calEvent.readOnly != true;
		},		
		
		eventNew : function(calEvent, $event) {
			
			if (perm.C == '0') {
				alert('Nu aveti dreptul sa adaugati programari');
				$(calendar).weekCalendar('removeEvent', calEvent.id);
				return;
			}
		
			//if ( !$('#lucrareid').val() && !$("#eveniment").val() ){
			if ( !$("#eveniment").val() ){
				alert("Nici un eveniment selectat pentru programare.");
				$(calendar).weekCalendar('removeEvent', calEvent.id);
				return;
			}

			var $dialogContent = $("#event_edit_container");
			//resetForm($dialogContent);

			var startField = $dialogContent.find("select[name='start']").val(calEvent.start);
			var endField = $dialogContent.find("select[name='end']").val(calEvent.end);	
			var titleField = $dialogContent.find("input[name='title']").val($("#eveniment").val());
			
			calEvent.medici = $('#calendar').weekCalendar('option', 'medici');	
			$('#angajatid').val(calEvent.medici[calEvent.userId].angajatid);
			$dialogContent.find("input[name='angajatid']").val(calEvent.medici[calEvent.userId].angajatid);
			//$('#numeangajat').val(calEvent.medici[calEvent.userId].nume);
			$('#type').val(calEvent.type);
			//showTehnicieni($('#angajatid').val());
			
			
			$dialogContent.dialog({
	             modal: true,
	             width: '350',
	             title:"Adauga programare",
	             close: function() {
	            	 $calendar.weekCalendar("removeUnsavedEvents");
	            	 $("#ScheduleForm").get(0).reset();
					 $("#tehnicieni").multiselect("uncheckAll");
					 $("#tehnicieni").multiselect("destroy");
	            	 $('#GridLucrari .trSelected').removeClass('trSelected');
	            	 $("#eveniment").val('');
	            	 $dialogContent.dialog("destroy");
	            	 $dialogContent.hide();	
	            	 $("#save").unbind('click');
	            	 $("#cancel").unbind('click');
	             },	             
	         }).show();
	         
	         $("#delete").css('display','none');
	         $("#cancel").click(function(){
	        	 $dialogContent.dialog("close");
	         });
	         
	         $("#save").click(function(){
	        	 $('#imagine_load').css("visibility","visible");
	        	 calEvent.start = new Date(startField.val());
	             calEvent.end = new Date(endField.val());
	             calEvent.lucrareid = $('#lucrareid').val();
	             calEvent.clientid = $('#clientid').val();
	             calEvent.client = $('#clientid').val();
	             calEvent.adresaid =  $('#adresaid').val();
	             calEvent.adresa = $('#adresa').val();
	             calEvent.title = $('#eveniment').val();
	             calEvent.angajatid = $('#angajatid').val();
	             calEvent.old_angajatid = $('#angajatid').val();	
	             calEvent.tehnicieni = $('#tehnicieni').val().join(",");
	             calEvent.obs = $('#obs').val();
	             calEvent.type = $('#type').val();
	             
	             if ($('#tehnicieni').val()) {
		             $.ajax({
		     				type: "POST",
		     				url: req + 'insertProgramari',
		     				dataType: "json",
		     				context: this,
		             		data: $('#ScheduleForm').serialize(),// + '&eventUser =' + $('#tehnicieni').val().join(",") ,
		     				success: function(responseText) {
		     					if(responseText.err != true){
			     					calEvent.id = responseText.id;
			     					calEvent.reprogramari = responseText.reprogramari;
			     					calEvent.alerte = responseText.alerte;
			     					calEvent.madebyName = responseText.madebyName;
			     					calEvent.madeTime = responseText.madeTime;
			     					//$calendar.weekCalendar("updateEvent", calEvent);
			     					//updateData(calEvent, $event);
			     					resetCal(daystoshow);
			     					$dialogContent.dialog("close");
		     					}
		     					$('#imagine_load').css("visibility","hidden");	
		     				}  	    		
			      	});
	             }
		         else	{
		        	 alert('Selectati cel putin un angajat.');
		         }
	         })             

			//$dialogContent.find(".date_holder").text($calendar.weekCalendar("formatDate", calEvent.start));
	        setupStartAndEndTimeFields(startField, endField, calEvent, $calendar.weekCalendar("getTimeslotTimes", calEvent.start));
	        $event.find(".wc-time").html('<div class="tool" style="font-size:12px;">' + calEvent.title + '</div>');
	        $event.find(".wc-title").html('<div class="tool" style="font-size:12px;">' + calEvent.obs + '</div>');	
	        $(window).resize().resize(); //fixes a bug in modal overlay size ??
		},
		
		
	        
		eventClick : function(calEvent, $event) { 

			if (calEvent.readOnly) {
				return;
			} 
			var $dialogContent = $("#event_edit_container");
			resetForm($dialogContent);
			
			calEvent.medici = $('#calendar').weekCalendar('option', 'medici');			
			if ($('#calendar').weekCalendar('option', 'showAsSeparateUsers') == false) {
				calEvent.userId = 0;
			}
			
			$('#id').val(calEvent.id); 
			$('#start').val(calEvent.start);
			$('#end').val(calEvent.end);
			$('#lucrareid').val(calEvent.lucrareid);
			$('#title').val(calEvent.title);			
			$('#angajatid').val(calEvent.angajatid);
			$('#obs').val(calEvent.obs);
			$("#tip_" + calEvent.type).attr("checked", true);			
			$('#madeby').val(calEvent.madeby);
			$('#madebyName').val(calEvent.madebyName);
			$('#madetime').val(calEvent.madeTime);			
			$('#type').val(calEvent.type);   
			$('#angajat').val(calEvent.angajatid);
			//showTehnicieni(calEvent.tehnicieni);
			$('#client').val(calEvent.client);
			$('#adresa').val(calEvent.adresa);
			//$('#numeangajat').val($("#sel_angajatid option[value=" + calEvent.angajatid + "]").text());
			//$('#numeangajat').val( calEvent.medici[calEvent.userId].nume );
 			
			$dialogContent.dialog({
				modal: true,
				showTitle:true,
				width: '350',
				title: "Modifica programare",
				close: function() {
					$calendar.weekCalendar("removeUnsavedEvents");					
					$("#tehnicieni").multiselect("uncheckAll");
					$("#tehnicieni").multiselect("destroy");
					$dialogContent.dialog("destroy");
					$dialogContent.hide();	
					$("#save").unbind('click');
					$("#delete").unbind('click');
					$("#cancel").unbind('click');
				},	            
			}).show();
			
			$("#delete").css('display','inline-block');
			$("#cancel").click(function(){
				$dialogContent.dialog("close");
			})	         
	         
			$("#save").click(function(){	
				$('#imagine_load').css("visibility","visible");
				calEvent.start = new Date(startField.val());
				calEvent.end = new Date(endField.val());
				calEvent.obs = $('#obs').val();//obsField.val();				
				calEvent.type = $('#type').val();//typeField.val(); 
				
				if ($('#tehnicieni').val()) {
	            	
					$.ajax({
						type: "POST",
						url: req + 'updateProgramari',	
						context: this,
						data: $('#ScheduleForm').serialize() + "&old_angajatid = " + calEvent.old_angajatid,
						dataType: "json", 
						success: function(responseText) {		
	     					if(responseText.err != true){
								calEvent.id = responseText.eventId;
								calEvent.alerte = responseText.alerte;
								calEvent.reprogramari = responseText.reprogramari;
								calEvent.madebyName = responseText.madebyName;
								calEvent.madeTime = responseText.madeTime;	     					
								//$calendar.weekCalendar("updateEvent", calEvent);
								//updateData(calEvent, $event);
								resetCal(daystoshow);
								$dialogContent.dialog("close");								
	     					}
	     					$('#imagine_load').css("visibility","hidden");
							//_log("ceva" + $calendar.weekCalendar("serializeEvents"));
						}  	    		
					});
				}
		        else	{
		        	alert('Selectati cel putin un angajat.');
		        }
			})
	         
			$("#delete").click(function(){
				var $dialogDel = $('#msgDelete');
				//$('#imagine_load').css("visibility","visible");
				$dialogDel.dialog({
					resizable: false,
					modal: true,
					width: '450',
        			buttons: {
        				"Sterge": function() {
        					$.ajax({
        		   				type: "POST",
        		   				url: req + 'deleteProgramari',
        		   				data: { id: $('#id').val(), del_angajatid:$('input[name=del_angajatid]:checked').val()},//calEvent.id
        		   				dataType: "json", 
        		   				context: $('#ScheduleForm'),
        		   				success: function(responseText) {
        		   					if(responseText.err != true){
	        		   					//$('.ev-' + calEvent.id).remove();//calEvent.id
	        		   					resetCal(daystoshow);	        		                    
	        		                    $dialogContent.dialog("close");
        		   					}
        		   					$dialogDel.dialog("close");
	        		                $('#imagine_load').css("visibility","hidden");
        		   				}  
        					}); 
        				},
        				"Renunta": function() {
        					$dialogDel.dialog("close");
        				}
	        		},
        			open:	function(event, ui) { 
        				$('.ui-dialog-buttonpane').find('button:contains("Sterge")').addClass('btn-danger');
        				$('.ui-dialog-buttonpane').find('button:contains("Renunta")').addClass('btn-primary');
        				$('#del_angajatid').val( $('#angajatid').val() );
        				$('#del_angajat').text( calEvent.medici[calEvent.userId].nume );
        				//_log('x' + $('#numeangajat').val());
        			},
	        		close: function() {
						$dialogDel.dialog("destroy");
						$dialogDel.hide();	
					}        			
        		});	        	 
			})	 

	         var startField = $dialogContent.find("select[name='start']").val(calEvent.start);
	         var endField = $dialogContent.find("select[name='end']").val(calEvent.end);
	         $dialogContent.find(".date_holder").text($calendar.weekCalendar("formatDate", calEvent.start));
	         setupStartAndEndTimeFields(startField, endField, calEvent, $calendar.weekCalendar("getTimeslotTimes", calEvent.start));
	         $(window).resize().resize(); //fixes a bug in modal overlay size ??
			
	    },
	    
	    
	    eventRender: function(calEvent, $event) {
	    	renderEvent(calEvent, $event);
	    },
	    
	    
	    eventAfterRender: function(calEvent, $event) {
	    	renderEvent(calEvent, $event);
		},
		
		   
	    eventDrop : function(calEvent, $event) {
	    	/* nu lasa o programare anterioare datei curente
	    	if(calEvent.id) {
	            if(calEvent.end.getTime() < new Date().getTime()) {
	                $("#calendar").weekCalendar("removeEvent", calEvent.id);
	                $("#calendar").weekCalendar("updateEvent", $event);
	            }
	        }
	        */	
	    	
	    	// retine angajatul vechi
	    	var old_angajatid = calEvent.angajatid;
	    	
			calEvent.medici = $('#calendar').weekCalendar('option', 'medici');			
			if ($('#calendar').weekCalendar('option', 'showAsSeparateUsers') == false) {
				calEvent.userId = 0;
			}
			//angajatul nou, dupa drop
			var new_angajatid = calEvent.medici[calEvent.userId].angajatid;
			var tehnicieni = calEvent.tehnicieni.toString();
	    	calEvent.tehnicieni = calEvent.tehnicieni.toString().replace(old_angajatid, new_angajatid);
	    	updateData(calEvent, $event);
	    },
	    
	    
		eventResize : function(calEvent, $event) {
	    //eventResize: function(newCalEvent, oldCalEvent, $event) {			
			updateData(calEvent, $event);			
	    },	    
	    
	    eventMouseover: function(calEvent, $event) {   		
    		$(".wc-time").tipTip({
	    		maxWidth: "auto", 
	    		defaultPosition: "top",
	    		delay: 800,
	    		activation: "hover"
	    	});
	    },
	    
	    eventMouseout: function(calEvent, $event) {

	    },	
	    
	    eventDrag: function(calEvent, $event) {
	    	
	    },
	    
	    /*
	    setEventUserId : function(userId, calEvent, calendar) {
			var user = 0;
			if ($('#calendar').weekCalendar('option', 'showAsSeparateUsers') == false) {
				calEvent.userId = 0;
			}
			else {
				calEvent.userId = userId;
			}			
			return calEvent;
		},
		
		
		getEventUserId: function(calEvent, calendar) {
			var user = 0;
			if ($('#calendar').weekCalendar('option', 'showAsSeparateUsers') == false) {
				user = calEvent.userId;
			}			
			alert(user);
			return user;
		}, 
	    	
	     
		changedate : function($calendar, newDate) {
	  	   
		},
	  
		getUserName : function(user, index, calendar) {
			alert(user);
			return user;
		},
		*/ 
	
		noEvents: function() {
			
		},
   
	});
	
	resetCal(daystoshow);

	

});

	var $calendar = $('#calendar');	
	
	function updateData(calEvent, $event) {	
		$('#imagine_load').css("visibility","visible");
		$.ajax({
			type: "POST",
			url: req + 'updateProgramari',
			data: { 
				id: calEvent.id, 
	  			angajatid: calEvent.angajatid, 
	  			old_angajatid: calEvent.old_angajatid,
	  			lucrareid: calEvent.lucrareid,
	  			title: calEvent.title,
	  			start: calEvent.start,
	  			end: calEvent.end,
	  			type: calEvent.type,
	  			obs: calEvent.obs,
	  			tehnicieni: calEvent.tehnicieni,
	  		},
			dataType: "json", 
			success: function(responseText) {
				if (responseText.err == false) {
					calEvent.reprogramari = responseText.reprogramari;
					calEvent.angajatid = responseText.angajatid;
					calEvent.old_angajatid = responseText.angajatid;
					calEvent.id = responseText.eventId;
					calEvent.alerte = responseText.alerte;
					calEvent.madebyName = responseText.madebyName;
					calEvent.madeTime = responseText.madeTime;
					calEvent.tehnicieni = responseText.tehnicieni;
					calEvent.prezentat = responseText.prezentat;
					//$calendar.weekCalendar("updateEvent", $('.ev-' + calEvent.id));//
					$calendar.weekCalendar("updateEvent", calEvent);					
					//_log(calEvent);
		  			$('#imagine_load').css("visibility","hidden");
		  			resetCal(daystoshow);
		  			//_log($calendar.weekCalendar("serializeEvents"));		  			
		  			//_log("ceva" + $calendar.weekCalendar("serializeEvents"));
		  			//arr_event = $calendar.weekCalendar("serializeEvents");
				}				
			}  	    		
		});
	}


	function renderEvent(calEvent, $event) {
		
		var numeTehnician = $('#sel_angajatid option[value=' + calEvent.angajatid + ']').text();
    	var toolhtml = ''; 
    	//toolhtml = "<p>id: <b>" + calEvent.id + "</b></p>";
    	toolhtml += "<p>Lucrare: <b>" + calEvent.title + "</b></p>";
    	toolhtml += "<p>Adresa: <b>" + calEvent.adresa + "</b></p>";
    	toolhtml += "<p>Tehnician: <b>" + numeTehnician + "</b></p>";	    	
    	toolhtml += "<p>Programat de: <b>" + calEvent.madebyName + "</b></p>";
    	toolhtml += "<p>Programat la: <b>" + calEvent.madeTime + "</b></p>";
    	//toolhtml += "<p>Pentru: <b>" + calEvent.body + "</b></p>";
    	
    	var bc = "#68A1E5";
    	var fc = "#ffffff";
    	  
    	if (calEvent.type != 0)  {
    		var bc = $("#type" + calEvent.type).css('backgroundColor');
    		var ic = $("#type" + calEvent.type).css('background-image');
    		var fc = $("#type" + calEvent.type).css('color');				  
    	}
    	
    	if (calEvent.prezentat != 0){
    		$event.addClass('prezentat');
    	}

    	// Assign the defined color in the event css
		$event.find(".wc-time").css({"color":fc, "backgroundColor":bc});
		$event.css({"backgroundColor":bc, "background-image":ic, "color":fc});
		
		if(calEvent.end.getTime() < new Date().getTime()) {
			//$event.css("backgroundColor", "#aaa");
		}

		var reprogramari = (calEvent.reprogramari != 0) ? '<span class=\"nb-events\">' + calEvent.reprogramari + '</span>' : '';
		var alerte = (calEvent.alerte) ? '<span class=\"nb-alerts\"></span>' : '';			
		$event.find(".wc-time").html(reprogramari + '' + alerte + '' + calEvent.title).attr('title',toolhtml);
		$event.find(".wc-title").html(calEvent.adresa + '<br/>' + calEvent.obs);
		
		$event.addClass('ev-' + calEvent.id);		
	}


	function select_tip($vals) {
		$("#event_edit_container").find("input[name='type']").val($vals);	
	}
	

	/*
	 * Sets up the start and end time fields in the calendar event
	 * form for editing based on the calendar event being edited
	 */
	function setupStartAndEndTimeFields($startTimeField, $endTimeField, calEvent, timeslotTimes) {
		
		$startTimeField.empty();
		$endTimeField.empty();
		//.getTime()/1000
	
		for (var i = 0; i < timeslotTimes.length; i++) {
			var startTime = timeslotTimes[i].start;
			var endTime = timeslotTimes[i].end;
			var startSelected = "";
			if (startTime.getTime() === calEvent.start.getTime()) {
				startSelected = "selected=\"selected\"";
			}
			var endSelected = "";
			if (endTime.getTime() === calEvent.end.getTime()) {
				endSelected = "selected=\"selected\"";
			}
			$startTimeField.append("<option value=\"" + startTime + "\" " + startSelected + ">" + timeslotTimes[i].startFormatted + "</option>");
			$endTimeField.append("<option value=\"" + endTime + "\" " + endSelected + ">" + timeslotTimes[i].endFormatted + "</option>");
	
			$timestampsOfOptions.start[timeslotTimes[i].startFormatted] = startTime.getTime();
			$timestampsOfOptions.end[timeslotTimes[i].endFormatted] = endTime.getTime();
	
		}
		$endTimeOptions = $endTimeField.find("option");
		$startTimeField.trigger("change");
	}
	
	var $endTimeField = $("select[name='end']");
	var $endTimeOptions = $endTimeField.find("option");
	var $timestampsOfOptions = {start:[],end:[]};
	
	//reduces the end time options to be only after the start time options.
	$("select[name='start']").change(function() {
		var startTime = $timestampsOfOptions.start[$(this).find(":selected").text()];
		var currentEndTime = $endTimeField.find("option:selected").val();
		$endTimeField.html(
				$endTimeOptions.filter(function() {
					return startTime < $timestampsOfOptions.end[$(this).text()];
				})
		);

		var endTimeSelected = false;
		$endTimeField.find("option").each(function() {
			if ($(this).val() === currentEndTime) {
				$(this).attr("selected", "selected");
				endTimeSelected = true;
				return false;
			}
		});

		if (!endTimeSelected) {
			//automatically select an end date 2 slots away.
			$endTimeField.find("option:eq(1)").attr("selected", "selected");
		}

	});	

	
	
	function resetCal($zile) { 
		daystoshow = $zile;
		$('button').removeClass('current');
		$('.day' + $zile).addClass('current');
		$('#calendar').weekCalendar('clear');
		$('#imagine_load').css("visibility","visible");
		if ($zile > 1) {	//mai multe zile, 1 user
		 	$calendar.weekCalendar({ 	
		 		showAsSeparateUsers: false,
		 		data: function(start, end, callback) {             	  
		    	   	var timpul = $( "#datepicker" ).datepicker("getDate");
					var day = $.datepicker.formatDate('yy-mm-dd 00:00:00',timpul);
					var angajatid = $("#sel_angajatid").val();
					
					$.ajax({
						type: "POST",
						url: req + 'getProgramari',
						data: {activeday: day, angajat: angajatid, days:$zile},
						dataType: "json", 
						success: function(data){
							callback(data);
							$('#imagine_load').css("visibility","hidden");
							//_log(data);
							UpdateCalendar(data.calendar_events);
						}						
					}); 
					return false;
			 		},
		 		daysToShow: $zile,	 		
		 		users: [],
		   })
		   $calendar.weekCalendar('refresh');
		}
		else {
			$calendar.weekCalendar({ 
				showAsSeparateUsers : true,
				data: function(start, end, callback) {             	  
					var timpul = $( "#datepicker" ).datepicker("getDate");
					var day = $.datepicker.formatDate('yy-mm-dd 00:00:00',timpul);
					var angajatid = $("#sel_angajatid").val();
					//$('#angajatid').prop('readonly', true).append('<option value="0" selected="selected">Toti medicii</option>');
					$.ajax({
						type: "POST",
						url: req + 'getProgramari',
						data: {activeday: day, angajatid: "0", days:1},
						dataType: "json", 							
						//success: callback
						success: function(data){
							callback(data);
							//_log(data);
							$('#imagine_load').css("visibility","hidden");
							UpdateCalendar(data.calendar_events);
						}
					});	
					return false;
		 		},
		 		daysToShow: $zile,
			})
			$calendar.weekCalendar('gotoDate', $.datepicker.formatDate('yy-mm-dd 00:00:00', $( "#datepicker" ).datepicker("getDate")));	
		}
	 }

	
	function resetForm($dialogContent) {
	    $dialogContent.find("input").val("");
	    $dialogContent.find("textarea").val("");
	    $dialogContent.find("[name=tip]").removeAttr("checked");
	}

	
	
	
	//pentru multiplicarea alertelor
	$('.btnAdd').click( function() {
	    var num     = $('.clonedInput').length-1;
	    var newNum  = new Number(num + 1);
	    var newElem = $(':first.clonedInput').clone().attr('id', 'input' + newNum);
	    newElem.children(':first').attr('id', 'name' + newNum);//.attr('name', 'name' + newNum);
	    newElem.find('.alert_type').val("");
	    newElem.find('.alert_value').val("");
	    newElem.find('.alert_interval').val("");
	    newElem.find('.alertid').val("");

	    $(':last.clonedInput').after(newElem);
	    $('.btnDel').css('display','inline-block');
	    if (newNum == 4) {
	    	$('.btnAdd').css('display','none');
	    }
	       
	});


	$('.btnDel').live('click', function() {
	    var num = $('.clonedInput').length;
	    //$('#input' + num).remove();
	    $(this).parents('.clonedInput').remove();
	    $('.btnAdd').css('display','inline-block');
	    if (num-1 == 1) {
	    	$('.btnDel').css('display','none');
	    }        
	});
	
	$('#save1').click(function() {
		
		BeforeValidation('ScheduleForm');
		var $valori = $('.clonedInput');
		
		$('.clonedInput').each(function() {
			if($(this).find('.alert_interval').val() == "minute") {
				if($(this).find('.alert_value').val()%5 != 0) {
					alert("La selectarea perioadei alertei in minute, valoarea intervalului in minute trebuie sa fie multiplu de 5.");
					//ErrField('', 'alert_value_' + alertid, '');
					return false;
				}
			}		
	     });
		
	});	
	
	function UpdateCalendar(data) {
		
		$('.event_no_holder').html('');
		 if (data != null) {
			var count = data.length;
	        for (var i = 0; i < count; i++) {
	        	
	        	var day = data[i].event_day;
	        	var no = data[i].event_no;

	        	//$('<span class="nb-events with-tip" title="' + no + ' programri">' + no + '</span>').appendTo($('.full_date_' + day + ' a'));
	        	$('<div style="display:block;position:relative;" class="event_no_holder"><span class="nb-events with-tip" title="' + no + ' programari">' + no + '</span></div>').insertBefore($('.full_date_' + day + ' a'));
	        }
		}
		
	}
	
	function UpdateCalendarMonth(date){
		//var timpul = $( "#datepicker" ).datepicker("getDate");
		//var day = $.datepicker.formatDate('yy-mm-dd',timpul);
		//_log(date);
		$.ajax({
			type: "POST",
			url: req + 'getProgramariMonth',
			data: {activeday: date, angajat: $("#sel_angajatid").val(), days:1},
			dataType: "json", 							
			//success: callback
			success: function(data){
				//$('#imagine_load').css("visibility","hidden");
				UpdateCalendar(data.calendar_events);
			}
		});	
	}