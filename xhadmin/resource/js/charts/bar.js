$(function () {
	var data = new Array ();
    var ds = new Array();
	
data.push ([[1,55]]);
data.push ([[2,35]]);
data.push ([[3,25]]);
data.push ([[4,25]]);
data.push ([[5,25]]);
data.push ([[6,25]]);
data.push ([[7,25]]);
data.push ([[8,25]]);
data.push ([[9,25]]);
data.push ([[11,25]]);
data.push ([[11,25]]);
data.push ([[12,25]]);
data.push ([[13,25]]);
data.push ([[14,25]]);

 
    for (var i=0, j=data.length; i<j; i++) {
    	
	     ds.push({
	        data:data[i],
	        grid:{
            hoverable:true
        },
	        bars: {
	            show: true, 
	            barWidth: 1, 
	            order: 1,
	            lineWidth: 0.5, 
				fillColor: { colors: [ { opacity: 0.65 }, { opacity: 1 } ] }
	        }
	    });
	}
$.plot($("#bar-chart"), ds, {
    	colors: ["#F90", "#3C4049", "#666", "#BBB"]
                

    });
                

    
});