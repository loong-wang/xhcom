$(document).ready(function(){
    //声音播放
    $(".musicContainer1").on("switch", function () {
        if ($(".music").hasClass("music_on")) {
            document.getElementById("bgMusic").pause();
            $("#musicIcon1").removeClass("music_on").addClass("music_off");
            $("#musicIcon2").removeClass("music_on").addClass("music_off");
        } else {
            document.getElementById("bgMusic").play();
            $("#musicIcon1").removeClass("music_off").addClass("music_on");
            $("#musicIcon2").removeClass("music_off").addClass("music_on");
        }
    }).on("click", function () {
        $(".musicContainer1").trigger("switch")
    })

    $(".musicContainer2").on("switch", function () {
        if ($(".music").hasClass("music_on")) {
            document.getElementById("bgMusic").pause();
            $("#musicIcon1").removeClass("music_on").addClass("music_off");
            $("#musicIcon2").removeClass("music_on").addClass("music_off");
        } else {
            document.getElementById("bgMusic").play();
            $("#musicIcon1").removeClass("music_off").addClass("music_on");
            $("#musicIcon2").removeClass("music_off").addClass("music_on");
        }
    }).on("click", function () {
        $(".musicContainer2").trigger("switch")
    })

    //切换
    var pageSlider=new WxMoment.PageSlider({
        pages: document.querySelectorAll('.page'),
        direction: 'vertical',          //可选，vertical 或 v 为上下滑动，horizontal 或 h 为左右滑动，默认为 vertical
        currentClass: 'current',        //可选, 当前屏的class (方便实现内容的进场动画)，默认值为 'current'
        rememberLastVisited: true,      //可选，记住上一次访问结束后的索引值，可用于实现页面返回后是否回到上次访问的页面
        animationPlayOnce: false,        //可选，切换页面时，动画只执行一次
        oninit: function () {
            console.log("初始化....");
        },         //可选，初始化完成时的回调
        onbeforechange: function () {}, //可选，开始切换前的回调
        onchange: function () {

        },       //可选，每一屏切换完成时的回调
        onSwipeUp: function () {
            //所以回调接口的 this 均指向 pageSlider 实例
        },      //可选，swipeUp 回调
        onSwipeDown: function () {

        },    //可选，swipeDown 回调
        onSwipeLeft: function () {

        },    //可选，swipeLeft 回调
        onSwipeRight: function () {

        }    //可选，swipeRight 回调
    });
    var basePath = 'http://wximg.gtimg.com/tmt/_events/promo/EyxiHkkq/';

    if (!(typeof webpsupport == 'function')) {
        var webpsupport = function (cb) {
            cb();
        }
    }

    webpsupport(function (webpa) {
        var loader = new WxMoment.Loader(),
            fileList = [
                'img/bg.jpg',
                'img/slideTips.png',
                'img/logo.png',
                'img/music_off.png',
                'img/music_on.png',
                'img/p1_tvTxt.png',
                'img/p1_txt1.png',
                'img/p1_txt2.png',
                'img/p1_txt3.png',
                'img/p2_atm.png',
                'img/p2_qr.png',
                'img/p2_txt1.png',
                'img/p2_txt2.png',
                'img/video_bg.jpg',
                'img/share.jpg'
            ];

        for (var i = 0; i < fileList.length; i++) {
            var basename = fileList[i].substring(fileList[i].lastIndexOf('/') + 1);

            if (webpa && img_map && (basename in img_map) && img_map[basename]) { //if webp
                var path = fileList[i].replace(/\.\w+/, '.webp');
            } else {
                var path = fileList[i];
            }
            loader.addImage(basePath + path);
        }
        //启动
        loader.start();


        loader.addCompletionListener(function () {
            setTimeout(function(e){
                $('.loading').addClass("loading_moveOut");
            },500);
            setTimeout(function(e){
                $('.loading').remove();
            },1400);
        });

        //loading 进度监听
        loader.addProgressListener(function (e) {
            var percentUp = Math.round((e.completedCount / e.totalCount) * 100), //正序, 1-100
                progressDown = 100 - percentUp;                                   //倒序, 100-1
            $('.loading_num').text(percentUp + '%');
        });
    });

//旋屏提示
    new WxMoment.OrientationTip();

//视频
    var video = new WxMoment.Video({
        //请联系接口人确认视频清晰度已调至高清版本
        //如果要定制“播放按钮”的样式，请使用 CSS 覆盖 .tvp_overlay_play 和 .tvp_button_play 即可

        vid: "n0017nndt23", //视频 vid 取自视频地址：http://v.qq.com/page/a/t/t/a0016gys8ct.html
        pic: "http://wximg.gtimg.com/tmt/_events/promo/EyxiHkkq/img/video_bg.jpg", //设置视频默认缩略图
        modId: "WxMomentVideo",
        isHtml5ControlAlwaysShow: false,//HTML5播放器是否一直显示控制栏
        isHtml5UseUI: true,//HTML5播放器是否使用自设计的控制栏
        html5LiveUIFeature: false,//HTML5直播播放器UI组件
        isHtml5UseFakeFullScreen: false,//是否强制使用伪全屏
        //isiPhoneShowPlaysinline: true,
        playerType:'html5',//使用 HTML5 播放器，不支持 IE
        noLimitBtn: true,//禁止显示腾讯视频右下角高清banner
        isiPhoneShowPosterOnPause : true,//设置暂停显示当前帧，仅微信内有效
        isHtml5ShowLoadingAdOnStart: false,//是否展示腾讯视频前的广告
        isHtml5ShowLoadingAdOnChange: false,
        autoplay: false,//是否自动播放
        oninited: function () {
            //播放器在视频载入完毕触发
        },
        onplaying: function () {
            //播放器真正开始播放视频第一帧画面时
            document.getElementById("bgMusic").pause();
        },
        onpause: function () {
            //播放器触发暂停时，目前只针对HTML5播放器有效
            document.getElementById("bgMusic").play();
        },
        onresume: function () {
            //暂停后继续播放时触发
            document.getElementById("bgMusic").pause();
        },
        onallended: function () {
            //播放器播放完毕时
            document.getElementById("bgMusic").play();
        },
        onfullscreen: function (isfull) {
            //onfullscreen(isfull) 播放器触发全屏/非全屏时，参数isfull表示当前是否是全屏
        }
    });
    //分享
    var share = new WxMoment.Share({});

    //项目名
    var wa = new WxMoment.Analytics({
        //projectName 请与微信商务团队确认
        projectName: "20150804189GD4G"
    });
    $(document).on("swipeUp",function(e){
        video.getPlayer().pause();
    });
});


