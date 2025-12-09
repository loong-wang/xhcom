<?php
    header('content-type:text/html charset:utf-8');
    $dir_base = "../upload/system/";     //文件上传根目录
    //没有成功上传文件，报错并退出。
    if(empty($_FILES)) {
        echo "<textarea><img src='{$dir_base}/system/check_error.gif'/></textarea>";
        exit(0);
    }
    
    $output = "<textarea>";
    $index = 0;        //$_FILES 以文件name为数组下标，不适用foreach($_FILES as $index=>$file)
    foreach($_FILES as $file){
        $upload_file_name = 'upload_file' . $index;        //对应index.html FomData中的文件命名
        $filename = $_FILES[$upload_file_name]['name'];
		$temp_arr = explode(".", $filename);
		$file_ext = array_pop($temp_arr);
		$file_ext = trim($file_ext);
		$file_ext = strtolower($file_ext);
		$new_file_name = date("YmdHis") . '_' . rand(10000, 99999) . '.' . $file_ext;
        //文件不存在才上传
        if(!file_exists($dir_base.$new_file_name)) {
            $isMoved = false;  //默认上传失败
            $MAXIMUM_FILESIZE = 1 * 1024 * 1024;     //文件大小限制    1M = 1 * 1024 * 1024 B;
            $rEFileTypes = "/^\.(jpg|jpeg|gif|png){1}$/i"; 
            if ($_FILES[$upload_file_name]['size'] <= $MAXIMUM_FILESIZE && 
                preg_match($rEFileTypes, strrchr($new_file_name, '.'))) {    
                $isMoved = @move_uploaded_file ( $_FILES[$upload_file_name]['tmp_name'], $dir_base.$new_file_name);        //上传文件
            }
        }else{
            $isMoved = true;    //已存在文件设置为上传成功
        }
        if($isMoved){
            //输出图片文件<img>标签
            //注：在一些系统src可能需要urlencode处理，发现图片无法显示，
            //    请尝试 urlencode($gb_filename) 或 urlencode($filename)，不行请查看HTML中显示的src并酌情解决。
            $output .= "{$new_file_name}";
        }else {
            $output .= "error";
        }
        
        $index++;
    }
    
    echo $output."</textarea>";
    
//End_php