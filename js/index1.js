<!-- 获取屏幕宽度 -->
<script>

window.onscroll = window.onresize = function(){
var oDiv = document.getElementById("proClass1");
var scrollTop = document.documentElement.scrollTop;//滚动条的垂直位置
var w= document.documentElement.clientWidth || document.body.clientWidth; //获取屏幕宽度
// console.log(scrollTop);
console.log(w);

if(scrollTop>= 280)
{
  oDiv.style.position = 'fixed';
  oDiv.style.top ='40px';
  oDiv.style.width = '100%';  
  oDiv.style.backgroundColor = '#ffffff';
  oDiv.style.zIndex = '99999';
	$('#proClassTabList0  #navs-header').on('click','.li1',function(){
			$('body').css({'top':'0'});
	})
}
else
{
  oDiv.style.position = '';
  oDiv.style.top ='';
  oDiv.style.width = '';  
  oDiv.style.backgroundColor = '';
  oDiv.style.zIndex = '';
}

if(w >= 768 && scrollTop>= 280)
{
  oDiv.style.top ='96px';
}
}

</script>