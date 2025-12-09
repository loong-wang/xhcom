<?php
if(isset($_REQUEST['language'])){
$language=$_REQUEST['language'];
}else{
$language="";
}
if(file_exists(dirname(__FILE__)."/widget/".$language.".php")){
$a = include(dirname(__FILE__)."/widget/".$language.".php");  
}else{
$a = include(dirname(__FILE__)."/widget/cn.php");
}



$b=array(


    // Administration side

    'app.name' => '巨腾在线客服系统',

    'login.title' => '登陆',
    'login.intro' => '请通过以下表单进行登陆',
    'login.error' => '错误的用户名或密码',
    'login' => '登陆',
    'your.mail' => '你的e-mail',
    'your.pass' => '你的密码',
    'your.msg' => '填写你的留言',
    'welcome' => '欢迎',
    'edit.profile' => '编辑资料',
    'edit.operator' => '编辑客服',
    'add.new.msg' => '添加新消息',
    'add.new.operator' => '管理新的客服',
    'add.new.dep' => '添加新部门',
    'incorrect.install' => '错误的安装',
    'please.install' => '请先完成安装',
    'not.installed.msg' => '此应用未安装，请先登陆并完成安装',
    'install' => '安装',
    'edit.config' => '修改配置',
    'uninstall' => '卸装',
    'qr.code' => '二维码',
    'qr.code.info' => '可以通过扫描下面的二维码来连接服务器',
    'qr.code.note' => "Don't scan the code with a generic QR Code scanner.<br>Please download and install PHP Live Chat mobile application first.",
    'logs' => '日志',
    'widget.preview' => '窗体预览',
    'widget.get' => '获取代码',
    'logout' => '退出',
    'online.users' => '在线用户',
    'online.operators' => '在线客服',
    'user.info' => '用户信息',
    'visitor.invite' => '邀请用户',
    'invite.visitor.q' => '邀请用户对话，确认？',
    'invite' => '邀请',
    'settings' => '设置',
    'departments' => '部门',
    'operators' => '客服',
    'widget.settings' => '窗体设置',
    'widget.theme' => '窗体模板',
    'canned.messages' => '常用消息',
    'widget.blacklist' => '窗体黑名单',
    'history' => '历史',
    'primary.color' => '主要颜色',
    'secondary.color' => '次要颜色',
    'label.color' => '标签颜色',
    'contact.mail' => '通过e-mail联系',
    'hide.offline' => '下线时隐藏',
    'show.widget.auto' => '自动跳出窗体',
    'every.refresh' => '每页刷新',
    'first.visit' => '第一次访问时',
    'until.hide' => '除非用户主动隐藏',
    'allow' => '允许',
    'turn.off' => '关闭',
    'show.widget.after' => '几秒后自动跳出',
    'ask.mail' => 'e-mail必填',
    'media.in.chat' => '对话框中的文件(图片,视频等)',
    'display.auto' => '自动显示',
    'display.clicked' => '点击显示',
    'chat.header' => '对话头部',
    'welcome.msg' => '欢迎词',
    'msg.sound' => '新消息声音',
    'sys.msg.sound' => '系统消息声音',
    'shared.max.size' => '上传文件最大限制(MB)',
    'file.sharing' => '文件分享',
    'gmaps.key' => 'Google Maps API key',
    'widget.width' => "窗体宽度(像素，最小370)",
    'widget.height' => "窗体高度(像素)",
    'widget.side' => "窗体边框",
    'left' => '左',
    'right' => '右',
    'widget.offset' => "窗体离边缘(像素)",
    'mobile.bp' => '移动端断点',
    'operator.init.chat' => '客服可邀请对话',
    'online.track.int' => '用户追踪刷新(秒)',
    'max.conn' => '最大连接数',
    'poll.interval' => '对话刷新频率(秒)',
    'save' => '保存',
    'reset.to.def' => '恢复默认',
    'departments' => '部门',
    'add.new' => '新添加',
    'edit.department' => '编辑部门',
    'back.to.list' => '返回列表',
    'name' => '命名',
    'description' => '描述',
    'edit.op' => '编辑客服',
    'user.name' => '用户名',
    'mail' => 'E-mail',
    'user' => '用户名',
    'pass' => '密码',
    'retype.pass' => '重置密码',
    'avatar' => '头像',
    'from.coll' => '素材库中选择...',
    'curr.pass' => '当前密码',
    'new.pass' => '新密码',
    'retype.new.pass' => '重置新密码',
    'change.pass' => '修改密码',
    'cancel' => '取消',
    'canned.msgs' => '常用消息',
    'edit.msg' => '编辑消息',
    'body' => '内容',
    'placeholder.hint' => '你可以使用 <i>{name}</i> 和 <i>{mail}</i> 进行替换',
    'pages.no.widget' => '以下页面将不会显示窗体:',
    'no.widget.hint' => '(一行一分定义URL或部分URL，你也可以使用正则替换，例如<i>/test\.html$/</i>)',
    'search' => '搜索',
    'clear.history' => '清除历史',
    'clear.history.q' => '你确认清除所有历史吗？',
    'clear.messages' => '清除消息',
    'participants' => '参与者',
    'refresh' => '刷新',
    'open.in.n.w' => '新开窗口',
    'clear' => '消除',
    'from.date' => '开始日期',
    'to.date' => '结果日期',
    'uninstall.title' => '卸装',
    'uninstall.success' => '此应用已经成功卸装了。',
    'admin.panel' => '管理面板',
    'uninstall.intro' => "这是卸载页面。如果您不再希望使用该应用程序，请继续

单击<卸载<按钮>。


< < < > >


卸载意味着运营商账户，消息历史和罐装的消息将被删除。管理员帐户，

但是，仍然可以使用，您可以稍后再登录。数据库表将被删除，但数据库将被删除。

本身仍然存在（如果需要的话，您可以手动删除它）。


< < < > >


<strong>

卸载过程完成后，所有的应用程序的数据（操作账户，消息历史，罐头讯息）将丢失。

如果有必要，在卸载之前，你可以备份应用程序的数据库表使用自己喜欢的数据库管理工具（例如<i> phpMyAdmin </i>）。</strong>",
    'uninstall.err' => '错在卸载。从数据库返回的错误消息是：',
    'widget.test' => '测试窗体',
    'install.title' => '设置',
    'install.intro' => "欢迎使用 %app%. 你需要了解一下信息，如果不清楚请咨询空间服务商:

                <br><br>

                1. 数据库服务器地址 <br>
                2. 数据库端口 <br>
                3. 数据库名 <br>
                4. 数据库用户名 <br>
                5. 数据库密码

                <br><br>

                <strong>
                    如果没有数据库请用 <i>phpMyAdmin</i>) 类的数据库管理软件建立一个，另本脚本已经破解，不需要输入授权码，请直接使用.
                </strong>",
    'lets.go' => "开始安装!",
    'wizard.2.title' => '安装',
    'wizard.2.intro' => '确认以下设置正确，并点击<i开始</i>.',
    'db.settings' => '数据库设置',
    'host' => '主机',
    'port' => '端口',
    'db.name' => '数据库',
    'smtp' => 'SMTP',
    'use.smtp' => '使用 SMTP',
    'encryption' => '加密',
    'hosts' => '主机(s)',
    'hosts.i' => '主机(s), 分隔符 ;',
    'admin.acc.settings' => '管理员帐号密码',
    'other.settings' => '其它设置',
    'back' => '返回',
    'wizard.verify.intro' => '在进行安装前，请用您的购买代码填写以下表格。您可以按照下面的说明找到您的购买代码。:',
    'verify.find.code' => '我的购买代码在哪？',
    'verify.info' => '安装数据',
    'connection.error' => '连接错误',
    'invalid.code.format' => '代码格式错误',
    'invalid.purchase' => '代码错误',
    'install.not.verified' => '安装未验证',
    'purchase.code' => '购买代码',
    'purchase.code.original' => '购买代码 (原码)',
    'purchase.code.upgrade' => '购买代码 (更新)',
    'wizard.3.title' => '安装成功',
    'wizard.3.success' => ' 安装已成功完成！现在可以跳转到管理面板。 ',

    'wizard.intro' => "以下设置是整个应用程序的基本配置。

它们用于与数据库通信，并定义管理员用户帐户。

请填写表格，然后继续单击<保存< < > >。


< < < > >


<strong>

如果给定的数据库还不存在，安装向导将尝试自动创建它。

为你.然而，在某些服务器上，此尝试将失败。不过别担心，只要创建数据库就可以了。

用你最喜欢的数据库管理工具手动（例如<i> phpMyAdmin </i>），回到这个页面

做完之后。


< < < > >


如果你已经安装了应用程序，只想改变一些设置，感觉

可以自由更新值，然后单击<保存< > >（现有数据库将保持安全不变）。</strong>",
    'wizard.input.err' => ' 您的输入数据似乎无效，请检查下面的错误消息并更新表单。',
    'wizard.files.err' => ' 应用程序需要一些文件可以通过PHP编写。以下是当前不可写的：',
    'wizard.files.err.2' => ' 请更新这些文件/目录权限，使其可写，并在完成后返回。',
    'wizard.ext.err' => ' 应用程序需要一些PHP扩展可用。下面的扩展当前丢失：',
    'wizard.ext.err.2' => "请启用上述扩展并在完成后返回。

<br>

（如果您不知道该怎么做，请与您的Web主机公司联系），

向导“应用程序无法连接到给定的数据库”。

请检查“数据库设置”一节中的所有值，并确保数据库正在运行，

向导“2”试图创建数据库和表失败。

请在“数据库设置”一节中双击检查所有值。


< < < > >


如果你的数据库%DbName～还不存在，请创建它

用你喜欢的数据库管理工具手动（例如<i> phpMyAdmin </i>），回来后就完成了。


< < < > >


内部错误消息是: %message% ?>",
    'smtp.intro' => ' 本节允许您使用外部SMTP服务器发送电子邮件。您可以不使用默认邮件服务器设置SMTP设置。',
    'pass.repeat' => '重置密码',
    'value.blank' => '数值为空',
    'value.not.num' => '数值不是一个有效数字',
    'value.not.mail' => '数值不是一个有效e-mail',
    'value.too.short' => '数值太短',
    'value.n.in.range' => '数值超出了范围',
    'values.not.match' => '数值不对应',
    'value.invalid' => '数值无效',
    'db.invalid' => '数据结构无效',
    'db.exception' => '数据库例外: %msg%',
    'db.tables.invalid' => '无效的表结构、实际表: %actual% 期待表: %expected%',
    'guest.watching' => '访客正在浏览',
    'unknown' => '未知',
    'invite.user' => '邀请用户',
    'leave.talk' => '离开对话',
    'canned' => '常用语',
    'confirm.install' => '确认安装',
    'installation.invalid' => "安装似乎是无效的。

< < < > >

配置设置不正确或数据库有问题可能是可能的。

< < < > >

请仔细检查应用程序的设置。",
    'delete.user.q' => '确认永久删除用户？',
    'bottom.right.c' => '右下角',
    'inline' => '内置',
    'no.entries' => '未设置',
    'select.all' => '全选',
    'select.none' => '全不选',
    'close.talk.msg' => "你现在是这次谈话的主人。你需要把它转到另一个客服以继续对话。<br>否则，你可以结束谈话。选择客服获取通话:",
    'talk' => '对话',
    'user.alrdy.in.t' => '用户已经在对话中',
    'talk.not.exist' => '对话不存在',
    'user.not.exist' => '用户不存在',
    'cant.leave.unhandled.t' => "无法离开对话",
    'only.t.owner.can.close' => "只有对话的主人能关闭",
    'only.t.owner.can.transfer' => "只有对话的主人能转移",
    'curr.pass.incorrect' => '密码：当前密码错误',
    'user.not.found' => '用户未找到',
    'couldnt.save.user' => "无法保存用户",
    'display.more' => '显示更多',
    'id' => 'ID',
    'ip' => 'IP',
    'show.on.map' => '显示在地图上',
    'map.no.api.key.info' => '输入Google Maps API key 在 "设置" 关卡然后刷新页面。',
    'url' => '地址',
    'browser' => '浏览器',
    'system' => '系统',
    'country' => '国家',
    'region' => '地区',
    'city' => '城市',
    'zip.code' => '邮编',
    'time.zone' => '时区',
    'local.time' => '本地时间',
    'latitude' => '纬度',
    'longitude' => '经度',
    'contact.form.mail' => '通过 e-mail 联系',
    'sent.from.page' => '通过页面发送',
    'author.name' => "名字",
    'author.mail' => "E-mail",
    'author.ip' => "IP",
    'message' => '留言',
    'contact.mail.note' => '你可以直接用E-mail回复',
    'route.not.found' => '途径未找到',
    'route.not.found.msg' => '途径：<b>/%route%</b> 未找到.',
    'login.here' => '重试登陆',
    'error' => '错误',
    'sth.went.wrong.msg' => " 好像出了什么事。

< < < > >

不过不要担心，这里有一个错误信息，可以帮助您找到问题：“，


数据库错误，

“错误”。“应用程序无法连接到数据库。请确保数据库设置正确。


< < < > >


<strong>

如果你的数据库%DbName～还不存在，请创建它

用你喜欢的数据库管理工具手动（例如<i> phpMyAdmin </i>），回来后就完成了。

<强>


< < < > >


从数据库返回的错误消息是:",
    'sign.as.admin' => '作为管理员登录并更正数据库设置',
    'uninstall.error' => '在卸载时有一个错误',
    'other.error' => '或者错误',
    'admin.update.error' => '更新管理员错误',
    'error.saving.file' => '保存时出现一个错误',
    'form.error' => '表单错误',
    'remove.msg' => '消除 "%message%"',
    'remove.msg.q' => '确认永久删除消息吗？',
    'new.talk' => '新对话',
    'cant.chat.w.self' => "你不能与自己对话",
    'select.msg' => '选择消息',
    'select.operator' => '选择客服',
    'invitation' => '邀请',
    'leave.talk.q' => '你是否离开此对话？',
    'leave.talk.confirm' => '确认',
    'transfer.n.leave' => '转移然后离开',
    'end.talk' => '结果对话',
    'transfer' => '邀请',
    'leave' => '离开',
    'remove.dep' => '删除 "%department%"',
    'remove.dep.q' => '确认永久删除此部门吗？',
    'clear.history.err' => '消除历史出错',
    'history.cleared' => '历史消息已经清除',
    'clear.logs' => '清除日志',
    'clear.logs.q' => '你是否确认清除所有日志？',
    'logs.cleared' => '已经消息所有日志',
    'clear.logs.err' => '消息日志时出错',
    'widget.embd.code' => '窗体嵌入代码',
    'uploading' => '上传中',
    'uploading.image' => '正在中传图片，请等待...',
    'avatar.uploaded' => '头像已上传',
    'uploaded.success' => '上传成功',
    'remove.user' => '删除 "%user%"',
    'remove.user.q' => '你是否永久删除此用户？',
    'select.avatar' => '选择头像',
    'reset.settings' => '重置设置',
    'reset.settings.q' => '确认重置吗？',
    'reset' => '重置',
    'alert' => '警报',
    'v.cant.be.empty' => '数值不能为空',
    'pass.have.to.match' => '密码不匹配',
    'enter.valid.mail' => '输入一个有效的e-mail',
    'pass.need.6.chars' => '密码至少要6个字符',
    'close' => '关闭',
    'language' => '语言',
    'default.language' => '默认语言',

    // System messages

    'sm.closed.talk' => '%user% 已经关闭了对话',
    'sm.user.closed.chat' => '用户已经关闭了对话',
    'sm.now.talk.owner' => '%user% 是目前对话的主人',
    'sm.user.invited' => '已邀请 %name% (%mail%) ',
    'sm.user.left' => '%name% (%mail%) 已经离开对话'
);


$c = array_merge($a, $b);
return $c;
?>
