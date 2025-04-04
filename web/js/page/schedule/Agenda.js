jQuery(document).ready(function() {    
	var date = new Date();
    var d = date.getDate();
    var m = date.getMonth();
    var y = date.getFullYear();

    var h = {};
    
    var old_angajatid;
    var new_angajatid;
    
    setupQuarters($( "#start" ));
    setupQuarters($( "#end" ));
    $("#date_start, #date_end").datepicker({
		dateFormat: 'dd.mm.yy',
		showOn: 'focus',
		//dateFormat: 'dd.mm.yy',
		beforeShow: function(inputElem, inst) {
		    var zi = Number($(inputElem).closest('.modal').css('z-index'));
		    $(inputElem).css('z-index',zi+1);
		}
	}).datepicker();
    
    $.datepicker.setDefaults( $.datepicker.regional["ro"] );
    
    $( "#datepicker" ).datepicker({    	
		dateFormat: 'yy-mm-dd',
		showOtherMonths: true,
		selectOtherMonths: true,
		firstDay: 1,		
	    onSelect: function(dateText, inst) {
			$('#calendar').fullCalendar( 'gotoDate', moment(dateText).format('YYYY-MM-DD') );
		},
		onChangeMonthYear: function(year, month, inst) {
			$('#calendar').fullCalendar( 'gotoDate', moment(year + '-' + month + '-1').format('YYYY-MM-DD') );
		}
	});
    
    $('#angajatid').change(function(){
    	$('#calendar').fullCalendar( 'refetchEvents' );
    })

    
    $('.selectpicker').selectpicker({
		style: "btn-default btn-sm"
    });
    
    loadGridLucrari();
	
    /*
    $("#eventStart, #eventEnd").datetimepicker({
        dateFormat: 'yy-mm-dd',
        timeFormat: 'HH:mm',
        hourGrid: 4,
        minuteGrid: 15,
        hourMin: 8,
        hourMax: 22,
        showOn: 'focus',
        stepMinute: 15,
        currentText: 'Acum',
        closeText: 'Select',
    });
    */
    /*
    if (App.isRTL()) {
        if ($('#calendar').parents(".portlet").width() <= 720) {
            $('#calendar').addClass("mobile");
            h = {
                right: 'title, prev, next',
                center: '',
                left: 'agendaDay, agendaWeek, month, today'
            };
        } else {
            $('#calendar').removeClass("mobile");
            h = {
                right: 'title',
                center: '',
                left: 'agendaDay, agendaWeek, month, today, prev,next'
            };
        }
    } else {
        if ($('#calendar').parents(".portlet").width() <= 720) {
            $('#calendar').addClass("mobile");
            h = {
                left: 'title, prev, next',
                center: '',
                right: 'today,month,agendaWeek,agendaDay'
            };
        } else {
            $('#calendar').removeClass("mobile");
            h = {
                left: 'title',
                center: '',
                right: 'prev,next,today,month,agendaWeek,agendaDay'
            };
        }
    }
	
*/

    $('#calendar').fullCalendar('destroy'); // destroy the calendar
    var calendar = $('#calendar').fullCalendar({ //re-initialize the calendar
        schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
        // header: h,
        googleCalendarApiKey: 'AIzaSyCYcpUO0cAQQixpEKmJF8sgaBtKJBfOolU',
        eventSources: [
        	//{googleCalendarId: 'en.usa#holiday@group.v.calendar.google.com'},
        	{
        	googleCalendarId: 'branea@halmadent.ro',
        	className: 'google-event'
    		},
        ],
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'agendaDay,agendaTwoDay,agendaWeek,month'//,listDay,listWeek,listMonth'
        },
        buttonText: {
            listMonth: 'List Month',
            listYear: 'List Year',
            listWeek: 'List Week',
            listDay: 'List Day'
        },
        allDaySlot: true,
        slotLabelFormat:"HH:mm",
        slotDuration: '00:15',
        slotLabelInterval: '01:00',
        axisFormat: 'h:mm a',
        defaultView: 'agendaWeek',//'agendaDay', // change default view with available options from http://arshaw.com/fullcalendar/docs/views/Available_Views/
        nowIndicator: true,
        editable: true,
        eventStartEditable: true,
        eventResourceEditable: true,
        eventLimit: true,
        droppable: true, // this allows things to be dropped onto the calendar !!!
        selectable:true,
        selectHelper: true,        
        //resources: angajati,
        minTime: '07:00:00',
        maxTime: '24:00:00',
        // slotMinutes: 15,
        scrollTime: '08:00', // undo default 6am scrollTime
        views: {
            agendaOneDay: {
                type: 'agenda',
                duration: { days: 1 },
                // views that are more than a day will NOT do this behavior by default so, we need to explicitly enable it
                groupByResource: true,
                //// uncomment this line to group by day FIRST with resources underneath
                groupByDateAndResource: true
            }
        },
        // allDaySlot: true,
        lazyFetching: false,
        eventOverlap: false,
        forceEventDuration:true,
        columnFormat: 'dddd',
        ignoreTimezone: false,
        
        
        events: function(start, end, timezone, callback) {
        	var view = $('#calendar').fullCalendar('getView');
	         $.ajax({
	         	type: "POST",
	     		url: req + 'loadCalendar',
	            dataType: 'json',
	            data: {
	            	start: moment(start).format('YYYY-MM-DD'),
	        		end: moment(end).format('YYYY-MM-DD'),
	        		angajatid: $('#angajatid').val(),
	        		view: view.type 
	            },
	            success: function(msg) {
	            	var events = msg.events;
	            	
	            	events.forEach(function(item, i) { 
	            		item.allDay == '0' ? item.allDay = false : item.allDay = true; 
	            		//_log(item.allDay);
	            	});
	            	_log(events);
	            	callback(events);
	            	//_log(events);
	            }
	         });
        },
		
        eventRender: function(eventObj, $el) {
            $el.popover({
              title: eventObj.title,
              content: eventObj.description,
              trigger: 'hover',
              placement: 'top',
              container: 'body'
            });
        },
        
        eventRender1: function(event, element, view) { 
        	//_log('render');
        	//_log(event.end);
        	/*
        	if(event.end - event.start >= 86340000 || event.end == null){ 
        		$(element).find(".fc-time").remove(); 
        		event.allDay = true; 
        		event._allDay = true; 
        	}
        	*/ 
        },
        
        dayClick: function(date, allDay, jsEvent, view) {
        	_log('dayClick');
        	//calendar.fullCalendar('renderEvent', { title: 'YOUR TITLE', start: date, allDay: true }, true );
            $('#date').val(moment(start).format('DD.MM.YYYY'));
            $('#start').val(moment(start).format('HH:mm'));
            $('#end').val(moment(end).format('HH:mm'));
            /*
            if(event.end) {
              $('#end_date').val(moment(event.end).format('YYYY/MM/DD HH:mm'));
            } else {
              $('#end_date').val(moment(event.start).format('YYYY/MM/DD HH:mm'));
            }
            */
            $('#editSchedule').modal();
        },

        select: function(start, end, jsEvent, view, resource, callback) {
        	_log(jsEvent);
        	_log(resource);
        	//_log(view.type);
        	//_log(resource);
            $('#date_start').val(moment(start).format('DD.MM.YYYY'));
            $('#date_end').val(moment(end).format('DD.MM.YYYY'));
            $('#start').val(moment(start).format('HH:mm'));
            $('#end').val(moment(end).format('HH:mm'));
            
            
            //var starttime = moment(start).format('MMMM Do YYYY h:mm a'); 
            //var endtime = moment(end).format('h:mm a'); 
            var allDay = !start.hasTime() && !end.hasTime();
            //alert(allDay);
            
            
            /*
            if(event.end) {
              $('#end_date').val(moment(event.end).format('YYYY/MM/DD HH:mm'));
            } else {
              $('#end_date').val(moment(event.start).format('YYYY/MM/DD HH:mm'));
            }
            */
            if(view.type == 'agendaDay' && typeof(resource) !== 'undefined') $('#tehnicieni').selectpicker('val', resource.id);
            $('#editSchedule').modal();
            
        },
        
        eventClick: function(event, jsEvent, view){
        	_log('event_click');
        	resetareForm("ScheduleForm");
        	$('#eventid').val(event.id);
        	$('#lucrareid').val(event.lucrareid);
        	$('#angajatid').val(event.angajatid);
        	$('#clientid').val(event.clientid);
        	$('#adresaid').val(event.adresaid);
        	
            $('#title').val(event.title);
            $('#description').val(event.description);
            $('#client').val(event.client);
            $('#adresa').val(event.description);
            var tehnicieni = event.tehnicieni;
            $('#tehnicieni').selectpicker('val', tehnicieni.toString().split(','));
            //$('#description').val(event.description);
            $('#madebyName').val(event.madebyName);
            $('#madeTime').val(event.madeTime);
            
            $('#date_start').val(moment(event.start).format('DD.MM.YYYY'));
            $('#date_end').val(moment(event.end).format('DD.MM.YYYY'));
            $('#start').val(moment(event.start).format('HH:mm'));
            $('#end').val(moment(event.end).format('HH:mm'));
            $("#tip_" + event.type).attr("checked", true);
            $('#obs').text(event.obs);

            if(event.end) {
              $('#end_date').val(moment(event.end).format('YYYY/MM/DD HH:mm'));
            } else {
              $('#end_date').val(moment(event.start).format('YYYY/MM/DD HH:mm'));
            }
            
            $('#editSchedule').modal();
        },
        
        eventDrop: function( event, delta, revertFunc, jsEvent, ui, view){
        	new_angajatid = event.resourceId;
        	
        	var tehnicieni = event.tehnicieni.toString();
	    	event.tehnicieni = event.tehnicieni.toString().replace(old_angajatid, new_angajatid);
        	
        	_log('eventDrop' + event.tehnicieni);
            //var start, end = '';
            //console.log('eventDrop', event);
            if (event.allDay) {
                start = moment(event.start).set('hour', 0);
                end = moment(event.end).set('hour', 23);
            } else {
                //start = event.start;
                //end = event.end;
                $('#date').val(moment(event.start).format('DD.MM.YYYY'));
                $('#start').val(moment(event.start).format('HH:mm'));
                $('#end').val(moment(event.end).format('HH:mm'));
            }
            updateEvent(event);
            //$('#editSchedule').modal();
            /*
            $.ajax({
                url: req + 'eventDropCalendar',
                type: "POST",
                dataType: 'json',
                data: {
                    eventId: event.id,
                    eventStart: start.format(),
                    eventEnd: end.format(),
                },
                success: function(event){
                }
            });
            */
        },
        
        eventDragStop: function( event, jsEvent, ui, view ) {
        	//_log('dragStop');
        	old_angajatid = event.resourceId;
        	_log('dragStop' + old_angajatid);
        	/*
            if(isEventOverDiv(jsEvent.clientX, jsEvent.clientY)) {
                $('#calendar').fullCalendar('removeEvents', event._id);
                $.ajax({
                    url: req + 'dropEvent',
                    type: "POST",
                    dataType: "json",
                    data: {
                        eventId: event.id
                    },
                    success: function (event) {
                        calendar.fullCalendar('refetchEvents');
                    }
                })
            }
            */
        },
        
        eventRender: function(event, element) {
        	if (event.type != '0'){        		
	        	element.css({
	        		'background-color': $('#type' + event.type).css('backgroundColor'),
	        		//'border-color': '#333333'
	        	})
	        	element.find('.fc-content').css({
	        		'color': $('#type' + event.type).css('color'),
	        	})
        	}
        	/*
            if (event.className == 'booked') {
                element.css({
                    'background-color': '#333333',
                    'border-color': '#333333'
                });
            }
            */
        },
        
        

        /*
        eventMove: function(event) {
        	_log('move');
            $.ajax({
                url: req + 'resizeCalendar',
                type: "POST",
                dataType: 'json',
                data: {
                    eventId: event.id,
                    eventStart: event.start.format(),
                    eventEnd: event.end.format(),
                },
                success: function(event){
                }
            })
        },
        */
        eventResize: function(event) {
        	_log('resize');
        	updateEvent(event);
        	/*
            $.ajax({
                url: req + 'resizeCalendar',
                type: "POST",
                dataType: 'json',
                data: {
                    eventId: event.id,
                    eventStart: event.start.format(),
                    eventEnd: event.end.format(),
                },
                success: function(event){
                }
            })
            */
        },
        
        
        /*
        eventClick:function(event, element){
        	_log('click');
            $('#editEvent').modal('show');
            if (event.id){
                $('#titleAgenda').html('Edit Event');
            } else {
                $('#titleAgenda').html('Add Event');
            }

            $('#eventStart').val(event.start.format());
            if (event.end == null){
                $('#eventEnd').val(event.end) ;
            } else {
                $('#eventEnd').val(event.end.format()) ;
            }
            $('#eventTitle').val(event.title);
            $('#eventDescription').val(event.description) ;
            $('#eventColor').attr('background-color', event.backgroundColor).val();
            $('#eventType').val(event.type) ;

            $('#AgendaEventForm_save').off().click(function () {
                var Form = $('#AgendaEventForm');

                $.ajax({
                    url: req + 'eventClickCalendar',
                    type: "POST",
                    dataType: 'json',
                    data: Form.serialize() + '&eventId=' + event.id,
                    context: this,
                    success: function (responseText) {

                        if (responseText.err != true){
                            calendar.fullCalendar('refetchEvents');
                            $('#editEvent').modal('hide');
                            resetareForm('AgendaEventForm');
                        }
                    }
                });
            });

            $('#AgendaEventForm_cancel').click(function () {
                resetareForm('AgendaEventForm');
            });
        },
        */
                
    });
});

$('#editSchedule').on('shown.bs.modal', function (e) {
  
})

$('#editSchedule').on('hidden.bs.modal', function () {
	resetareForm('ScheduleForm');
})

function select_tip($vals) {
	$("#type").val($vals);	
}

$('#ScheduleForm_save').off().click(function(event){
	//calendar.fullCalendar('renderEvent', { title: 'YOUR TITLE', start: event.start, end: event.end, allDay: false }, true );
	var Form = $("#ScheduleForm");
	$.ajax({
     	type: "POST",
 		url: req + 'saveProgramare',
        dataType: 'json',
        data: Form.serialize(),// + '&start=' + start.format('YYYY-MM-DD HH:mm:00') + '&end=' + end.format('YYYY-MM-DD HH:mm:00'),
        success: function(responseText) {
        	//var events = msg.events;
        	//callback(events);
        	$('#calendar').fullCalendar('renderEvent', { 
        				title: 'YOUR TITLE', 
        				start: start, 
        				end: end, 
        				allDay: false,
        				id: responseText.id
        				}, true );
        	$('#editSchedule').modal('hide');
        	$('#calendar').fullCalendar('unselect');
        	$('#calendar').fullCalendar('refetchEvents');
        	$('#gridLucrari').DataTable().ajax.reload();
        }	
    });
});

$('#ScheduleForm_delete').off().click(function(event){
	var Form = $("#ScheduleForm");
	$.ajax({
     	type: "POST",
 		url: req + 'deleteProgramare',
        dataType: 'json',
        data: Form.serialize(),
        success: function(responseText) {
        	//var events = msg.events;
        	//callback(events);
        	$('#calendar').fullCalendar('removeEvents',event.id);        	
        	$('#editSchedule').modal('hide');
        	$('#calendar').fullCalendar('unselect');
        	$('#calendar').fullCalendar('refetchEvents');
        }	
    });
});

function updateEvent(event) {	
	var view = $('#calendar').fullCalendar('getView');
	_log(view.type);
	$.ajax({
		type: "POST",
		url: req + 'updateProgramari',
		data: { 
			id: event.id, 
  			tehnicieni: event.tehnicieni, 
  			date: moment(event.start).format('DD.MM.YYYY'),
  			lucrareid: event.lucrareid,
  			start: moment(event.start).format('HH:mm'),
  			end: moment(event.end).format('HH:mm'),
  			type: event.type,
  			obs: event.obs
  		},
		dataType: "json", 
		success: function(responseText) {
			if (responseText.err == false) {
				_log('reusit');
				$('#calendar').fullCalendar('refetchEvents');				
			}				
		}  	    		
	});
}

function setupQuarters($select){
	//var quarterHours = ["00", "15", "30", "45"];
	var quarterHours = ["00", "30"];
	var times = [];
	for(var i = 0; i < 24; i++){
	  for(var j = 0; j < 2; j++){
	    var time = i + ":" + quarterHours[j];
	    if(i < 10){
	      time = "0" + time;
	    }
	    $select.append("<option value=\"" + time + "\">" + time + "</option>");
	  }
	}
}

function calcDataTableHeight() {
	return $(window).height() * 50 / 100;
}

function loadGridLucrari(){
	var lucrari_dataTable = $('#gridLucrari').DataTable({
        "processing": true,
        "serverSide": true,        
        "language": {"url": web_path + "web/assets/datatables/ro.txt"},	
        "dom": "frti",
        "ajax":{
        	//url: web_path + lang + '/lucrari/ajax/LoadGridLucrari',
        	url: req + 'LoadGridSolicitari',
            type: "POST",
            data: function(d) {
            	d.finalizate = true            	
	        }
        },
        "scrollY": calcDataTableHeight(),
        "scrollX": true,
        "dom": 'Zf<"#toolbar">rtiS',
        //"dom": "Zlfrtip",
        "deferRender": true,
        "responsive": false,
        "searching": true,
        "autoWidth": false,
        "colReorder": false,
        "select": true,
        responsive: {
            details: {
                type: 'column',
                target: 'tr'
            }
        },
        "columns": [
        	{"data": null, "defaultContent": ''},//"className":'control',"orderable":false,"searchable":false,"data":null,"defaultContent": ''},
            {"data": "contractid"},
            {"data": "client"},
            {"data": "adresa"},
            {"data": "localitate"},
            {"data": "observatii"},
            {"data": "adresaid","bVisible": false},
            {"data": "clientid","bVisible": false}              
        ],
        "aoColumnDefs": [
			//{ "bSortable": false, "aTargets": [] },
			//{ "bSearchable": false, "aTargets": [] },
			//{ "className": "dt-body-right", "targets": []},
			//{ "className": "none", "targets": [3,4,5,6]},
			//{ "className": "control", "orderable": false, "targets":0}
		],
        "order": [
            [1, "desc"]
        ],	               
    });
	
	var table = $('#gridLucrari').DataTable();		
	$('#gridLucrari tbody').on('click', 'tr[role="row"]', function () {			
        var data = table.row(this).data();
        
        //var tr = $(this).closest('tr').parents('tr');  //this is the top tr of the child row
        //var prevtr = tr.prev('tr')[0];  //this is the row of the parent data
        //_log(prevtr);
        
        resetareForm('ScheduleForm');
		$("#lucrareid").val( data['lucrareid'] );
		$("#title").val( data['nume'] );
		$("#clientid").val( data['clientid'] );
		$("#adresaid").val( data['adresaid'] );
		$("#client").val( data['client'] );
		$("#adresa").val( data['adresa'] );
		$("#obs").text( data['deranjament'].replace(/<br\s*\/?>/gi, '\n') );
		//$("#obs").text( data['deranjament']replace(/\\n|\\r\\n/g, '\n') );
    });
	//table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
	//$(table.table().node()).find("tr:not(.parent)>tr:first-child").trigger("click"); 
}


$('#GridLucrari').click(function(event){
	$('.trSelected', this).each( function(){
		$("#lucrareid").val( $('td[abbr="lucrareid"] >div', this).text().trim() );
		$("#eveniment").val( $('td[abbr="nume"] >div', this).text().trim() );
		$("#clientid").val( $('td[abbr="clientid"] >div', this).text().trim() );
		$("#adresaid").val( $('td[abbr="adresaid"] >div', this).text().trim() );
		$("#client").val( $('td[abbr="nume"] >div', this).text().trim() );
		$("#adresa").val( $('td[abbr="adresa"] >div', this).text().trim() );
		
	})
});
