jQuery(document).ready(function() {    
	var date = new Date();
    var d = date.getDate();
    var m = date.getMonth();
    var y = date.getFullYear();

    var h = {};
    
    setupQuarters($( "#start" ));
    setupQuarters($( "#end" ));
    $("#date").datepicker({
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

    
    $('.selectpicker').selectpicker({
		style: "btn-default btn-sm"
    });
	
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
	
    var initDrag = function(el) {
        // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
        // it doesn't need to have a start or end
        var eventObject = {
            title: $.trim(el.text()), // use the element's text as the event title
            stick: true
        };
        // store the Event Object in the DOM element so we can get to it later
        el.data('eventObject', eventObject);
        // make the event draggable using jQuery UI
        el.draggable({
            zIndex: 999,
            revert: true, // will cause the event to go back to its
            revertDuration: 0 //  original position after the drag
        });
    };
*/
    var addEvent = function(title) {
        title = title.length === 0 ? "Untitled Event" : title;
        var html = $('<div class="external-event label label-default">' + title + '</div>');
        jQuery('#event_box').append(html);
        initDrag(html);
    };

    $('#external-events div.external-event').each(function() {
        initDrag($(this));
    });

    $('#event_add').unbind('click').click(function() {
        var title = $('#event_title').val();
        addEvent(title);
    });

    //predefined events
    $('#event_box').html("");
    // addEvent("Eveniment 1");

    var isEventOverDiv = function(x, y) {
        var external_events = $( '#external-events' );
        var offset = external_events.offset();
        offset.right = external_events.width() + offset.left;
        offset.bottom = external_events.height() + offset.top;

        // Compare
        if (x >= offset.left
            && y >= offset.top
            && x <= offset.right
            && y <= offset .bottom) { return true; }
        return false;

    };

    $('#calendar').fullCalendar('destroy'); // destroy the calendar
    var calendar = $('#calendar').fullCalendar({ //re-initialize the calendar
        schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
        // header: h,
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
        slotLabelFormat:"HH:mm",
        axisFormat: 'h:mm a',
        defaultView: 'agendaDay', // change default view with available options from http://arshaw.com/fullcalendar/docs/views/Available_Views/
        // slotMinutes: 15,
        nowIndicator: true,
        editable: true,
        eventStartEditable: true,
        eventLimit: true,
        droppable: true, // this allows things to be dropped onto the calendar !!!
        selectable:true,
        selectHelper: true,        
        resources: angajati,
        scrollTime: '08:00', // undo default 6am scrollTime
        views: {
            agendaOneDay: {
                type: 'agenda',
                duration: { days: 1 },
                // views that are more than a day will NOT do this behavior by default
                // so, we need to explicitly enable it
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
             $.ajax({
             	type: "POST",
         		url: req + 'loadCalendar',
                dataType: 'json',
                data: {
                	start: moment(start).format('YYYY-MM-DD'),
            		end: moment(end).format('YYYY-MM-DD')
                },
                success: function(msg) {
                	var events = msg.events;
                	callback(events);
                	_log(events);
                }
             });
        },
        
        dayClick: function(date, allDay, jsEvent, view) {
        	_log('dayClick');
        	calendar.fullCalendar('renderEvent', { title: 'YOUR TITLE', start: date, allDay: true }, true );
        },
        
        select: function(start, end, jsEvent, view, resource, callback) {
        	//_log(start + ', ' + end);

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
            $('#tehnicieni').selectpicker('val', resource.id);
            $('#editSchedule').modal();
            
        },
        
        eventClick: function(event, jsEvent, view){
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
            
            $('#date').val(moment(event.start).format('DD.MM.YYYY'));
            $('#start').val(moment(event.start).format('HH:mm'));
            $('#end').val(moment(event.end).format('HH:mm'));
            $("#tip_" + event.type).attr("checked", true);

            if(event.end) {
              $('#end_date').val(moment(event.end).format('YYYY/MM/DD HH:mm'));
            } else {
              $('#end_date').val(moment(event.start).format('YYYY/MM/DD HH:mm'));
            }
            
            $('#editSchedule').modal();
        },
        /*
        eventDragStop: function( event, jsEvent, ui, view ) {
        	//_log('dragStop');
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
        },
        */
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
        drop: function(date, allDay) { // this function is called when something is dropped
        	_log('drop');
            // retrieve the dropped element's stored Event Object
            var originalEventObject = $(this).data('eventObject');
            // we need to copy it, so that multiple events don't have a reference to the same object
            var copiedEventObject = $.extend({}, originalEventObject);
            // assign it the date that was reported
            copiedEventObject.start = date;
            copiedEventObject.allDay = allDay;
            copiedEventObject.className = $(this).attr("data-class");

            // render the event on the calendar
            // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
            $('#calendar').fullCalendar('renderEvent', copiedEventObject, true);

            // is the "remove after drop" checkbox checked?
            if ($('#drop-remove').is(':checked')) {
                // if so, remove the element from the "Draggable Events" list
                $(this).remove();
            }

            $.ajax({
                url: req + 'dropCalendar',
                type: "POST",
                dataType: "json",
                data: {
                    eventStart: copiedEventObject.start.format(),
                    eventEnd: null,
                    eventTitle: copiedEventObject.title,
                    eventColor: 'blue',
                    eventType: '',
                },
                success: function (insert) {
                }
            });
        },
        */
/*
        events: function (start, end, timezone, callback) {

            var days = moment().format('YYYY-MM-DD');

            $.ajax({
            	type: "POST",
                url: req + 'loadCalendar',
                dataType: "json",
                data: 'start=' + moment(start).format('YYYY-MM-DD') + '&end=' + moment(end).format('YYYY-MM-DD') + '&days=' + days,
                success:function (responseText) {
                	var doc = responseText.events;
                    var events = [];
_log(doc);
                    if (doc.events_calendar == null){
                        // $('#calendar').fullCalendar('renderEvent');
                        return events;
                    }

                    for (i=0; i< doc.events_calendar.length; i++){

                        var boolDays = true;
                        var start = moment(doc.events_calendar[i].eventStart).format('YYYY-MM-DD');
                        var end = moment(doc.events_calendar[i].eventEnd).format('YYYY-MM-DD');

                        if (  days == start && start == end){
                            boolDays = false;
                        } else {
                            boolDays = true;
                        }

                        events.push({
                            id: doc.events_calendar[i].eventId,
                            title: doc.events_calendar[i].client,
                            start: doc.events_calendar[i].eventStart,
                            end: doc.events_calendar[i].eventEnd,
                            //description: doc.events_calendar[i].eventDescription,
                            //type: doc.events_calendar[i].eventType,
                            //backgroundColor: App.getBrandColor(doc.events_calendar[i].eventColor),
                            //allDay: boolDays,
                            resourceId: doc.events_calendar[i].angajatid
                        });

                    }
                    callback(events);
                }
            });
        },
*/
        /*
        select: function(start, end, jsEvent, view, resource) {
        	_log('select');
            $('#editEvent').modal('show');
            if (event.id){
                $('#titleAgenda').html('Edit Event');
            } else {
                $('#titleAgenda').html('Add Event');
            }
            $('#eventStart').val(start.format("YYYY-MM-DD HH:mm"));
            $('#eventEnd').val(end.format("YYYY-MM-DD HH:mm")) ;
            $('#AgendaEventForm_save').off().on('click',function () {
                var Form = $('#AgendaEventForm');

                $.ajax({
                    url: req + 'selectCalendar',
                    type: "POST",
                    dataType: 'json',
                    data: Form.serialize(),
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
        
        eventResize: function(event) {
        	_log('resize');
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
        
        eventDrop: function(event, delta, revertFunc){
        	_log('eventDrop');
            var start, end = '';
            console.log('eventDrop', event);
            if (event.allDay) {
                start = moment(event.start).set('hour', 0);
                end = moment(event.end).set('hour', 23);
            } else
            {
                start = event.start;
                end = event.end;
            }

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
        },

        
    });
});

function select_tip($vals) {
	$("#type").val($vals);	
}

$('#ScheduleForm_save').off().click(function(event){
	//calendar.fullCalendar('renderEvent', { title: 'YOUR TITLE', start: event.start, end: event.end, allDay: false }, true );
	var Form = $("#ScheduleForm");
	$.ajax({
     	type: "POST",
 		url: req + 'saveProgramare',//insertProgramari',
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
        }
	
    });
});

function setupQuarters($select){
	var quarterHours = ["00", "15", "30", "45"];
	var times = [];
	for(var i = 0; i < 24; i++){
	  for(var j = 0; j < 4; j++){
	    var time = i + ":" + quarterHours[j];
	    if(i < 10){
	      time = "0" + time;
	    }
	    //times.push(time);
	    $select.append("<option value=\"" + time + "\">" + time + "</option>");
	  }
	}
}
