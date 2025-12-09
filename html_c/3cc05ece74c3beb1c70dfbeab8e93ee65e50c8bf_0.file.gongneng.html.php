<?php
/* Smarty version 3.1.33, created on 2020-07-10 12:00:16
  from '/wwwroot/xuanhao.com/m/4/common/gongneng.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5f07e7d07a57e1_41286184',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3cc05ece74c3beb1c70dfbeab8e93ee65e50c8bf' => 
    array (
      0 => '/wwwroot/xuanhao.com/m/4/common/gongneng.html',
      1 => 1594353615,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5f07e7d07a57e1_41286184 (Smarty_Internal_Template $_smarty_tpl) {
?><form id="formfilter" onsubmit="return false;">
<div class="filter"><div class="long"><span>运营商</span> <div class="filterRadio">
<div><input name="company" type="radio" id="01" hidden="" value=""> <label class="label-list" for="01">不限</label></div>
<div><input name="company" type="radio" id="11" hidden="hidden" value="移动"> <label class="label-list" for="11">移动</label></div>
<div><input name="company" type="radio" id="21" hidden="hidden" value="联通"> <label class="label-list" for="21">联通</label></div>
<div><input name="company" type="radio" id="31" hidden="hidden" value="电信"> <label class="label-list" for="31">电信</label></div>
<div><input name="company" type="radio" id="41" hidden="hidden" value="虚商"> <label class="label-list" for="41">虚商</label></div>
	</div></div>
    <div style="width: 100%;">
        <div class="content-block" style="display: flex">
            <span style="height: 7.3vw;line-height: 7.3vw;width: 19.333vw; text-align: center;">归属</span>	
        <div class="layui-form-select">
            <input style="text-overflow: ellipsis;white-space: nowrap; text-align: center; height: 7.3vw;line-height: 7.3vw;width: 100%;margin: 0 auto; border-radius: 0;" id="diqu" class="diqu1" type="text" readonly="" placeholder="不限地区" value="不限地区" />
<input name="province" style="display: none;" value="" />
<input name="city" style="display: none;" value="" />
            <!-- <i class="layui-edge"></i> -->
            </div>
            <div class="gearArea gl-op5 none">
            <div class="marks5 none" style="width: 100%; position: fixed;z-index: 9999999;  left: 0; bottom: 0; background-color: #ffffff; min-height: 200px; overflow: hidden;">
                <div class="more-btn" style="display: flex;">
                    <div class="btn-left" style="flex: 1;"><button class="cancel" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">取消</button></div>
                    <div class="btn-right" style="flex: 1; text-align: right;"><button class="confirm" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">确认</button></div>		
                </div>
                <div class="diqu" style="max-height: 170px;min-height: 170px;">
                    <div class="proClassTabConment" id="proClassTabConment1" style="height: 100%;">
                        <div class="row">
                         <div class="col-xs-10 lrconment city1" id="province">
                          <a href="javascript:;;" rel="province" relvalue="" class="seachTj">全国</a>
                        </div>
                         <div class="col-xs-10 lrconment city2" id="City">
                         </div>
                        </div>
                        </div>
                </div>
            </div>
            </div>
   </div>
        <div class="content-block" style="display: flex">
                <span style="height: 7.3vw;line-height: 7.3vw;width: 19.333vw; text-align: center;">规律</span>	
            <div class="layui-form-select">
                <input style="text-overflow: ellipsis;white-space: nowrap; text-align: center; height: 7.3vw;line-height: 7.3vw;width: 100%;margin: 0 auto; border-radius: 0;" class="guilv1 partten" id="guilv1" type="text" readonly="" placeholder="不限地区" value="不限" />
<input name="partten" style=" display:none;" value="" />
                <!-- <i class="layui-edge"></i> -->
                </div>
                <div class="gearArea gl-op none">
                <div class="marks none" style="width: 100%; position: fixed;z-index: 9999999;  left: 0; bottom: 0; background-color: #ffffff; min-height: 170px; overflow-y: hidden;">
                    <div class="more-btn" style="display: flex;">
                        <div class="btn-left" style="flex: 1;"><button class="cancel" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">取消</button></div>
                        <div class="btn-right" style="flex: 1; text-align: right;"><button class="confirmed" style="background:none; color:#555;line-height:1em;padding: .8em 1em;" targetto="partten">确认</button></div>		
                    </div>
                    <div class="guilv" style="max-height: 170px;min-height: 170px;">
                        <div class="row text-center" style="margin-left: 0 !important; margin-right: 0 !important;">
                            <div class="col-xs-20 lrconment lr-list2" style="overflow-y:scroll ; overflow-x: auto; height: 170px;">
                            <a href="javascript:;;" rel="partten" relvalue="" class="seachTj ajaxbtn" tofix="title_patten" totitle="规律">全部</a>
						   <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['partten_list']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
						   <a class="seachTj ajaxbtn" rel="partten" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['key'];?>
" tofix="title_patten"><?php echo $_smarty_tpl->tpl_vars['newview']->value['value'];?>
</a>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                           </div>
                            <!-- <ul style="width: 50%; text-align: center;">
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AeeeeBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                </ul> -->
                    </div>
                </div>
                </div>
       </div>
    </div>
<div style="width: 100%;">
        <div class="content-block" style="display: flex">
                <span style="height: 7.3vw;line-height: 7.3vw;width: 19.333vw; text-align: center;">数字</span>	
            <div class="layui-form-select">
                <input style="text-overflow: ellipsis;white-space: nowrap; text-align: center; height: 7.3vw;line-height: 7.3vw;width: 100%;margin: 0 auto; border-radius: 0;" class="mu" id="mu" type="text" readonly="" placeholder="不限" value="不限" />
<input name="mu" style="display: none;" value="" />
                </div>
                <div class="gearArea gl-op none">
                <div class="marks none" style="width: 100%; position: fixed;z-index: 9999999;  left: 0; bottom: 0; background-color: #ffffff; min-height: 170px; overflow-y: hidden;">
                    <div class="more-btn" style="display: flex;">
                        <div class="btn-left" style="flex: 1;"><button class="cancel" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">取消</button></div>
                        <div class="btn-right" style="flex: 1; text-align: right;"><button class="confirmed" style="background:none; color:#555;line-height:1em;padding: .8em 1em;" targetto="mu">确认</button></div>		
                    </div>
                    <div class="guilv" style="max-height: 170px;min-height: 170px;">
                        <div class="row text-center" style="margin-left: 0 !important; margin-right: 0 !important;">
                            <div class="col-xs-20 lrconment lr-list2" style="overflow-y:scroll ; overflow-x: auto; height: 170px;">
                            <a href="javascript:;;" rel="mu" relvalue="" class="seachTj ajaxbtn" tofix="title_mu" totitle="不限">全部</a>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['muatt']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
						   <a class="seachTj ajaxbtn" rel="mu" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['muid'];?>
" tofix="title_mu"><?php echo $_smarty_tpl->tpl_vars['newview']->value['muvalue'];?>
</a>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                           </div>
                    </div>
                </div>
                </div>
       </div>
        <div class="content-block" style="display: flex">
                <span style="height: 7.3vw;line-height: 7.3vw;width: 19.333vw; text-align: center;">情侣</span>	
            <div class="layui-form-select">
                <input style="text-overflow: ellipsis;white-space: nowrap; text-align: center; height: 7.3vw;line-height: 7.3vw;width: 100%;margin: 0 auto; border-radius: 0;" class="ql" id="ql" type="text" readonly="" placeholder="不限" value="不限" />
<input name="ql" style="display: none;" value="" />
                <!-- <i class="layui-edge"></i> -->
                </div>
                <div class="gearArea gl-op none">
                <div class="marks none" style="width: 100%; position: fixed;z-index: 9999999;  left: 0; bottom: 0; background-color: #ffffff; min-height: 170px; overflow-y: hidden;">
                    <div class="more-btn" style="display: flex;">
                        <div class="btn-left" style="flex: 1;"><button class="cancel" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">取消</button></div>
                        <div class="btn-right" style="flex: 1; text-align: right;"><button class="confirmed" style="background:none; color:#555;line-height:1em;padding: .8em 1em;" targetto="ql">确认</button></div>		
                    </div>
                    <div class="guilv" style="max-height: 170px;min-height: 170px;">
                        <div class="row text-center" style="margin-left: 0 !important; margin-right: 0 !important;">
                            <div class="col-xs-20 lrconment lr-list2" style="overflow-y:scroll ; overflow-x: auto; height: 170px;">
                            <a href="javascript:;;" rel="ql" relvalue="" class="seachTj ajaxbtn" tofix="title_ql" totitle="不限">全部</a>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['qlatt']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
						   <a class="seachTj ajaxbtn" rel="ql" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['qlid'];?>
" tofix="title_ql"><?php echo $_smarty_tpl->tpl_vars['newview']->value['qlvalue'];?>
</a>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                           </div>
                            <!-- <ul style="width: 50%; text-align: center;">
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AeeeeBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                    <li style="display: block;line-height: 44px;">尾数AABBCDDD</li>
                                </ul> -->
                    </div>
                </div>
                </div>
       </div>
    </div>
    <div style="width: 100%;">
        <div class="content-block" style="display: flex">
            <span style="height: 7.3vw;line-height: 7.3vw;width: 19.333vw; text-align: center;">价格</span>	
        <div class="layui-form-select">
            <input style="text-overflow: ellipsis;white-space: nowrap; text-align: center; height: 7.3vw;line-height: 7.3vw;width: 100%;margin: 0 auto; border-radius: 0;" class="prices1" id="prices1" type="text" readonly="" placeholder="" value="不限" />
            <!-- <i class="layui-edge"></i> -->
            </div>
            <div class="gearArea gl-op1 none">
            <div class="marks1 none" style="width: 100%; position: fixed;z-index: 9999999;  left: 0; bottom: 0; background-color: #ffffff; min-height: 170px; overflow-y: hidden;">
                <div class="more-btn" style="display: flex;">
                    <div class="btn-left" style="flex: 1;"><button class="cancel" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">取消</button></div>
                    <div class="btn-right" style="flex: 1; text-align: right;"><button class="confirm" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">确认</button></div>		
                </div>
                <div class="prices" style="overflow-y: scroll;max-height: 170px;min-height: 170px;">
				<div style="display: flex; width:80%; margin:0 auto; line-height:300%;">
<input class="form-control" type="tel" placeholder="最低价" name="speprice1_min" value="">&nbsp;&nbsp;至&nbsp;&nbsp;<input type="tel" class="form-control"  placeholder="最高价" name="speprice1_max" value="">&nbsp;&nbsp;<input type="button" class="specprice form-control" value="确定" />
				</div>

                        <ul style="width: 100%; text-align: center;">
                                <li style="display: block;line-height: 44px;" rel="0">不限</li>
                                <li style="display: block;line-height: 44px;" rel="1">100以下</li>
                                <li style="display: block;line-height: 44px;" rel="2">101-300</li>
                                <li style="display: block;line-height: 44px;" rel="3">301-600</li>
                                <li style="display: block;line-height: 44px;" rel="4">601-1000</li>
                                <li style="display: block;line-height: 44px;" rel="5">1001-3000</li>
                                <li style="display: block;line-height: 44px;" rel="6">3001-6000</li>
                                <li style="display: block;line-height: 44px;" rel="7">6001-1万</li>
                                <li style="display: block;line-height: 44px;" rel="8">1万-3万</li>
                                <li style="display: block;line-height: 44px;" rel="9">3万以上</li>
                            </ul>
                </div>
            </div>
            </div>
   </div>
        <div class="content-block" style="display: flex">
                <span style="height: 7.3vw;line-height: 7.3vw;width: 19.333vw; text-align: center;">排序</span>	
            <div class="layui-form-select">
                <input style="text-overflow: ellipsis;white-space: nowrap; text-align: center; height: 7.3vw;line-height: 7.3vw;width: 100%;margin: 0 auto; border-radius: 0;" class="sorts1" id="sorts1" type="text" readonly="" placeholder="不限地区" value="排序方式" />
                <!-- <i class="layui-edge"></i> -->
                </div>
                <div class="gearArea gl-op2 none">
                <div class="marks2 none" style="width: 100%; position: fixed;z-index: 9999999;  left: 0; bottom: 0; background-color: #ffffff; min-height: 170px; overflow-y: hidden;">
                    <div class="more-btn" style="display: flex;">
                        <div class="btn-left" style="flex: 1;"><button class="cancel" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">取消</button></div>
                        <div class="btn-right" style="flex: 1; text-align: right;"><button class="confirm" style="background:none; color:#555;line-height:1em;padding: .8em 1em;">确认</button></div>		
                    </div>
                    <div class="sorts" style="overflow-y: scroll;max-height: 170px;min-height: 170px;">
                            <ul style="width: 100%; text-align: center;">
                                    <li style="display: block;line-height: 44px;" rel="">默认排序</li>
                                    <li style="display: block;line-height: 44px;" rel="1">价格从高到低</li>
                                    <li style="display: block;line-height: 44px;" rel="2">价格从低到高</li>
                                    <li style="display: block;line-height: 44px;" rel="3">按号码升序</li>
                                    <li style="display: block;line-height: 44px;" rel="4">按号码降序</li>
                                    <li style="display: block;line-height: 44px;" rel="5">按更新时间</li>
                                </ul>
                    </div>
                </div>
                </div>
       </div>
    </div>


    <div style="width: 100%;">
        <div class="content-block" style="display: flex">
            <span class="pianhao" style="height: 7.3vw;line-height: 7.3vw;width: 15.333vw; text-align: center;">偏好</span>	
            <div id="chk1" class="layui-form" style="height: 7.3vw; line-height: 7.3vw;margin-left: 2vw;">
                <input  type="checkbox" lay-skin="primary" title="不含3" value="3">
                <input  type="checkbox" lay-skin="primary" title="不含4" value="4">
                <input  type="checkbox" lay-skin="primary" title="不含7" value="7">
                <input  type="checkbox" lay-skin="primary"  <?php if ($_GET['morefilter'] == 'fengshui|') {?>checked="checked" disabled<?php }?> title="风水号" value="best">
                </div>
        </div>
        </div>
		
<div style="width: 100%;">
        <div class="content-block" style="display: flex">
            <span class="pianhao" style="height: 7.3vw;line-height: 7.3vw;width: 15.333vw; text-align: center;">更多</span>	
            <div id="chk2" class="layui-form" style="height: 7.3vw; line-height: 7.3vw;margin-left: 2vw;">
                <input  type="checkbox" lay-skin="primary" <?php if ($_GET['morefilter'] == 'isrecom|') {?>checked="checked" disabled<?php }?> title="特价号" value="isrecome">
                <input  type="checkbox" lay-skin="primary" <?php if ($_GET['morefilter'] == 'free|') {?>checked="checked" disabled<?php }?> title="免费号" value="free">
                <input  type="checkbox" lay-skin="primary" <?php if ($_GET['morefilter'] == 'contract|') {?>checked="checked" disabled<?php }?> title="有合约" value="contract">
                </div>
        </div>
        </div>
		
		
</div>
</form>
<?php }
}
