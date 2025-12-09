<?php
/**
 * 配置文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
// 如果网站遇到以下情况请取消以下4句php语句注释(去除前面的"// ")
// 页面提交之后更新的内容在跳转后并没有在页面上没有显示出来,需要按下刷新键才能显示
// 页面经常出现以前的样子,需刷新后才能解决
// 正常情况下并不需要开启,开启后会解决以上问题,但会使用户打开页面的速度稍慢..
// header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
// header("Last-Modified: " . gmdate("D, d M Y H:i:s") . "GMT");
// header("Cache-Control: no-cache, must-revalidate");
// header("Pragma: no-cache");
// header("Content-Type: text/html; charset=utf-8"); // 强制将编码设为utf-8
class resizeimage
{
        //图片类型
        var $type;
        //实际宽度
        var $width;
        //实际高度
        var $height;
        //改变后的宽度
        var $resize_width;
        //改变后的高度
        var $resize_height;
        //是否裁图
        var $cut;
        //源图象
        var $srcimg;
        //目标图象地址
        var $dstimg;
        //临时创建的图象
        var $im;

        function resizeimage($img, $wid, $hei,$c)
        {
                //echo $img.$wid.$hei.$c;
                $this->srcimg = $img;
                $this->resize_width = $wid;
                $this->resize_height = $hei;
                $this->cut = $c;
                //图片的类型
                $this->type = substr(strrchr($this->srcimg,"."),1);
                //初始化图象
                $this->initi_img();
                //目标图象地址
                $this -> dst_img();
                //imagesx imagesy 取得图像 宽、高
                $this->width = imagesx($this->im);
                $this->height = imagesy($this->im);
                //生成图象
				 $this->newimg();
                ImageDestroy ($this->im);
        }
        function newimg()
        {

                // +----------------------------------------------------+
                // | 增加LOGO到缩略图中  Modify By Ice
                // +----------------------------------------------------+
                //Add Logo
                //$logoImage = ImageCreateFromJPEG('t_a.jpg');
                //ImageAlphaBlending($this->im, true);
                //$logoW = ImageSX($logoImage);
                //$logoH = ImageSY($logoImage);
                // +----------------------------------------------------+

                //改变后的图象的比例
				
                $resize_ratio = ($this->resize_width)/($this->resize_height);
				
                //实际图象的比例
                $ratio = ($this->width)/($this->height);
				
				if($this->resize_width>$this->width and $this->resize_height>$this->height){
				//echo "不生成！";
				return;
				}
				
                if(($this->cut)=="1")
                //裁图
                {
                        if($ratio>=$resize_ratio)
                        //高度优先
                        {
                                //imagecreatetruecolor — 新建一个真彩色图像
                                $newimg = imagecreatetruecolor($this->resize_width,$this->resize_height);
                                //imagecopyresampled — 重采样拷贝部分图像并调整大小
                                imagecopyresampled($newimg, $this->im, 0, 0, 0, 0, $this->resize_width,$this->resize_height, (($this->height)*$resize_ratio), $this->height);


                                // +----------------------------------------------------+
                                // | 增加LOGO到缩略图中  Modify By Ice
                                // +----------------------------------------------------+
                                //ImageCopy($newimg, $logoImage, 0, 0, 0, 0, $logoW, $logoH);
                                // +----------------------------------------------------+

                                //imagejpeg — 以 JPEG 格式将图像输出到浏览器或文件
                                ImageJpeg ($newimg,$this->dstimg);
                            //    echo "缩略图生成成功！";
                        }
                        if($ratio<$resize_ratio)
                        //宽度优先
                        {
                                $newimg = imagecreatetruecolor($this->resize_width,$this->resize_height);
                                imagecopyresampled($newimg, $this->im, 0, 0, 0, 0, $this->resize_width, $this->resize_height, $this->width, (($this->width)/$resize_ratio));


                                // +----------------------------------------------------+
                                // | 增加LOGO到缩略图中  Modify By Ice
                                // +----------------------------------------------------+
                                //ImageCopy($newimg, $logoImage, 0, 0, 0, 0, $logoW, $logoH);
                                // +----------------------------------------------------+


                                ImageJpeg ($newimg,$this->dstimg);
                            //    echo "缩略图生成成功！";
                        }

                }
                else
                //不裁图
                {
                        if($ratio>=$resize_ratio)
                        {
                                $newimg = imagecreatetruecolor($this->resize_width,($this->resize_width)/$ratio);
                                imagecopyresampled($newimg, $this->im, 0, 0, 0, 0, $this->resize_width, ($this->resize_width)/$ratio, $this->width, $this->height);


                                // +----------------------------------------------------+
                                // | 增加LOGO到缩略图中  Modify By Ice
                                // +----------------------------------------------------+
                                //ImageCopy($newimg, $logoImage, 0, 0, 0, 0, $logoW, $logoH);
                                // +----------------------------------------------------+


                                ImageJpeg ($newimg,$this->dstimg);
                             //   echo "缩略图生成成功！";
                        }
                        if($ratio<$resize_ratio)
                        {
                                $newimg = imagecreatetruecolor(($this->resize_height)*$ratio,$this->resize_height);
                                imagecopyresampled($newimg, $this->im, 0, 0, 0, 0, ($this->resize_height)*$ratio, $this->resize_height, $this->width, $this->height);


                                // +----------------------------------------------------+
                                // | 增加LOGO到缩略图中  Modify By Ice
                                // +----------------------------------------------------+
                                //ImageCopy($newimg, $logoImage, 0, 0, 0, 0, $logoW, $logoH);
                                // +----------------------------------------------------+


                                ImageJpeg ($newimg,$this->dstimg);
                           //     echo "缩略图生成成功！";
                        }
                }

                // +----------------------------------------------------+
                // | 释放资源  Modify By Ice
                // +----------------------------------------------------+
                //ImageDestroy($logoImage);
                // +----------------------------------------------------+

        }
        //初始化图象
        
        function initi_img()
        {
                if(strtolower($this->type)=="jpg")
                {
                        $this->im = imagecreatefromjpeg($this->srcimg);
                }
                if(strtolower($this->type)=="gif")
                {
                        $this->im = imagecreatefromgif($this->srcimg);
                }
                if(strtolower($this->type)=="png")
                {
                        $this->im = imagecreatefrompng($this->srcimg);
                }
                if(strtolower($this->type)=="jpeg")
                {
                        $this->im = imagecreatefromjpeg($this->srcimg);
                }
				
        }
        /*
        function initi_img($f)
        {
            //GetImageSize获取图像信息，数组表示，print_r ($data);
            $data=GetImageSize($f);
            switch($data[2]){
            case 1:
                $this->im = imagecreatefromgif($f);
                break;
            case 2:
                $this->im = imagecreatefromjpeg($f);
                break;
            case 3:
                $this->im = imagecreatefrompng($f);
                break;
            }
        }
        */
        //图象目标地址
        function dst_img()
        {
                $full_length  = strlen($this->srcimg);
                $type_length  = strlen($this->type);
                $name_length  = $full_length-$type_length;
                $name         = substr($this->srcimg,0,$name_length-1);
                $this->dstimg = "../small/".$name.".".$this->type;
        }
}

?>