function Dinte() {
}

var _dArr = [];

Dinte.prototype = {
		
	face: new Object(),	
	faceAll: true,	
	small: true,
	pos: 11,
	attr: null,		
	afectiune: null,	
	material: null,	
	fete: new Array(),	
	canale: null,	
	central: null,
	rad: null,
	cadran: null,
	nr: null,
	w: 60, //teeth width	
	Ra: null,	
	mypath: null,
	isFaceSelected: false,
	isToothSelected: false,
	
	init: function(config){	
		this.attr = {
			fill: "#f9e4ac",
			stroke: "#666",
			"stroke-width": 1,
			"stroke-linejoin": "round"			
		};
				
		for(var c in config){
			if(this[c]){
				this[c] = config[c];
			}
		}
	},
	
	prop: function (pos, proprietate) {
		this.pos = pos;
		this.central = tooth_prop(this.pos).central;
		this.rad = tooth_prop(this.pos).rad;
		this.cadran = tooth_prop(this.pos).cadran;
		this.nr = tooth_prop(this.pos).nr;	
		
		if (proprietate == "position") return this.pos;
		if (proprietate == "rad") return this.rad;
		if (proprietate == "cadran") return this.cadran;
		if (proprietate == "central") return this.central;
	},
	
	show: function (pos){
		this.pos = pos;
		//this.pos = this.indice;
		this.prop(this.pos);
		
		this.mypath = $("#" + pos);
		
		if (this.small){
			this.Ra = Ra1;// selectez randare pe oglinda
		}else{
			this.Ra = Ra2;// selectez randare pe select afectiuni
		}
		
		//_log(this.pos);
		
		if(this.faceAll){			
			var sdinte = this.pos;	
			this.sdinte = this.Ra.group();
			this.sdinte.node.id = pos;
			
			// adaug si un label cu nr. dinte
		    //this.label = this.Ra.text(35,0,this.pos).attr({"font-size": 12});			
		}
		
		this.showNoFace();
		
		if(this.faceAll){
			this.showWithFace();
		}
		
		// desenez dintii pentru oglinda
		if (this.small) {
			this.locate(this.pos);			
		}
		
		this.Ra.safari();		
		this.events(this.pos);	

	},
	
	
	showWithFace: function(){		
	//	fete centrali
		
		if (this.central) {
			this.face.MC = this.Ra.path("m103.25,34.637-13.594,31.844,13.594,31.844c4.665-3.6551,7.6875-9.3375,7.6875-15.75v-32.219c0-6.4107-3.0248-12.064-7.6875-15.719z").attr(this.attr); 
			this.face.DC = this.Ra.path("m34.428,34.606c-4.6712,3.6548-7.6562,9.3325-7.6562,15.75v32.219c0,6.4192,2.9828,12.127,7.6562,15.781l13.625-31.875-13.625-31.875z").attr(this.attr);
			this.face.LC = this.Ra.path("m46.748,30.329c-4.6625,0-8.9499,1.5947-12.344,4.25l13.625,31.969h41.656l13.625-31.969c-3.3938-2.6553-7.65-4.25-12.312-4.25h-44.25z").attr(this.attr); 
			this.face.VC = this.Ra.path("m47.966,66.523-13.562,31.75c3.3956,2.6605,7.6762,4.25,12.344,4.25h44.25c4.6675,0,8.917-1.5895,12.312-4.25l-13.531-31.75h-41.812z").attr(this.attr);
			this.sdinte.push(this.face.MC).push(this.face.DC).push(this.face.VC).push(this.face.LC);//.push(this.label1);
		} else {
	//	fete molari
			this.face.D = this.Ra.path("m32.197,36.854c-3.4327,3.5877-5.5625,8.4321-5.5625,13.812v32.25c0,5.387,2.1224,10.255,5.5625,13.844l18.562-15.219c-1.7469-1.7634-2.8125-4.2001-2.8125-6.875v-15.75c0-2.6749,1.0656-5.0804,2.8125-6.8438l-18.562-15.219z").attr(this.attr);
			this.face.L = this.Ra.path("m46.7,30.484c-5.7071,0-10.832,2.3782-14.469,6.1875l18.594,15.219c1.7889-1.8058,4.2918-2.9375,7.0625-2.9375h21.875c2.7707,0,5.2736,1.1317,7.0625,2.9375l18.594-15.219c-3.6372-3.8093-8.7617-6.1875-14.469-6.1875h-44.25z").attr(this.attr);
			this.face.M = this.Ra.path("m105.36,36.799-18.563,15.219c1.7469,1.7634,2.8125,4.1689,2.8125,6.8438v15.75c0,2.6749-1.0656,5.1116-2.8125,6.875l18.563,15.219c3.4401-3.5889,5.5625-8.4568,5.5625-13.844v-32.25c0-5.3804-2.1298-10.225-5.5625-13.812z").attr(this.attr);
			this.face.V = this.Ra.path("m50.652,81.551-18.562,15.219c3.6356,3.7928,8.7445,6.1562,14.437,6.1562h44.25c5.693,0,10.802-2.3634,14.438-6.1562l-18.568-15.223c-1.7889,1.8058-4.2918,2.9062-7.0625,2.9062h-21.875c-2.7707,0-5.2736-1.1005-7.0625-2.9062z").attr(this.attr);
			this.face.O = this.Ra.path("m57.839,49.111,22.076,0c5.5265,0,9.9756,4.3747,9.9756,9.8087v15.803c0,5.434-4.4491,9.8087-9.9756,9.8087h-22.076c-5.5265,0-9.9756-4.3747-9.9756-9.8087v-15.803c0-5.434,4.4491-9.8087,9.9756-9.8087z").attr(this.attr);
			this.sdinte.push(this.face.D).push(this.face.V).push(this.face.M).push(this.face.L).push(this.face.O);
		}		
	//	fete cervicale
		this.face.CD = this.Ra.path("m12.352,36.876v59.906h19.844c-0.88139-2.0617-2.9536-3.8319-3.6497-6.1589-2.1083-4.5993-1.4627-9.7041-1.569-14.601,0.01501-8.7979-0.03033-17.597,0.02324-26.394,0.20098-4.5882,2.0998-9.0565,5.1955-12.44-0.09952-0.69119-1.4493-0.13216-2.0596-0.3125h-17.784z").attr(this.attr);
		this.face.CV = this.Ra.path("m32.223,16.316,0,19.938,0.8125,0c3.5692-3.3364,8.3626-5.4062,13.656-5.4062h44.25c5.2902,0,10.057,2.0737,13.625,5.4062h0.78125v-19.938h-73.125z").attr(this.attr);	
		this.face.CL = this.Ra.path("m32.198,96.951,0,19.937,73.125,0,0-19.937-0.4375,0c-3.596,3.492-8.4742,5.6563-13.906,5.6563h-44.25c-5.4321,0-10.31-2.1642-13.906-5.6563h-0.625z").attr(this.attr);
		this.face.CM = this.Ra.path("m105.4,36.662,0,0.15625,0.0625-0.0625c3.4327,3.5877,5.5625,8.4321,5.5625,13.812v32.25c0,5.3391-2.0825,10.17-5.4688,13.75h19.688v-59.906h-19.844z").attr(this.attr);	
		//this.face.r = Ra.path("m40.411,116.99c0.95272,54.915,13.292,98.38,28.388,98.38s27.436-43.464,28.388-98.38h-56.776z").attr(this.attr);
		this.sdinte.push(this.face.CD).push(this.face.CV).push(this.face.CM).push(this.face.CL);
		//this.face.sel1.toFront();
		//this.face.sel.toFront();
	},
	
	showNoFace: function (){
		if (this.rad == "mono") {
			this.face.rO = this.Ra.path("m42.017,117.03c0.9005,56.023,12.563,100.36,26.832,100.36s25.932-44.341,26.832-100.36h-53.664z").attr(this.attr);
			this.sdinte.push(this.face.rO);
			this.mono=false;
		}else if (this.rad == "bi") {
			this.face.rD = this.Ra.path("m32.47,116.79c-5.986,19.338-7.1987,88.895,4.2141,100.48,10.815,5.679,10.874-59.184,31.238-71.766,0.27953-0.007,0.55767-0.004,0.81562,0v-28.711h-36.268z").attr(this.attr);
			this.face.rM = this.Ra.path("m105.15,116.79c5.986,19.338,7.1986,88.895-4.2141,100.48-10.815,5.679-10.874-59.184-31.238-71.766-0.27953-0.007-0.55767-0.004-0.81562,0v-28.711h36.268z").attr(this.attr);			
			this.sdinte.push(this.face.rD).push(this.face.rM);
		}else if (this.rad == "tri") {
			this.face.rO = this.Ra.path("m42.017,117.03c0.9005,56.023,12.563,100.36,26.832,100.36s25.932-44.341,26.832-100.36h-53.664z").attr(this.attr);
			this.face.rD = this.Ra.path("m32.47,116.79c-5.986,19.338-7.1987,88.895,4.2141,100.48,10.815,5.679,10.874-59.184,31.238-71.766,0.27953-0.007,0.55767-0.004,0.81562,0v-28.711h-36.268z").attr(this.attr);
			this.face.rM = this.Ra.path("m105.15,116.79c5.986,19.338,7.1986,88.895-4.2141,100.48-10.815,5.679-10.874-59.184-31.238-71.766-0.27953-0.007-0.55767-0.004-0.81562,0v-28.711h36.268z").attr(this.attr);
			this.sdinte.push(this.face.rO).push(this.face.rM).push(this.face.rD);
		}
		//coroana plina
		//this.face.cor = Ra.path("m101.56,5.7531c-14.234,0.19685-29.857,3.7167-37.344,6.3125-6.793,1.952-45.887-14.092-53.969,0.84375-11.019,20.364,0.54607,49.353,17.812,68.188h82.906c10.646-12.88,27.231-47.147,18.469-65.219-3.83-7.8913-15.32-10.3-27.87-10.126z").attr(this.attr);
		//this.face.sel1.toFront();
		//this.face.sel.toFront();	
	},
	
	events: function(pos){
		var current = null;
		var fetedinte = [];
		var R = this.R;
		var sel = this.sel
		var _self = this;

		if (_self.small == true) {
			_self.sel1.click(function() {
				//_log('click ' + _self.pos);
				if (_self.isToothSelected) {
					setToothFieldValue('del', _self.pos);
					_self.isToothSelected = false;					
					sel.attr({stroke: "#ffffff","stroke-width": 0.0005});										
				}
				else {
					//_log('sel ' + _self.pos);
					setToothFieldValue('add', _self.pos);
					_self.isToothSelected = true;					
					sel.attr({stroke: "#000000","stroke-width": 3});	
				}
				Ra1.safari();	
				$("#Dinte").val(getSelectedTooth());			
			});
			
			_self.sel1.mouseover(function() {
				//alert('ceva');
			});
		}
		
		else {		
			for (var fata in this.face) {
				(function (st, fata) {
					
					st[0].style.cursor = "pointer";
					//if (document.getElementById('show_tip').checked==true) {
						st[0].onmouseover = function (e) {

						};
					//};
						
					st[0].onclick = function () {
						current = fata;						
						//_log(pos);
						//_self.isFaceSelected = _self.isFaceSelected ? false : true;
						//selectie fata
						if (Raphael.getRGB(st.attr("fill")).hex=="#ff0000") {
							removeByElement(fetedinte,current);
							st.attr({fill: "#f9e4ac", stroke: "#666"});
						}else {
							var ceva = Raphael.getRGB(st.attr("fill")).hex;
							fetedinte.push(current);
							st.attr({fill: "#ff0000", stroke: "#ccc"});
						}
						$("#Fete").val(fetedinte);//.replace("r","");
						$("#Dinte").val(pos);
						Ra2.safari();						
					};
					
				})(this.face[fata], fata);
			}	
		}		
	},
	
	
	locate: function (pos) {
		//_log(this.pos);
		w = this.w; // latimea de randare a dintelui
	    var fact = w/120;  //113 e latime originala
	    xneg = 1;
	    yneg = 1;
	    h=160;		// distanta dintre maxilar si mandibular
	    
	    if (this.cadran == 1) {
	    	a = w *(8 - this.nr);
	    	xneg = 1;
	    	yneg = -1;
	    	b = fact*260; //220 inaltime originala	    	
	    }
	    
	    if (this.cadran == 2) {
	    	a = w *(8 + (this.nr*1));
	    	xneg = -1;
	    	yneg = -1;
	    	b = fact*260; //220 inaltime originala	
	    	a = a+w/4;
	    }
	    
	    if (this.cadran == 3) {
	    	//alert(this.cadran);
	    	a = w *(8 + (this.nr*1));
	    	xneg = -1;
	    	yneg = 1;
	    	b = h; //220 inaltime originala	
	    	a = a+w/4;
	    }
	    
	    if (this.cadran == 4) {
	    	//alert(this.cadran);
	    	a = w *(8 - this.nr);
	    	xneg = 1;
	    	yneg = 1;
	    	b = h; //220 inaltime originala	
	    }

	    this.myPath = $("#select" + pos);
	    this.myPath1 = $("#select1" + pos);
	    this.myPath.remove();
	    this.myPath1.remove();
	    	    
	    this.sel1 = this.Ra.rect(14, 10, 110, 270).attr({fill: "#fff", stroke: "#FFF", opacity: 0.05, stroke: "none"});
	    this.sel1.node.id = "select1" + this.pos;
		
		this.sel = this.Ra.rect(10, 10, 118, 270);
	    this.sel.node.id = "select" + this.pos;
	    
	    this.sel.attr({fill: "none", opacity: 1, stroke: "#FFF", "stroke-width": 1});
	    if (this.isToothSelected) {
	    	this.sel.attr({stroke: "#000000","stroke-width": 3});
	    }
		

		this.selectie = this.Ra.group();
		this.selectie.push(this.sel).push(this.sel1);
		//this.selectie = this.Ra.set();
		//this.selectie.push(this.sel).push(this.sel1);
	    
	    if (!this.label) {	    	
	    	
	    	//t.attr({x:bbox.x+(bbox.width/2), y:bbox.y+(bbox.height/2)});
		    //this.label = this.Ra.text(35,0,this.pos).attr({"font-size": 13});
	    	var font = this.Ra.getFont("Arial");
	        this.label = this.Ra.print(28, 0, this.pos, font, 13);	        
		    //bbox=this.label.getBBox();
		    this.label.translate(a, b+15);
	    	//this.label.transform('t'+a+','+b+'s1.5');
	    	//this.label.transform('t'+a+','+b);
			if (this.pos>20 && this.pos<40) {
				this.label.translate(-70,0);
			}
	    }
	    
	    
		this.label.toFront();
		//this.Ra.safari();
		this.sdinte.translate(a, b+15);
		this.sdinte.scale(xneg*fact,yneg*fact);
		this.selectie.translate(a, b+15);
		this.selectie.scale(xneg*fact,yneg*fact);
	},
	
	
	showAfectiune: function (fisaid, d, afectiune, material, fete, canale) {
		this.pos = d;
		this.afectiune = afectiune;
		this.material = material;
		this.Ra = Ra1;
		this.prop(this.pos);
		
		myPath1 = $("#select1" + this.pos);
		myPath = $("#select" + this.pos);
		
		if (fete) {this.fete = fete.split(',');}

		this.canale = canale;
		var firstid = fisaid + d;  //formarea id-ului este "numarfisa"+"dinte"+"fata"
		
		this.sdinte = this.Ra.group();
		this.sdinte.node.id = firstid;//d;

		for (var fata in this.fete) {
			fc = this.fete[fata];
			var pid = firstid + fc; //se adauga si "fata" la ID

			if (this.fete[fata] != "") {
				
				if (afectiune.match('carie') != null && afectiune != "carie recurenta necavitara" && afectiune != "carie recurenta cavitara"){ //sunt carii	
					var coord = this.Carie(fc);
					var y = null;
					if (coord != null){
						x = coord[0];
						y = coord[1];
					}
					this.pid = this.Ra.circle(x,y,8,8);
					if (afectiune == "carie cavitara") {this.pid.attr({fill: "#ff0000", "stroke":"none"});}
					if (afectiune == "carie necavitara") {this.pid.attr({fill: "#0000ff", "stroke":"none"});}
					if (afectiune == "carie op. evol.") {this.pid.attr({fill: "#aa4400", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				
				var radicular = false;
				var arr_af = ['obturatie fizionomica','obturatie nefizionomica','carie recurenta necavitara','carie recurenta cavitara'];
				var arr_fete = ['rD','rM','rO'];
				
				if ($.inArray(fc, arr_fete) > -1){
					//sunt obturatii pe radicular
					radicular = true;
					
					if ($.inArray(afectiune, arr_af) > -1){
						//doar pentru afectiunile selectate
						var coord = this.Carie(fc);
						var y = null;
						if (coord != null){
							x = coord[0];
							y = coord[1];
						}
						
						this.pid = this.Ra.rect(x-15,y-20,30,20);//.attr({fill: "#e6e6e6", stroke: "#000","stroke-width": 5});
						
						if (afectiune == "obturatie fizionomica") this.pid.attr({fill: "#e6e6e6", stroke: "#000","stroke-width": 5});
						if (afectiune == "obturatie nefizionomica")	this.pid.attr({fill: "#808080", stroke: "#000","stroke-width": 5});
						if (afectiune == "carie recurenta cavitara")this.pid.attr({fill: "#e6e6e6", stroke: "#ff0000","stroke-width": 5});
						if (afectiune == "carie recurenta necavitara")this.pid.attr({fill: "#e6e6e6", stroke: "#0000ff","stroke-width": 5});
	
						this.sdinte.push(this.pid);
					}
				}
				else {
					// sunt pe coroana
					if (afectiune == "obturatie fizionomica"){
						this.pid = this.face[fc].clone().attr({fill: "#e6e6e6", stroke: "#000","stroke-width": 5});
						this.sdinte.push(this.pid);
					}
					if (afectiune == "obturatie nefizionomica"){
						this.pid = this.face[fc].clone().attr({fill: "#808080", stroke: "#000","stroke-width": 5});
						this.sdinte.push(this.pid);
					}
					if (afectiune == "carie recurenta cavitara"){
						this.pid = this.face[fc].clone().attr({fill: "#e6e6e6", stroke: "#ff0000","stroke-width": 5});
						this.sdinte.push(this.pid);
					}
					if (afectiune == "carie recurenta necavitara"){
						this.pid = this.face[fc].clone().attr({fill: "#e6e6e6", stroke: "#0000ff","stroke-width": 5});
						this.sdinte.push(this.pid);
					}
				}
				
				if (afectiune == "pansament provizoriu"){
					if (this.central) {
						fc="LC";
					} else {
						fc="O";
					}
					this.pid = this.face[fc].clone().attr({fill: "#ff00ff", stroke: "#000","stroke-width": 5});
					this.sdinte.push(this.pid);
				}
				
				//radacini
				if (afectiune == "pulpita acuta") {
					if (fc=="D"){this.pid = this.Ra.rect(35,118,7,100).attr({fill: "#ff0000", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid = this.Ra.rect(65,118,7,100).attr({fill: "#ff0000", "stroke":"none"});}
					if (fc=="M"){this.pid = this.Ra.rect(95,118,7,100).attr({fill: "#ff0000", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "pulpita cronica inchisa") {
					if (fc=="M"){this.pid = this.Ra.path("m55.08,116.07,0,7,10.031,0,0,93,7,0,0-93,10,0,0-7-10,0-7,0-10.031,0z").translate(35,0).attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid = this.Ra.path("m55.08,116.07,0,7,10.031,0,0,93,7,0,0-93,10,0,0-7-10,0-7,0-10.031,0z").attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="D"){this.pid= this.Ra.path("m55.08,116.07,0,7,10.031,0,0,93,7,0,0-93,10,0,0-7-10,0-7,0-10.031,0z").translate(-35,0).attr({fill: "#aa4400", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "pulpita cronica deschisa polipoasa") {
					if (fc=="M"){this.pid= this.Ra.path("m68.511,116.03c-5.5228,0-10,4.4772-10,10,0,4.2926,2.7019,7.9258,6.5,9.3438v80.656h7v-80.656c3.79-1.4222,6.5-5.057,6.5-9.3438,0-5.5228-4.4772-10-10-10z").translate(35,0).attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid= this.Ra.path("m68.511,116.03c-5.5228,0-10,4.4772-10,10,0,4.2926,2.7019,7.9258,6.5,9.3438v80.656h7v-80.656c3.79-1.4222,6.5-5.057,6.5-9.3438,0-5.5228-4.4772-10-10-10z").attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="D"){this.pid= this.Ra.path("m68.511,116.03c-5.5228,0-10,4.4772-10,10,0,4.2926,2.7019,7.9258,6.5,9.3438v80.656h7v-80.656c3.79-1.4222,6.5-5.057,6.5-9.3438,0-5.5228-4.4772-10-10-10z").translate(-35,0).attr({fill: "#aa4400", "stroke":"none"});}
					this.pid.node.id=pid;
					this.sdinte.push(this.pid);
				}
				if (afectiune == "pulpita cronica deschisa ulceroasa") {
					if (fc=="M"){this.pid= this.Ra.path("m49.8,117.66,14.906,21.125-0.21875,0.3125,0.96875,0,0,76.625,7,0,0-76.625,1,0-0.21875-0.3125,14.906-21.125-8.5625,0-10.625,15.062-10.625-15.062-8.5312,0z").translate(35,0).attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid= this.Ra.path("m49.8,117.66,14.906,21.125-0.21875,0.3125,0.96875,0,0,76.625,7,0,0-76.625,1,0-0.21875-0.3125,14.906-21.125-8.5625,0-10.625,15.062-10.625-15.062-8.5312,0z").attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="D"){this.pid= this.Ra.path("m49.8,117.66,14.906,21.125-0.21875,0.3125,0.96875,0,0,76.625,7,0,0-76.625,1,0-0.21875-0.3125,14.906-21.125-8.5625,0-10.625,15.062-10.625-15.062-8.5312,0z").translate(-35,0).attr({fill: "#aa4400", "stroke":"none"});}
					this.pid.node.id=pid;
					this.sdinte.push(this.pid);
				}
				if (afectiune == "necroza") {
					if (fc=="D"){this.pid= this.Ra.rect(35,118,7,100).attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid= this.Ra.rect(65,118,7,100).attr({fill: "#aa4400", "stroke":"none"});}
					if (fc=="M"){this.pid= this.Ra.rect(95,118,7,100).attr({fill: "#aa4400", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "gangrena") {
					if (fc=="D"){this.pid= this.Ra.rect(35,118,7,100).attr({fill: "#000", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid= this.Ra.rect(65,118,7,100).attr({fill: "#000", "stroke":"none"});}
					if (fc=="M"){this.pid= this.Ra.rect(95,118,7,100).attr({fill: "#000", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "obturatie canal") {
					if (fc=="D"){this.pid= this.Ra.rect(35,118,7,100).attr({fill: "#ff00ff", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid= this.Ra.rect(65,118,7,100).attr({fill: "#ff00ff", "stroke":"none"});}
					if (fc=="M"){this.pid= this.Ra.rect(95,118,7,100).attr({fill: "#ff00ff", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "obturatie canal incompleta") {
					if (fc=="D"){this.pid= this.Ra.rect(35,118,7,50).attr({fill: "#ff00ff", "stroke":"none"});}
					if (fc=="O" || fc==""){this.pid= this.Ra.rect(65,118,7,50).attr({fill: "#ff00ff", "stroke":"none"});}
					if (fc=="M"){this.pid= this.Ra.rect(95,118,7,50).attr({fill: "#ff00ff", "stroke":"none"});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "parodontita apicala acuta") {
					if (fc=="D"){this.pid= this.Ra.circle(38,230,12,12).attr({fill: "#ff0000","stroke-width":0});}
					if (fc=="O" || fc==""){this.pid= this.Ra.circle(68,230,12,12).attr({fill: "#ff0000","stroke-width":0});}
					if (fc=="M"){this.pid= this.Ra.circle(100,230,12,12).attr({fill: "#ff0000","stroke-width":0});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "parodontita apicala cronica fibroasa") {
					if (fc=="D"){this.pid= this.Ra.circle(38,230,12,12).attr({fill: "#800080","stroke-width":0});}
					if (fc=="O" || fc==""){this.pid= this.Ra.circle(68,230,12,12).attr({fill: "#800080","stroke-width":0});}
					if (fc=="M"){this.pid= this.Ra.circle(100,230,12,12).attr({fill: "#800080","stroke-width":0});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "granulom") {
					if (fc=="D"){this.pid= this.Ra.circle(38,230,12,12).attr({fill: "#ff0000",stroke:"#000","stroke-width":5});}
					if (fc=="O" || fc==""){this.pid= this.Ra.circle(68,230,12,12).attr({fill: "#ff0000",stroke:"#000","stroke-width":5});}
					if (fc=="M"){this.pid= this.Ra.circle(100,230,12,12).attr({fill: "#ff0000",stroke:"#000","stroke-width":5});}
					this.sdinte.push(this.pid);
				}
				if (afectiune == "chist") {
					if (fc=="D"){this.pid= this.Ra.circle(38,230,12,12).attr({fill: "#fff",stroke:"#000","stroke-width":5});}
					if (fc=="O" || fc==""){this.pid= this.Ra.circle(68,230,12,12).attr({fill: "#fff",stroke:"#000","stroke-width":5});}
					if (fc=="M"){this.pid= this.Ra.circle(100,230,12,12).attr({fill: "#fff",stroke:"#000","stroke-width":5});}
					this.sdinte.push(this.pid);
				}
			}
		}// se termina afectiuni care contin fete
		
			if (afectiune == "fractura penetranta"){
				this.pid = this.Ra.path("M53.733,28.918,49.543,28.945,35.943,66.579,54.472,62.353,46.511,82.613,41.663,80.866,40.982,90.949,40.3,101.03,48.162,93.526,55.997,86.022,50.416,84.005,60.823,56.905,42.263,61.351z").attr({fill: "#ff0000", "stroke": "#ff0000", "stroke-width": 1});
				this.sdinte.push(this.pid);
			}
			if (afectiune == "fractura nepenetranta"){
				this.pid = this.Ra.path("M53.733,28.918,49.543,28.945,35.943,66.579,54.472,62.353,46.511,82.613,41.663,80.866,40.982,90.949,40.3,101.03,48.162,93.526,55.997,86.022,50.416,84.005,60.823,56.905,42.263,61.351z").attr({fill: "#00de00", "stroke":"#00de00", "stroke-width": 1});
				this.sdinte.push(this.pid);
			}
			if (afectiune == "fractura nepenetranta"){
				this.pid = this.Ra.path("M53.733,28.918,49.543,28.945,35.943,66.579,54.472,62.353,46.511,82.613,41.663,80.866,40.982,90.949,40.3,101.03,48.162,93.526,55.997,86.022,50.416,84.005,60.823,56.905,42.263,61.351z").attr({fill: "#00de00", "stroke":"#00de00", "stroke-width": 1});
				this.sdinte.push(this.pid);
			}
			if (afectiune == "dinte absent"){
				this.pid = this.Ra.rect(10, 12, 118, 230).attr({fill: "#FFF", "stroke": "none"});
				this.sdinte.push(this.pid);
			}
			if (afectiune == "rest radicular"){
				this.pid = this.Ra.rect(10, 12, 118, 108).attr({fill: "#FFF", "stroke": "none"});
				this.sdinte.push(this.pid);
			}
			if (afectiune == "preparat"){
				this.pid = this.Ra.set();				
				this.pid.push(this.Ra.rect(10, 12, 118, 100).attr({fill: "#FFF", "stroke": "none"}));
				this.pid.push(this.Ra.path("m47.188,39.219l-15.594,77.341h74.186l-14.968-77.341h-43.624z").attr({fill: "#f9e4ac","stroke-width": 1}));
				this.sdinte.push(this.pid);
			}			
			if (afectiune == "temporar"){
				this.pid = this.Ra.rect(10, -10, 118, 25).attr({fill: "#9595ff", "stroke": "none"});
				var txt = parseFloat(this.pos) + 40;
				//this.label.attr({text:txt});
				this.sdinte.push(this.pid);
			}
			
			/*
			 * Anomalii pozitie
			 * 
			 * */
			if (afectiune == "spatiu ingustat"){
				this.pid = this.Ra.set();
				this.pid.push(this.Ra.rect(10, 12, 118, 230).attr({fill: "#FFF", "stroke": "none"}));
				this.pid.push(this.Ra.path("m36.215,30.261c4.3391,8.1614,7.2067,13.971,8.5938,17.469,2.1696,5.3632,3.8533,10.983,5.0625,16.812,1.5293,7.1898,2.3124,14.412,2.3125,21.719-0.00009,18.693-5.3344,37.377-15.969,56.031h6.9062c5.2638-7.3063,9.7252-15.863,13.406-25.656,3.6812-9.7936,5.5312-19.913,5.5312-30.406,0-9.2494-1.3864-18.122-4.125-26.594-3.201-9.8324-8.126-19.62-14.812-29.375h-6.9062zm57.719,0c-6.6865,9.7548-11.611,19.543-14.812,29.375-2.7386,8.4722-4.125,17.344-4.125,26.594,0,10.493,1.8501,20.613,5.5312,30.406,3.6811,9.7936,8.1424,18.35,13.406,25.656h6.9062c-10.635-18.66-15.969-37.35-15.969-56.039,0.00009-7.3063,0.75197-14.529,2.2812-21.719,1.2092-5.8294,2.9242-11.449,5.0938-16.812,1.3871-3.4976,4.2547-9.3074,8.5937-17.469h-6.9062z").attr({fill: "#ff0000", "stroke": "none"}));
				this.sdinte.push(this.pid);
			}
			
			if (afectiune == "spatiu largit"){
				this.pid = this.Ra.set();
				this.pid.push(this.Ra.rect(10, 12, 118, 230).attr({fill: "#FFF", "stroke": "none"}));
				this.pid.push(this.Ra.path("m56.974,30.583c-27.135,31.382-27.131,79.271,0,112.06h6.875c-0.62956-1.1259-1.2529-2.2494-1.8438-3.375-18.317-34.893-18.009-69.729,1.8438-108.69h-6.875zm16.719,0c20.493,40.215,20.146,76.034,0,112.06h6.875c27.131-32.791,27.135-80.68,0-112.06h-6.875z").attr({fill: "#ff0000", "stroke": "none"}));
				this.sdinte.push(this.pid);
			}
			if (afectiune == "infrapozitie"){
				this.pid = this.Ra.path("M125.24,89.757c-31.801-27.027-80.19-26.858-113.23,0.386l0.02394,6.875c1.1355-0.63344,2.2686-1.2606,3.4039-1.8553,35.194-18.437,70.395-18.249,109.83,1.469l-0.0239-6.875z").attr({fill: "#ff0000", "stroke": "none"});
				this.sdinte.push(this.pid);
			}
			if (afectiune == "rotatie"){
				if (this.fete == "V,") {	this.pid = this.Ra.path("m69.75,249.94c-10.619,0-19.219,4.9449-19.219,11.062,0,3.9509,3.5987,7.4092,9,9.375v-3.8438c-3.2143-1.354-5.25-3.336-5.25-5.5312,0-4.0566,6.9177-7.3438,15.469-7.3438,8.551,0,15.5,3.2871,15.5,7.3438,0,1.7336-1.2828,3.3285-3.4062,4.5938l-1.25-3.25-5.6875,5.1875-5.7188,5.1875,7.5938-0.28125,7.5938-0.28125-1.2188-3.2188c3.599-2.03,5.844-4.84,5.844-7.95,0-6.12-8.631-11.06-19.25-11.06z").attr({fill: "#ff0000", "stroke": "none"});	}
				if (this.fete == "L,") {	this.pid = this.Ra.path("m69.781,249.94c10.619,0,19.219,4.94,19.219,11.06,0,3.9509-3.5987,7.4092-9,9.375v-3.8438c3.2143-1.354,5.25-3.336,5.25-5.5312,0-4.0566-6.9177-7.3438-15.469-7.3438-8.551,0-15.5,3.2871-15.5,7.3438,0,1.7336,1.2828,3.3285,3.4062,4.5938l1.25-3.25,5.6875,5.1875,5.7188,5.1875-7.593-0.29-7.594-0.28,1.219-3.22c-3.5992-2.0149-5.8438-4.8244-5.8438-7.9375,0-6.1176,8.6314-11.062,19.25-11.062z").attr({fill: "#ff0000", "stroke": "none"});	}
				this.sdinte.push(this.pid);
			}			
			if (afectiune == "versie"){
				if (this.fete == "D,") {	this.pid = this.Ra.path("m90.48,268.18,6.9835-2.628,7.0009-2.6429-1.9324-2.2272,0.76474-0.65315c4.2383-3.6199,10.559-3.1226,14.179,1.1158l4.9135,5.7529,2.972-2.5384-5.6261-6.5871c-4.6314-5.4226-12.735-6.0764-18.157-1.445l-1.6164,1.3805-2.1996-2.54-3.6409,6.5064-3.6409,6.5064z").attr({fill: "#ff0000", "stroke": "none"});	}
				if (this.fete == "M,") {	this.pid = this.Ra.path("m125.36,268.18-6.9835-2.628-7.0009-2.6429,1.9324-2.2272-0.76474-0.65315c-4.2383-3.6199-10.559-3.1226-14.179,1.1158l-4.9135,5.7529-2.972-2.5384,5.6261-6.5871c4.6314-5.4226,12.735-6.0764,18.157-1.445l1.6164,1.3805,2.1996-2.54,3.6409,6.5064,3.6409,6.5064z").attr({fill: "#ff0000", "stroke": "none"});	}
				if (this.fete == "L,") {	this.pid = this.Ra.path("m116.47,244.19-2.5371,7.017-2.5371,7.0399,2.9485-0.0229,0,1.0057c0,5.5738-4.4832,10.057-10.057,10.057h-7.5656v3.9085h8.6627c7.1312,0,12.891-5.7372,12.891-12.868v-2.1257l3.36-0.0229-2.5828-6.9942-2.5828-6.9942z").attr({fill: "#ff0000", "stroke": "none"});	}
				if (this.fete == "V,") {	this.pid = this.Ra.path("m116.47,273.2-2.5371-7.017-2.5371-7.0399,2.9485,0.0229,0-1.0057c0-5.5738-4.4832-10.057-10.057-10.057h-7.5656v-3.9085h8.6627c7.1312,0,12.891,5.7372,12.891,12.868v2.1257l3.36,0.0229-2.5828,6.9942-2.5828,6.9942z").attr({fill: "#ff0000", "stroke": "none"});	}
				this.sdinte.push(this.pid);
			}			
			if (afectiune == "translatie"){
				if (this.fete == "D,") {	this.pid = this.Ra.path("M29.781,256.88l-7.375,2.71-7.406,2.69,7.406,2.69,7.438,2.72v-2.69h17.562v-5.16h-17.594l-0.031-2.96z").attr({fill: "#ff0000", "stroke": "none"});	}
				if (this.fete == "M,") {	this.pid = this.Ra.path("m32.625,256.88,7.375,2.7188,7.4062,2.6875-7.4062,2.6875-7.4375,2.7188,0-2.6875-17.562,0,0-5.1562,17.594,0,0.03125-2.9688z").attr({fill: "#ff0000", "stroke": "none"});	}				
				this.sdinte.push(this.pid);
			}
			if (afectiune == "extruzie"){
				if (this.rad == "mono") {	this.pid = this.Ra.path("m41.8125,168 c 4.508957,35.12382 13.62852,59.37821 26.875,58.53125 C 82.444178,225.65167 91.311586,202.32599 95.65625,168").attr({fill: "#none", "stroke-width": 5, stroke: "#ff0000"});	}
				if (this.rad == "bi")   {	this.pid = this.Ra.path("m24.78125,168 c -0.30992,26.89737 2.664811,55.39497 11.28125,59.375 C 48.777358,229.96181 50.060974,190.87536 59.375,168 m 18.8125,0 c 9.479368,23.23084 9.946857,63.08931 23.875,59.09375 7.94132,-6.61031 10.76796,-33.58683 10.5,-59.09375").attr({fill: "#none", "stroke-width": 5, stroke: "#ff0000"});	}				
				if (this.rad == "tri")  {	this.pid = this.Ra.path("m24.905609,168.00695 c -0.241405,25.44273 2.519625,52.26602 10.5625,59.09375 6.202499,3.18949 10.151454,-4.60989 14.84375,-24.0625 5.255274,21.18619 12.968782,23.46875 18.40625,23.46875 4.403242,0 13.434464,-1.89267 18.6875,-23 4.673623,19.40146 8.280342,26.43224 14.468741,23.25 8.09502,-5.69346 10.84599,-32.89142 10.56251,-58.75").attr({fill: "#none", "stroke-width":5, stroke: "#ff0000"});	}
				this.sdinte.push(this.pid);
			}
			
			
			/*
			 * 
			 * PROTETICA
			 * 
			 * */
			if (afectiune == "fateta"){
				if (this.central){	
					this.pid = this.Ra.path("m32.098,116.68,0-19.938c15.769-30.436,0.2675-0.0833,15.812-30.281h41.656c15.502,29.95-0.06,0.004,15.656,30.281v19.938z").attr({matcolor:"ceramica"});
				}
				else {
					this.pid = this.Ra.path("m32.128,116.82c0.006-6.3654,0-15.078,0-20.344l18.594-15.219c1.7889,1.8058,4.2918,2.9375,7.0625,2.9375h21.875c2.7707,0,5.2736-1.1317,7.0625-2.9375,18.604,15.612-0.002-0.0035,18.531,15.625v19.938z").attr({matcolor:"ceramica"});
				}
				this.pid.node.id = pid;
				this.sdinte.push(this.pid);
			}
			
			if (afectiune == "coroana partiala"){
				this.pid = this.Ra.set();
				this.pid.push(this.Ra.path("m26.812,66.719,0,16.219c0,11.08,8.92,20,20,20h44.031c11.08,0,20-8.92,20-20v-16.219h-84.031zm-14.562,0,0,30.156c0,11.08,8.92,20,20,20h73.156c11.08,0,20-8.92,20-20v-30.156h-113.16z").attr({matcolor:material}));
				this.sdinte.push(this.pid);
			}
			
			if (afectiune == "coroana de invelis"){
				this.pid = this.Ra.set();
				//this.pid.node.id = pid;
				this.pid.push(this.Ra.path("m46.844,29.605,44.043,0c11.08,0,20,8.92,20,20v32.954c0,11.08-8.92,20-20,20h-44.043c-11.08,0-20-8.92-20-20v-32.954c0-11.08,8.92-20,20-20zm-14.543-13.933,73.13,0c11.08,0,20,8.92,20,20v60.821c0,11.08-8.92,20-20,20h-73.13c-11.08,0-20-8.92-20-20v-60.821c0-11.08,8.92-20,20-20z").attr({matcolor:material}));
				this.sdinte.push(this.pid);
			}
			
			// coroana mixta (semi + fizio)	, corp de punte (semi + fizio)		
			var cor = afectiune.split(' ');			
			//if (cor[0] + " " + cor[1] + " " + cor[2] == "coroana mixta semifizionomica") {
			if (cor[2] == "semifizionomica" || cor[3] == "semifizionomica") {
				this.pid = this.Ra.set();
				// este punte
				if (cor[0] == "corp") {this.pid.push(this.Ra.rect(7, 12, 123, 16).attr({matcolor:material}));}
				this.pid.push(this.Ra.path("m46.844,29.605,44.043,0c11.08,0,20,8.92,20,20v32.954c0,11.08-8.92,20-20,20h-44.043c-11.08,0-20-8.92-20-20v-32.954c0-11.08,8.92-20,20-20zm-14.543-13.933,73.13,0c11.08,0,20,8.92,20,20v60.821c0,11.08-8.92,20-20,20h-73.13c-11.08,0-20-8.92-20-20v-60.821c0-11.08,8.92-20,20-20z").attr({matcolor:cor[3]}));
				//schelet
				this.pid.push(this.Ra.path("m46.688,29.531c-11.08,0-20,8.92-20,20v3.1562h84.031v-3.1562c0-11.08-8.92-20-20-20h-44.031zm-14.563-13.938c-11.08,0-20,8.92-20,20v17.094h113.16v-17.094c0-11.08-8.92-20-20-20h-73.156z").attr({matcolor:material}));
				this.sdinte.push(this.pid);
			}
			//if (cor[0] + " " + cor[1] + " " + cor[2] == "coroana mixta fizionomica") {
			if (cor[2] == "fizionomica" || cor[3] == "fizionomica") {
				this.pid = this.Ra.set();
				// este punte
				if (cor[0] == "corp") {this.pid.push(this.Ra.rect(7, 12, 123, 16).attr({matcolor:material}));}
				this.pid.push(this.Ra.path("m46.844,29.605,44.043,0c11.08,0,20,8.92,20,20v32.954c0,11.08-8.92,20-20,20h-44.043c-11.08,0-20-8.92-20-20v-32.954c0-11.08,8.92-20,20-20zm-14.543-13.933,73.13,0c11.08,0,20,8.92,20,20v60.821c0,11.08-8.92,20-20,20h-73.13c-11.08,0-20-8.92-20-20v-60.821c0-11.08,8.92-20,20-20z").attr({matcolor:cor[3]}));
				//schelet				
				this.pid.push(this.Ra.path("M12.906,30.063c2.496-8.2,10.088-14.157,19.125-14.157h73.125c9.0372,0,16.661,5.956,19.156,14.156h-111.41z").attr({matcolor:material}));
				this.sdinte.push(this.pid);
			}
			
			if (cor[0] == "IOS"){
				if (this.rad == "mono") {
					this.pid = this.Ra.path("m46.969,29.875c-11.08,0-20,8.92-20,20v32.969c0,11.08,8.92,19.996,20,19.996h4.875c0.851,44.54,8.203,79.38,17.156,79.38s16.274-34.84,17.125-79.38h4.875c11.08,0,20-8.916,20-19.996v-32.969c0-11.08-8.92-20-20-20h-44.031z").attr({matcolor:cor[1]});
				} else {
					this.pid = this.Ra.path("m46.656,29.875c-11.08,0-20,8.92-20,20v32.969c0,9.952,7.193,18.146,16.688,19.716-4.252,16.77-12.565,67.54-4.844,76.6,7.488,4.54,15.587-44.74,29.688-54.82h0.437,0.125,0.406c14.101,10.08,22.668,59.8,30.156,55.25,7.718-9.06-1.01-60.25-5.281-77.03,9.479-1.57,16.689-9.772,16.689-19.716v-32.969c0-11.08-8.92-20-20.001-20h-44.063z").attr({matcolor:cor[1]});
				}								
				this.sdinte.push(this.pid);
			}
			
			if (cor[0] == "inlay"){
				//if (this.central) {
					this.pid = this.Ra.path("m105.24,36.727-18.469,15.125c-1.798-1.7368-4.2687-2.8125-7-2.8125h-22.062c-2.7953,0-5.3173,1.1281-7.125,2.9375l-18.531-15.188c-3.4327,3.5877-5.5625,8.4321-5.5625,13.812v32.25c0,5.387,2.1224,10.255,5.5625,13.844l18.5-15.188c1.8097,1.8264,4.346,2.9375,7.1562,2.9375h22.062c2.7789,0,5.2883-1.0843,7.0938-2.875l18.375,15.062c3.4401-3.5889,5.5625-8.4568,5.5625-13.844v-32.25c0-5.3804-2.1298-10.225-5.5625-13.812z").attr({matcolor:material});
				//} else {
					//this.pid = this.Ra.path("m46.656,29.875c-11.08,0-20,8.92-20,20v32.969c0,9.952,7.193,18.146,16.688,19.716-4.252,16.77-12.565,67.54-4.844,76.6,7.488,4.54,15.587-44.74,29.688-54.82h0.437,0.125,0.406c14.101,10.08,22.668,59.8,30.156,55.25,7.718-9.06-1.01-60.25-5.281-77.03,9.479-1.57,16.689-9.772,16.689-19.716v-32.969c0-11.08-8.92-20-20.001-20h-44.063z").attr({matcolor:material});
				//}								
				this.sdinte.push(this.pid);
			}
			
			if (afectiune == "sa"){
				this.pid = this.Ra.set();
				//this.pid.node.id = pid;
				this.pid.push(this.Ra.path("m46.844,29.605,44.043,0c11.08,0,20,8.92,20,20v32.954c0,11.08-8.92,20-20,20h-44.043c-11.08,0-20-8.92-20-20v-32.954c0-11.08,8.92-20,20-20zm-14.543-13.933,73.13,0c11.08,0,20,8.92,20,20v60.821c0,11.08-8.92,20-20,20h-73.13c-11.08,0-20-8.92-20-20v-60.821c0-11.08,8.92-20,20-20z").attr({matcolor:"acrilat"}));
				this.pid.push(this.Ra.rect(11, 117, 115, 130).attr({matcolor:"proteza"}));
				
				if (material == "metalo-acrilic")	{this.pid.push(this.Ra.rect(11, 125, 115, 30).attr({fill: "#666666", "stroke": "none"}));}
					
				this.sdinte.push(this.pid);				
			}
			
			if (afectiune == "conector"){
				this.pid = this.Ra.set();
								
				if (material == "acrilat" || material == "metalo-acrilic") {
					if (this.rad == "mono") {this.pid.push(this.Ra.path("M11.5,116.59v57.85h35.844c-3.047-16.2-4.968-35.94-5.313-57.41h53.657c-0.345,21.47-2.267,41.21-5.313,57.41h35.125v-57.85h-114z").attr({matcolor:"proteza"}));}
					else {this.pid.push(this.Ra.path("M11.5,116.91v57.84h16.688c-0.782-22.42,0.999-47.16,4.156-57.84h-20.844zm93.78,0c3.16,10.68,4.94,35.42,4.16,57.84h16.06v-57.84h-20.22z").attr({matcolor:"proteza"}));	}
				}
				
				if (material == "metalic" || material == "metalo-acrilic") {
					if (this.rad == "mono") {this.pid.push(this.Ra.path("M11.5,124.91v28.65h32.781c-0.998-8.97-1.713-18.58-2.062-28.65h-30.719zm83.969,0c-0.349,10.07-1.033,19.68-2.031,28.65h32.062v-28.65h-30.031z").attr({fill: "#666666", "stroke": "none"}));	}	
					else {this.pid.push(this.Ra.path("M11.5,124.91v28.65h16.688c0.164-5.05,0.436-10,0.812-14.56,0.388-4.71,0.885-9.04,1.469-12.81,0.079-0.52,0.198-0.79,0.281-1.28h-19.25zm95.38,0c0.08,0.49,0.2,0.76,0.28,1.28,0.58,3.77,1.08,8.1,1.46,12.81,0.38,4.56,0.65,9.51,0.82,14.56h16.06v-28.65h-18.62z").attr({fill: "#666666", "stroke": "none"}));		}
				}
					
				this.sdinte.push(this.pid);				
			}
			
			if (afectiune == "implant"){				
				this.pid = this.Ra.set();
				//this.pid.node.id = pid;
				//this.pid.push(this.Ra.rect(10, 14, 118, 230).attr({fill: "#fff", "stroke": "none"}));
				this.pid.push(this.Ra.path("m58.069,179.21,21.476,0,0,20.704-21.476,0zm-3.0114-20.704,27.499,0,0,20.704-27.499,0zm-3.7025-20.834,34.904,0,0,20.704-34.904,0zm-4.1078-20.834,43.119,0,0,20.704-43.119,0z").attr({fill: "#cccccc","stroke-width": 1}));
				this.sdinte.push(this.pid);
			}
				
		//this.sdinte.push(this.sdinte);
		//final de afisare, le duc pe toate pe pozitiile lor
		this.locate(this.pos);

	},
	
	
	
	Carie: function(fete) {
		
		if (fete=="V") {
			if (this.central) {return [68,85];}
			else {return [68,95];}
		}
		if (fete=="L") {					
			if (this.central) {return [68,48];}
			else {return [68,39];}
		}
		if (fete=="M") {return [100,67];}
		if (fete=="D") {return [36,67];}
		if (fete=="CD") {return [20,67];}
		if (fete=="CM") {return [118,67];}
		if (fete=="CV") {return [68,109];}
		if (fete=="CL") {return [68,24];}
		
		if (fete=="DC") {return [38,67];}
		if (fete=="MC") {return [100,67];}
		if (fete=="VC") {return [68,85];}
		if (fete=="LC") {return [68,48];}
		
		if (fete=="O") {return [68,67];}	
		
		if (fete=="rM") {return [95,140];}//88
		if (fete=="rD") {return [43,140];}//50
		if (fete=="rO") {return [68,140];}
	},
	
	
	delImg: function(pos, fisaid) {
		  myPath = $("#" + fisaid + '' + pos);
		  myPath.remove(); 		
	},
	
	cleanSelect: function(pos) {
		  myPath1 = $("#select1" + pos);
		  //myPath1.attr({stroke: "#ffffff","stroke-width": 0.0005});
		  myPath = $("#select" + pos);

		  //myPath.attr({stroke: "#FFFFFF","stroke-width": 0});
		  myPath.attr({stroke: "#ffffff","stroke-width": 0.0005});
		  myPath.css("stroke-width","0.0005");
		  Ra1.safari();
		  $("#Dinte").val('');
	},


};


function removeByElement(arrayName,arrayElement){
	for(var i=0; i<arrayName.length;i++ ){	
		if(arrayName[i]==arrayElement)
			arrayName.splice(i,1);					
	}				
}


function replace(arrayName,replaceTo, replaceWith)
{
  for(var i=0; i<arrayName.length;i++ )
  {  
    if(arrayName[i]==replaceTo)
      arrayName.splice(i,1,replaceWith);          
  }        
}

function setToothFieldValue(op, pos) {
	var fieldVal = $('#Dinte').val();
	var multi = $('#multiselect').is(':checked');
	showHistory(pos);
	if (op == 'add') {
		//adaug
		if (multi == false){
			cleanSelectedTooth();			
			//$('#Dinte').val(pos);
			
		}
		else {
			//$('#Dinte').val(fieldVal + pos + ',');
		}
	}
	else {
		// sterg
		if (multi == false){
			//$('#Dinte').val('');
		}
		else {
			//$('#Dinte').val(fieldVal.replace(pos + ',',''));
		}		
	}
	//$('#Dinte').val(getSelectedTooth());
}

function getIndexByTooth(tooth) {
	var _sel = 0;
	for (var x=0; x<_dArr.length; x++) {
		var crt = _dArr[x];
		if(crt.pos == tooth){
			_sel = x;	
		}
	}
	return _sel;
}

function getSelectedTooth(){
	var _sel = [];
	for (var x=0; x<_dArr.length; x++) {
		var crt = _dArr[x];
		//_log(crt['pos']);
		if(crt.isToothSelected){
			_sel.push(crt.pos);	
		}
	}
	$('#sel').val(_sel);
	return _sel;
}

function cleanSelectedTooth(tooth){
	//_log('action');
	if (tooth !== undefined) {
		var crt = _dArr[getIndexByTooth(tooth)];
		crt.isToothSelected = false;
		crt.sel.attr({stroke: "#ffffff","stroke-width": 0.0005});
	}
	else {
		for (var x=0; x<_dArr.length; x++) {
			var crt = _dArr[x];
			if(crt.isToothSelected){
				crt.isToothSelected = false;
				crt.sel.attr({stroke: "#ffffff","stroke-width": 0.0005});
			}
		}
	}		
	$('#Dinte').val('');
}

