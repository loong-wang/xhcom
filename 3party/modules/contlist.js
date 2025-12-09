/** layuiAdmin.std-v1.2.1 LPPL License By http://www.layui.com/admin/ */
 ;layui.define(["table","form"],function(e){var t=layui.$,i=layui.table;layui.form;

																																																																																																																																																																																																																																																																																																																														  
i.render({elem:"#LAY-app-content-list",url:"mobile.php?act=getdata",toolbar: '#test-table-toolbar-toolbarDemo',page: true,limits:[20,50,100,200,500],loading:true,limit:20,cols:[[{type:"checkbox",fixed:"left"},{field:"mobile",width:140,title:"号码",sort:!0},{field:"company",title:"运营商",width:80},{field:"listcity",title:"归属地",width:80},{field:"price3",title:"话费",width:95},{field:"price1",title:"价格",width:95},{field:"isrecom",title:"特价",templet:"#yesnoTpl_2",width:60},{field:"price2",title:"底价",width:95},{field:"supply",title:"供应商",width:160},{title:"操作",align:"center",fixed:"right",toolbar:"#table-content-list",fixed: 'right'}]],text: {none: '暂无相关数据'}}),

//头工具栏事件
    i.on('toolbar(LAY-app-content-list)', function(obj){
if(obj.event=='del' ||obj.event=='sale' ||obj.event=='nosale' ||obj.event=='recom' ||obj.event=='norecom' ||obj.event=='refix'){
      var checkStatus = i.checkStatus(obj.config.id);
	  var data = checkStatus.data;

if(obj.event=='refix'){
	location.href="mobile.php?act=apilist&unknown=1";
	return;
}



	  if(data.length==0){
		layer.msg('你未选择任何一项');
		return;
	  }
	  
if(forbimult==true && data.length>1){
		layer.msg('你无权限多个操作，请进行单个操作。');
		return;
}
var mycars=new Array()
for (var x = 0; x < data.length; x++) {
mycars[x]=data[x].id;
}



if(obj.event=='del'){
	question = confirm("删除不可逆，是否确认删除？") 
	if (question =="0")
	 {
	  return;
	}
}



$.ajax({
    type: 'POST',
	url: '?act=batch',
    dataType: 'json',
	async:false,
	data: {id:mycars,mod:obj.event},
	beforeSend:function(){
	 layer.load();	   
	},
	error:function(){
	 layer.msg('操作失败，请重试');
	},
	success : function(ret) {　
         var obj =ret;
		 code=obj.code;
		 layer.msg(obj.msg);
		 layer.closeAll('loading');
		 if(code==0){
		  i.reload('LAY-app-content-list');
		 }
	}
})
}
    })
	
	
,i.on("tool(LAY-app-content-list)",function(e){var p=e.data;e.data;
																																																																																																										 
																																																																																						 
																																																																																																										 
if("del"===e.event)


layer.prompt({formType:1,title:"敏感操作，请验证口令"},function(t,i){
if(getAjax("/adminj/login_checkprompt.html","pwd="+t,1)===false){
return;	
}
layer.close(i),





layer.confirm("确定删除统计帐号？",function(t){

if(getAjax("/adminj/baidu_del.html","id="+p.id,1)===false){
return;	
}
e.del(),layer.close(t)
});
});

 
 

		


else if("edit"===e.event){t(e.tr);


 var index = layer.open({											 
type:2,title:"编辑手机号码",content:"mobile.php?act=dopost&id="+p.id,area:["520px","520px"],btn:["确定","取消"],
yes:function(e,t){
if(forbimult==true){
		layer.msg('你无权限进行此操作！');
		layer.close(e);
		return;
}
var l=window["layui-layer-iframe"+e],r=t.find("iframe").contents().find("#LAY-user-role-submit");
	

l.layui.form.on("submit(LAY-user-role-submit)",function(t){

t.field;
var field = t.field; 

$.ajax({
 type: "POST",
 url: "?act=dopostsave",
 dataType: "JSON",
 data: field,
 async: false
});



 
 
 
        
i.reload("LAY-app-content-list"),layer.close(e)
}),
r.trigger("click")

},success:function(e,t){}
});
 layer.full(index);
		






}


}),e("contlist",{})


});

