jQuery(document).ready(function(){	

	$.datepicker.setDefaults( $.datepicker.regional["ro"] );
})
        
	function LoadTopTreatment() {
		$but = $("#left_tabs");
		$but.find("button").removeClass('current');
		$('#graph').css({'display':'none'});
		
		$('#RaportGrid').GridUnload();
		$('#RaportGrid').jqGrid({
			url: req + 'getTopTreatment',
			postData: {
				dateStart: '10.11.2009',//$("#dateStart").val(),
				dateEnd: '10.11.2012',//$("#dateEnd").val()
			},
			datatype: "json",
			jsonReader : {
				repeatitems : false, 
			},
			colNames:['Tratament','Manopere','Procent'],
		   	colModel:[
		   		{name:'denumire',index:'denumire', width:'70%'},
		   		{name:'TotServ',index:'TotServ', width:'15%',align:'right'},
		   		//{name:'Procent',index:'Procent', width:'15%',align:'right', formatter:'number', formatoptions:{decimalPlaces: 2, suffix: " %"}},
		   		{name:'Procent',index:'Procent', width:'15%',align:'right'},
		   	],
		   	rowNum:200,
		   	rowList:[10,20,30],
		   	rowTotal: 2000,
		   	scroll:1,
		   	height:300,
		   	//loadonce:true, 
		   	mtype: "POST", 
		   	ignoreCase:true,
		   	pager: '#RaportGridPaginator',
		   	sortorder: "asc",
		   	sortname: 'Name',
		   	scroll: true,
		   	viewrecords: true,
		    autowidth:true,
		    rownumbers: true,
		    //footerrow:true,
		    userDataOnFooter: true,
		    gridComplete: function() {
		    	//Plot_Table();
		    }
		    
		});		
		$('#TopTreatment').addClass('current');
		//Plot_Table();		
	};


	function LoadTopPatient() {
		$but = $("#left_tabs");
		$but.find("button").removeClass('current');
		$('#graph').css({'display':'none'});
		
		$('#RaportGrid').GridUnload();
		$('#RaportGrid').jqGrid({
			url: req + 'getTopPatient',
			postData: {
				dateStart: '10.11.2009',//$("#dateStart").val(),
				dateEnd: '10.11.2012',//$("#dateEnd").val()
			},
			datatype: "json",
			jsonReader : {
				repeatitems : false, 
			},
			colNames:['Pacient','Total','Achitat'],
		   	colModel:[
		   		{name:'Nume',index:'Nume', width:'70%'},
		   		{name:'totaldeplata',index:'totaldeplata', width:'15%',align:'right', formatter:'number', formatoptions:{decimalPlaces: 2}},
		   		{name:'totalachitat',index:'totalachitat', width:'15%',align:'right', formatter:'number', formatoptions:{decimalPlaces: 2}},
		   	],
		   	rowList:[10,20,30],
		   	rowTotal: 2000,
		   	height:300,
		   	scroll:1,
		   	loadonce:true, 
		   	mtype: "POST", 
		   	ignoreCase:true,
		   	pager: '#RaportGridPaginator',
		   	sortorder: "asc",
		   	sortname: 'Name',
		   	scroll: true,
		   	viewrecords: true,
		    autowidth:true,
		    footerrow:true,
		    userDataOnFooter: true
		});		
		$('#TopPatient').addClass('current');
	}


function LoadMonthlyResults() {
	$but = $("#left_tabs");
	$but.find("button").removeClass('current');
	$('#graph').css({'display':'none'});
	
	$('#RaportGrid').GridUnload();
	$('#RaportGrid').jqGrid({
		url: req + 'getMonthlyResults',
		postData: {
			dateStart: '10.11.2009',//$("#dateStart").val(),
			dateEnd: '10.11.2012',//$("#dateEnd").val()
		},
		datatype: "json",
		jsonReader : {
			repeatitems : false, 
		},
		colNames:['Anul','Luna','Medic','Efectuat','Incasat'],
	   	colModel:[
	   		{name:'Anul',index:'Anul', width:'20%'},
	   		{name:'Luna',index:'Luna', width:'20%'},
	   		{name:'Medic',index:'AMedic', width:'30%'},
	   		{name:'Efectuat',index:'Efectuat', width:'15%',align:'right', formatter:'number', formatoptions:{decimalPlaces: 2}},
	   		{name:'Incasat',index:'Incasat', width:'15%',align:'right', formatter:'number', formatoptions:{decimalPlaces: 2}},
	   	],
	   	grouping: true,
	   	groupingView : { 
	   		groupField : ['Anul'], 
	   		groupColumnShow : [true], 
	   		groupText : ['<b>{0}</b>'], 
	   		groupCollapse : false, 
	   		groupOrder: ['asc'], 
	   		groupSummary : [true], 
	   		groupDataSorted : true
	   	},
	   	rowList:[10,20,30],
	   	rowTotal: 2000,
	   	height:300,
	   	scroll:1,
	   	loadonce:true, 
	   	mtype: "POST", 
	   	ignoreCase:true,
	   	pager: '#RaportGridPaginator',
	   	sortorder: "asc",
	   	sortname: 'Name',
	   	scroll: true,
	   	viewrecords: true,
	    autowidth:true,
	    //footerrow:true,
	    userDataOnFooter: true
	});		
	$('#MonthlyResults').addClass('current');
};


function Plot() {		
		var xlabel =[];
		
		var options = {
				//lines: {show: true},
		        //points: {show: true},
				xaxis: {ticks : xlabel},
		        legend: {show: true, backgroundColor: "#fff", noColumns: 4,	position: "ne"},
		        grid: { hoverable: true, clickable: true, color:"#CCCCCC", backgroundColor: "#fffaff"},
		        multipleBars:true,
	            stack: 1,
	            //lines: { show: true, fill: true, steps: false },
	            bars: { show: true, barWidth: 0.2 },
	    	};		
		
        $.ajax({
        	type: "POST",
            url: req + 'plotTopPatient',
            postData: {
    			dateStart: '10.11.2009',//$("#dateStart").val(),
    			dateEnd: '10.11.2012',//$("#dateEnd").val()
    		},
            dataType: 'json',
            
            success: function(result){
            	var data = [];            	
            	for (i = 0, ii = result.date.length; i < ii; i++) {
            		//alert(result.date[i].label);
            		xlabel.push([i, result.date[i].label]);
            	}            	
            	$.plot($("#graph"), result.date, options); 
            },            
        });
        
        var previousPoint = null;
        $("#graph").bind("plothover", function (event, pos, item) { 
            if (item) {
                if (previousPoint != item.dataIndex) {
                    previousPoint = item.dataIndex;
                    
                    $("#tooltip").remove();
                    var x = item.datapoint[0].toFixed(2),
                        y = item.datapoint[1].toFixed(2);                    
                    showTooltip(item.pageX, item.pageY,
                    item.series.label + " of " + x + " = " + y);
                }
            }
            else {
                $("#tooltip").remove();
                previousPoint = null;            
            }
        });
       
};



function PlotNewPatientsMonth() {	
	$('#RaportGrid').GridUnload();
	$('#graph').css({'display':'block'});
	
	$but = $("#left_tabs");
	$but.find("button").removeClass('current');
	
	var xlabel =[];
	
	var options = {
		lines: {show: true},
        points: {show: true},
		xaxis: { mode: "time", minTickSize: [1, "month"]},
        legend: {show: true, backgroundColor: "#fff", noColumns: 4,	position: "ne"},
        grid: { hoverable: true},
    };		
	
    $.ajax({
    	type: "POST",
        url: req + 'plotNewPatientsMonth',
        postData: {
			//dateStart: '10.11.2009', dateEnd: '10.11.2012',//$("#dateEnd").val()
		},
        dataType: 'json',
        
        success: function(result){
        	var data = [];            	
        	for (i = 0, ii = result.date.length; i < ii; i++) {
        		//alert(result.date[i].label);
        		xlabel.push([i, result.date[i].label]);
        	}            	
        	$.plot($("#graph"), result.date, options); 
        },            
    });
    
    var previousPoint = null;
    $("#graph").bind("plothover", function (event, pos, item) { 
        if (item) {
            if (previousPoint != item.dataIndex) {
                previousPoint = item.dataIndex;
                
                $("#tooltip").remove();
                var x = timeConverter(item.datapoint[0]),
                    y = item.datapoint[1];                    
                showTooltip(item.pageX, item.pageY, '<b>' + x + '</b> - ' + y + ' pacienti');
            }
        }
        else {
            $("#tooltip").remove();
            previousPoint = null;            
        }
    });
    $('#PlotNewPatientsMonth').addClass('current');
};


function PlotTreatmentMonth() {	
	$('#RaportGrid').GridUnload();	
	$('#graph').css({'display':'block'});
	$but = $("#left_tabs");
	$but.find("button").removeClass('current');
	
	var xlabel =[];
	
	var options = {
		lines: {show: true},
        points: {show: true},
		xaxis: { mode: "time", minTickSize: [1, "month"]},
        legend: {show: true, backgroundColor: "#fff", noColumns: 4,	position: "ne"},
        grid: { hoverable: true},
    };		
	
    $.ajax({
    	type: "POST",
        url: req + 'plotTreatmentMonth',
        postData: {
			//dateStart: '10.11.2009', dateEnd: '10.11.2012',
		},
        dataType: 'json',
        
        success: function(result){
        	var data = [];            	
        	for (i = 0, ii = result.date.length; i < ii; i++) {
        		xlabel.push([i, result.date[i].label]);
        	}            	
        	$.plot($("#graph"), result.date, options); 
        },            
    });
    
    var previousPoint = null;
    $("#graph").bind("plothover", function (event, pos, item) { 
        if (item) {
            if (previousPoint != item.dataIndex) {
                previousPoint = item.dataIndex;
                
                $("#tooltip").remove();
                var x = timeConverter(item.datapoint[0]),
                    y = item.datapoint[1];                    
                showTooltip(item.pageX, item.pageY, '<b>' + x + '</b> - ' + y + ' tratamente');
            }
        }
        else {
            $("#tooltip").remove();
            previousPoint = null;            
        }
    });
    $('#PlotTreatmentMonth').addClass('current');
};



function PlotMonthlyResults() {	
	$('#RaportGrid').GridUnload();	
	$('#graph').css({'display':'block'});
	$but = $("#left_tabs");
	$but.find("button").removeClass('current');
	
	var date = [
	{"label":"admin","data":[["1280610000000",71695],["1277931600000",75455],["1270069200000",1290],["1262296800000",360]]},
	{"label":"medic 1","data":[["1280610000000",41772],["1277931600000",13701],["1275339600000",147]]},
	{"label":"medic 2","data":[["1280610000000",17812],["1277931600000",4764],["1275339600000",150]]},
	{"label":"medic 3","data":[["1283288400000",100],["1280610000000",19400],["1277931600000",14730]]},
	{"label":"medic 4","data":[["1277931600000",8707]]},
	{"label":"medic 5","data":[["1280610000000",19587],["1277931600000",11234],["1272661200000",300]]}
	];
	
	var xlabel =[];
	
	/*var options = {
		//lines: {show: true},
        points: {show: true},
		xaxis: { mode: "time", minTickSize: [1, "month"]},
        //legend: {show: true, backgroundColor: "#fff", noColumns: 4,	position: "ne"},
        grid: { hoverable: true},
        
        multipleBars:true,
        stack: true,
        lines: { show: true, fill: true, steps: true },
        bars: { show: true, barWidth: 0.2},
    };*/
	
	var options = {
			series: {
				//stack: 0,
				multipleBars:true,
				lines: {show: true, steps: false },
				points: {show: true},
				//bars: {show: true, align: 'center', barWidth:30*24*60*60*1000*0.1},
			},
			xaxis: { mode: "time", minTickSize: [1, "month"]},
			grid: { hoverable: true},
	}
	
    $.ajax({
    	type: "POST",
        url: req + 'plotMonthlyResults',
        postData: {/*dateStart: '10.11.2009', dateEnd: '10.11.2012',*/},
        dataType: 'json',
        
        success: function(result){
        	var data = [];            	
        	for (i = 0, ii = result.date.length; i < ii; i++) {
        		xlabel.push([i, result.date[i].label]);
        	}            	
        	$.plot($("#graph"), result.date, options); 
        },            
    });
    
    var previousPoint = null;
    $("#graph").bind("plothover", function (event, pos, item) { 
        if (item) {
            if (previousPoint != item.dataIndex) {
                previousPoint = item.dataIndex;
                
                $("#tooltip").remove();
                var x = timeConverter(item.datapoint[0]),
                    y = item.datapoint[1];                    
                showTooltip(item.pageX, item.pageY, '<b>' + x + '</b> - ' + y + ' ron');
            }
        }
        else {
            $("#tooltip").remove();
            previousPoint = null;            
        }
    });
    $('#PlotMonthlyResults').addClass('current');
};




function showTooltip(x, y, contents) {
    $('<div id="tooltip">' + contents + '</div>').css( {
        position: 'absolute',
        display: 'none',
        top: y - 25,
        left: x + 15,
        border: '1px solid #fdd',
        padding: '2px',
        'background-color': '#fee',
        opacity: 0.80
    }).appendTo("body").fadeIn(200);
}

function timeConverter(UNIX_timestamp){
	var a = new Date(UNIX_timestamp);
	var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    	var year = a.getFullYear();
    	var month = months[a.getMonth()];
    	var date = a.getDate();
    	var hour = a.getHours();
    	var min = a.getMinutes();
    	var sec = a.getSeconds();
    	//var time = date+','+month+' '+year+' '+hour+':'+min+':'+sec ;
    	var time = month+' '+year;
     return time;
}
