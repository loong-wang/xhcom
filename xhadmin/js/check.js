$.fn.check = function(mode){
   //var mode = mode || 'on'; //default
    return this.each(function(){
        switch(mode){
            case 'on':
                this.checked = true;
                break;
            case 'off':
                this.checked = false;
                break;
            case 'toggle':
              this.checked = !this.checked;
                break;
				//default :
				//mode = 'on';
        }
    });
};

$(document).ready(function(){
	$("#type").change(function(){
		var type = $("#type").val();
		if(type =='text') {
			$("#formatselect").css('display','');
			$(".trOptions").css('display','none');
			$(".default").css('display','');
		} else if (type == 'select') {
			$("#formatselect").css('display','none');
			$(".trOptions").css('display','');
			$(".default").css('display','none');
		} else if (type == 'textarea') {
			$("#formatselect").css('display','');
			$(".trOptions").css('display','none');
			$(".default").cols;
		} else if (type == 'radio') {
			$("#formatselect").css('display','none');
			$(".trOptions").css('display','');
			$(".default").css('display','none');
		} else if (type == 'checkbox') {
			$("#formatselect").css('display','none');
			$(".trOptions").css('display','');
			$(".default").css('display','none');
		} else if (type == 'password') {
			$("#formatselect").css('display','');
			$(".trOptions").css('display','none');
			$(".default").css('display','');
		} else if (type == 'file') {
			$("#formatselect").css('display','none');
			$(".default").css('display','none');
		} else {
			$("#formatselect").css('display','none');
			$(".trOptions").css('display','none');
		}
	});
});

function showjs(fid) {
			if($("#jshtml_" + fid).css('display') == 'none') {
				$("#jshtml_" + fid).css("display","");
				$("#jshtml_" + fid).css("color","red");
			} else {
				$("#jshtml_" + fid).css("display","none");
			}
}
$(function(){
$("#checkall1").click(function(){
$("input[@name='del[]']").check('on');
})
$("#checktog1").click(function(){
$("input[@name='del[]']").check('toggle')
})
});

function changeform(action,fid,lang) {
	$(document).ready(function(){
		$("#wait").html("正在执行操作...");
		$.ajax({
			url:"admin.php",
				type: "post",
				datatype : "html",
				data : "action=" + action + "&fid=" + fid + "&lang=" + lang,
				success : function(msg) {
				$("#" + action + "_" + fid).html(msg);
				$("#wait").html("");
			}
		});
	});
}