function checkinput(val,fid,ikey) {
	$(document).ready(function(){
		var thisurl = $("#siteurl").val();
		$.ajax({
			url:thisurl + "/formsbindex.php",
				type: "post",
				datatype : "html",
				data : "action=checkinput&val=" + val + "&fid=" + fid + "&ikey=" + ikey,
				success : function(msg) {
				$("#s_" + ikey).html(msg);
			}

		});
	});
}

function checkcode(val) {
	$(document).ready(function(){
		var thisurl = $("#siteurl").val();
		$.ajax({
			url:thisurl + "/formsbindex.php",
				type: "post",
				datatype : "html",
				data : "action=checkcode&seccode=" + val,
				success : function(msg) {
				$("#seccode").html(msg);
			}

		});
	});
}
