var map;
jQuery(document).ready(function() {
	
	/*
	$("#date_start, #date_end").datepicker({dateFormat: 'dd.mm.yy'}).datepicker();
	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
	$('#date_start').datepicker('setDate', new Date());
	var date2 = $('#date_start').datepicker('getDate');
    date2.setDate(date2.getDate()+30);
	$('#date_end').datepicker('setDate', date2);
	*/
	
	map = new GMaps({
        div: '#gmap_marker',
        zoom: 7,
        lat: 45.883907,
        lng: 25.9831301
    });
	
	loadServiceLocations();
	
	$('#loadMap').click(function(event){
		loadServiceLocations();
	});
	
	$('#service_map').click(function(event){
		loadServiceLocations();
	});
	
	$('#instalare_map').click(function(event){
		//loadInstalareLocations();
	});
	
	$('#solicitari_map').click(function(event){
		loadSolicitariLocations();
	});
	
	
});


function loadServiceLocations(){	
	markers_data = [];
	map.removeMarkers();
	$.ajax({
		type: "POST",
		url: req + 'loadServiceLocations',
		dataType: "json",
		context: this,
		data: {
			date_start: $('#date_start').val(),
			date_end: $('#date_end').val()
		},
		success: function(responseText){
			if(responseText.err != true) {
				items = responseText.data;
				for (var i = 0; i < items.length; i++) {
					var item = items[i];
					if (item.lat != undefined && item.long != undefined) {
						//var icon = 'https://foursquare.com/img/categories/food/default.png';
						//_log(web_path);
						var content = '<div id="'+item.contractid+'"><div class="gm-pop-wrap"><div class="gm-pop-head">'+item.client+'</div>';
						content += '<div class="gm-pop-adresa">'+item.adresa+'</div>';
						content += '<div class="gm-pop-details">'+item.details+'</div>';
						content += '<div class="gm-pop-details">'+item.observatii+'</div>';
						content += '<div class="gm-pop-angajat"><b>Angajat:</b> '+item.angajat+'</div>';
						//content += '<div class="gm-pop-angajatid"><select id="angajat_'+item.contractid+'"><option>Angajat1</option><option>Angajat1</option><option>Angajat1</option></select></div>';
						content += '<div class="gm-pop-angajat"><button class="atribuie" type="button" class="btn btn-success btn-sm" id="'+item.contractid+'">Atribuie</button></div>';
						content += '</div></div>';
						
						markers_data.push({
							lat : item.lat,
							lng : item.long,
							title : item.client,
							infoWindow: {
								//content: '<span style="color:#000">'+item.client+'<br>'+item.details+'<br>'+item.angajat+'</span>'
								content: content,
								maxWidth: 300
							},
							label : { text: 'A123' },
							/*
							click: function (e) {
								if (console.log) console.log(e);
								alert('You clicked in this marker');
							},
							*/							
							icon: {
								scaledSize : new google.maps.Size(22,40),
							    url : web_path + '/web/img/point-' + item.color + '.png',
							    labelOrigin: new google.maps.Point(0, 20),
							    //anchor: new google.maps.Point(26.5, 43),
							    scale: 1
							},							
							details: {
							     serviceid: item.serviceid,
							     author: 'HPNeo'
							 }
						});
						/*
						map.addMarker({
							lat : item.lat,
							lng : item.long,
							title : item.client,
							infoWindow: {
								content: '<span style="color:#000">HTML Content!</span>'
							},
							click: function (e) {
								if (console.log) console.log(e);
								alert('You clicked in this marker');
							},
							icon: {
								size : new google.maps.Size(32, 32),
							    url : icon
							}
						})
						*/
						
					}
				}
				map.addMarkers(markers_data);			
			}
		}
	});
	
	
	
	$('#1').bind( "click", function(){
		alert('ceva');
		_log($(this).attr('id'));
		$.ajax({  
	        type: "POST",  
	        url: req + 'atribuieService',
	        context: this,
	        //data: contractid=' + $('#contractid').val() + '&addArticol=' + addArticol + '&frecventa=' + $('#frecventa').val() + '&end_contract=' + $('#end_contract').val(),
	        success: function (responseText){
	        	var obj = jQuery.parseJSON(responseText);
	        	if(obj.err != true) {
	        		$("#gridDetContracte").DataTable().ajax.reload();
	        		$("#contract_det_id").val(obj.comanda_det_id);
	        	}
	        }
	    });
	})
}

function loadSolicitariLocations(){	
	markers_data = [];
	map.removeMarkers();
	$.ajax({
		type: "POST",
		url: req + 'loadSolicitariLocations',
		dataType: "json",
		context: this,
		data: {
			date_start: $('#date_start').val(),
			date_end: $('#date_end').val()
		},
		success: function(responseText){
			if(responseText.err != true) {
				items = responseText.data;
				for (var i = 0; i < items.length; i++) {
					var item = items[i];
					if (item.lat != undefined && item.long != undefined) {
						//var icon = 'https://foursquare.com/img/categories/food/default.png';
						//_log(web_path);
						var content = '<div class="gm-pop-wrap"><div class="gm-pop-head">'+item.client+'</div>';
						content += '<div class="gm-pop-adresa">'+item.adresa+'</div>';
						content += '<div class="gm-pop-details">'+item.details+'</div>';
						content += '<div class="gm-pop-details">'+item.observatii+'</div>';
						content += '<div class="gm-pop-angajat"><b>Angajat:</b> '+item.angajat+'</div>';
						content += '<div class="gm-pop-angajatid"><select><option>Angajat1</option><option>Angajat1</option><option>Angajat1</option></select></div>';
						content += '<br><div class="gm-pop-data"><b>Data:</b> '+item.data+'</div>';
						content += '</div>';
						
						markers_data.push({
							lat : item.lat,
							lng : item.long,
							title : item.client,
							infoWindow: {
								//content: '<span style="color:#000">'+item.client+'<br>'+item.details+'<br>'+item.angajat+'</span>'
								content: content,
								maxWidth: 300
							},
							label : { text: 'A123' },
							/*
							click: function (e) {
								if (console.log) console.log(e);
								alert('You clicked in this marker');
							},
							*/							
							icon: {
								scaledSize : new google.maps.Size(22,40),
							    url : web_path + '/web/img/point-' + item.color + '.png',
							    labelOrigin: new google.maps.Point(0, 20),
							    //anchor: new google.maps.Point(26.5, 43),
							    scale: 1
							},							
							details: {
							     serviceid: item.serviceid,
							     author: 'HPNeo'
							 }
						});
						/*
						map.addMarker({
							lat : item.lat,
							lng : item.long,
							title : item.client,
							infoWindow: {
								content: '<span style="color:#000">HTML Content!</span>'
							},
							click: function (e) {
								if (console.log) console.log(e);
								alert('You clicked in this marker');
							},
							icon: {
								size : new google.maps.Size(32, 32),
							    url : icon
							}
						})
						*/
						
					}
				}
				map.addMarkers(markers_data);
			
			}
		}
	});
	
	
}