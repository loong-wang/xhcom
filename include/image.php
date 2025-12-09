<?php
function utf8_strlen($string) {
	return strlen(utf8_decode($string));
}

function utf8_substr($string, $offset, $length = null) {
	// generates E_NOTICE
	// for PHP4 objects, but not PHP5 objects
	$string = (string)$string;
	$offset = (int)$offset;
	
	if (!is_null($length)) {
		$length = (int)$length;
	}
	
	// handle trivial cases
	if ($length === 0) {
		return '';
	}
	
	if ($offset < 0 && $length < 0 && $length < $offset) {
		return '';
	}
	
	// normalise negative offsets (we could use a tail
	// anchored pattern, but they are horribly slow!)
	if ($offset < 0) {
		$strlen = strlen(utf8_decode($string));
		$offset = $strlen + $offset;
		
		if ($offset < 0) {
			$offset = 0;
		}
	}
	
	$Op = '';
	$Lp = '';
	
	// establish a pattern for offset, a
	// non-captured group equal in length to offset
	if ($offset > 0) {
		$Ox = (int)($offset / 65535);
		$Oy = $offset%65535;
		
		if ($Ox) {
			$Op = '(?:.{65535}){' . $Ox . '}';
		}
		
		$Op = '^(?:' . $Op . '.{' . $Oy . '})';
	} else {
		$Op = '^';
	}
	
	// establish a pattern for length
	if (is_null($length)) {
		$Lp = '(.*)$';
	} else {
		if (!isset($strlen)) {
			$strlen = strlen(utf8_decode($string));
		}
		
		// another trivial case
		if ($offset > $strlen) {
			return '';
		}
		
		if ($length > 0) {
			$length = min($strlen - $offset, $length);
			
			$Lx = (int)($length / 65535);
			$Ly = $length % 65535;
			
			// negative length requires a captured group
			// of length characters
			if ($Lx) {
				$Lp = '(?:.{65535}){' . $Lx . '}';
			}
			
			$Lp = '(' . $Lp . '.{' . $Ly . '})';
		} elseif ($length < 0) {
			if ($length < ($offset - $strlen)) {
				return '';
			}
			
			$Lx = (int)((-$length) / 65535);
			$Ly = (-$length)%65535;
			
			// negative length requires ... capture everything
			// except a group of  -length characters
			// anchored at the tail-end of the string
			if ($Lx) {
				$Lp = '(?:.{65535}){' . $Lx . '}';
			}
			
			$Lp = '(.*)(?:' . $Lp . '.{' . $Ly . '})$';
		}
	}
	
	if (!preg_match( '#' . $Op . $Lp . '#us', $string, $match)) {
		return '';
	}
	
	return $match[1];
	
}



function utf8_strrpos($string, $needle, $offset = NULL) {
    if (is_null($offset)) {
        $data = explode($needle, $string);
        
        if (count($data) > 1) {
            array_pop($data);
           
		    $string = join($needle, $data);
            
			return utf8_strlen($string);
        }
       
	    return false;
    } else {
        if (!is_int($offset)) {
            trigger_error('utf8_strrpos expects parameter 3 to be long', E_USER_WARNING);
           
		    return false;
        }
        
        $string = utf8_substr($string, $offset);
        
        if (false !== ($position = utf8_strrpos($string, $needle))) {
            return $position + $offset;
        }
        
        return false;
    }
}




class Image {
    private $file;
    private $image;
    private $info;
		
	public function __construct($file) {
		if (file_exists($file)) {
			$this->file = $file;

			$info = getimagesize($file);

			$this->info = array(
            	'width'  => $info[0],
            	'height' => $info[1],
            	'bits'   => $info['bits'],
            	'mime'   => $info['mime']
        	);
        	
        	$this->image = $this->create($file);
    	} else {
      		exit('Error: Could not load image ' . $file . '!');
    	}
	}
		
	private function create($image) {
		$mime = $this->info['mime'];
		
		if ($mime == 'image/gif') {
			return imagecreatefromgif($image);
		} elseif ($mime == 'image/png') {
			return imagecreatefrompng($image);
		} elseif ($mime == 'image/jpeg') {
			return imagecreatefromjpeg($image);
		}
    }	
	
public function save($file, $quality = 100) {
$info = pathinfo($file);

$extension = $info['extension'];
if (strcasecmp($extension,'jpeg')==0 || strcasecmp($extension,'jpg')==0) {
imagejpeg($this->image, $file, $quality);
}
if (strcasecmp($extension,'png')==0) {
imagepng($this->image, $file, 0);
}
if (strcasecmp($extension,'gif')==0) {
imagegif($this->image, $file);
}



//if (strcmp($extension,'jpeg') || strcmp($extension,'jpg')) {
//imagejpeg($this->image, $file, $quality);
//die("A");
//} elseif(strcmp($extension,'png')) {
//imagepng($this->image, $file, 0);
//die("B");
//} elseif(strcmp($extension,'gif')) {
//imagegif($this->image, $file);
//die("C");
//}




imagedestroy($this->image);
    }
	
	
    public function resize($width = 0, $height = 0) {
    	if (!$this->info['width'] || !$this->info['height']) {
			return;
		}

		$xpos = 0;
		$ypos = 0;

		$scale = min($width / $this->info['width'], $height / $this->info['height']);
		
		if ($scale == 1 && $this->info['mime'] != 'image/png') {
			return;
		}
		
		$new_width = (int)($this->info['width'] * $scale);
		$new_height = (int)($this->info['height'] * $scale);			
    	$xpos = (int)(($width - $new_width) / 2);
   		$ypos = (int)(($height - $new_height) / 2);
        		        
       	$image_old = $this->image;
        $this->image = imagecreatetruecolor($width, $height);
			
		if (isset($this->info['mime']) && $this->info['mime'] == 'image/png') {		
			imagealphablending($this->image, false);
			imagesavealpha($this->image, true);
			$background = imagecolorallocatealpha($this->image, 255, 255, 255, 127);
			imagecolortransparent($this->image, $background);
		} else {
			$background = imagecolorallocate($this->image, 255, 255, 255);
		}
		
		imagefilledrectangle($this->image, 0, 0, $width, $height, $background);
	
        imagecopyresampled($this->image, $image_old, $xpos, $ypos, 0, 0, $new_width, $new_height, $this->info['width'], $this->info['height']);
        imagedestroy($image_old);
           
        $this->info['width']  = $width;
        $this->info['height'] = $height;
    }
    
    public function watermark($file, $position = 'center') {
    
	    //In this function we will force fully the watermark image. In Previous function this is compare with image then creat the watermark image.
		 //Deepak Giri
		//$watermark = $this->create($file);
	    $watermark = imagecreatefrompng($file);
        $watermark_width  = imagesx($watermark);
        $watermark_height = imagesy($watermark);


        switch($position) {
            case 'topleft':
                $watermark_pos_x = 0;
                $watermark_pos_y = 0;
                break;
            case 'topright':
                $watermark_pos_x = $this->info['width'] - $watermark_width;
                $watermark_pos_y = 0;
                break;
            case 'bottomleft':
                $watermark_pos_x = 0;
                $watermark_pos_y = $this->info['height'] - $watermark_height;
                break;
            case 'bottomright':
                $watermark_pos_x = $this->info['width'] - $watermark_width;
                $watermark_pos_y = $this->info['height'] - $watermark_height;
                break;
         case 'center':
            $watermark_pos_x = ($this->info['width']- $watermark_width)/2;
            $watermark_pos_y = ($this->info['height']- $watermark_height)/2;
            break;
        }
       
        imagecopy($this->image, $watermark, $watermark_pos_x, $watermark_pos_y, 0, 0, $watermark_width, $watermark_height);
       
        imagedestroy($watermark);
    }
    
    public function crop($top_x, $top_y, $bottom_x, $bottom_y) {
        $image_old = $this->image;
        $this->image = imagecreatetruecolor($bottom_x - $top_x, $bottom_y - $top_y);
        
        imagecopy($this->image, $image_old, 0, 0, $top_x, $top_y, $this->info['width'], $this->info['height']);
        imagedestroy($image_old);
        
        $this->info['width'] = $bottom_x - $top_x;
        $this->info['height'] = $bottom_y - $top_y;
    }
    
    public function rotate($degree, $color = 'FFFFFF') {
		$rgb = $this->html2rgb($color);
		
        $this->image = imagerotate($this->image, $degree, imagecolorallocate($this->image, $rgb[0], $rgb[1], $rgb[2]));
        
		$this->info['width'] = imagesx($this->image);
		$this->info['height'] = imagesy($this->image);
    }
	    
    private function filter($filter) {
        imagefilter($this->image, $filter);
    }
            
    private function text($text, $x = 0, $y = 0, $size = 5, $color = '000000') {
		$rgb = $this->html2rgb($color);
        
		imagestring($this->image, $size, $x, $y, $text, imagecolorallocate($this->image, $rgb[0], $rgb[1], $rgb[2]));
    }
    
    private function merge($file, $x = 0, $y = 0, $opacity = 100) {
        $merge = $this->create($file);

        $merge_width = imagesx($image);
        $merge_height = imagesy($image);
		        
        imagecopymerge($this->image, $merge, $x, $y, 0, 0, $merge_width, $merge_height, $opacity);
    }
			
	private function html2rgb($color) {
		if ($color[0] == '#') {
			$color = substr($color, 1);
		}
		
		if (strlen($color) == 6) {
			list($r, $g, $b) = array($color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5]);   
		} elseif (strlen($color) == 3) {
			list($r, $g, $b) = array($color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2]);    
		} else {
			return false;
		}
		
		$r = hexdec($r); 
		$g = hexdec($g); 
		$b = hexdec($b);    
		
		return array($r, $g, $b);
	}	
}





function insert_tool_image($arr){
global $root;
$filename=$arr['filename'];
$watermark=$arr['watermark'];

if($filename) $filename=str_replace(HTTPRO.$_SERVER['HTTP_HOST']."/",'',$filename);
$width=$arr['width'];
$height=$arr['height'];

$DIR_IMAGE=$_SERVER['DOCUMENT_ROOT'].'/';
if (!file_exists($DIR_IMAGE . $filename) || !is_file($DIR_IMAGE . $filename)) {
return;
}
$info = pathinfo($filename);
$extension = $info['extension'];
$old_image = $filename;

$fne=str_replace('{','',utf8_substr($filename, 0, utf8_strrpos($filename, '.')));
$fne=str_replace('}','',$fne);

$new_image = 'dataimage/' . $fne . '-' . $width . 'x' . $height . '.' . $extension;
		if (!file_exists($DIR_IMAGE . $new_image) || (filemtime($DIR_IMAGE . $old_image) > filemtime($DIR_IMAGE . $new_image))) {
			$path = '';
			
			$directories = explode('/', dirname(str_replace('../', '', $new_image)));
			
			foreach ($directories as $directory) {
				$path = $path . '/' . $directory;
				
				if (!file_exists($DIR_IMAGE . $path)) {
					@mkdir($DIR_IMAGE . $path, 0777);
				}		
			}
			
			$image = new Image($DIR_IMAGE . $old_image);
			

			
			$image->resize($width, $height);
			$image->save($DIR_IMAGE . $new_image);
			
			
			

			// ADD Code  Deepak Giri
			if ($width > 0 and $height > 0 and $watermark > 0) {
            $image = new Image($DIR_IMAGE . $new_image);
            $image->watermark($DIR_IMAGE . 'watermark.png');
			$image->save($DIR_IMAGE . $new_image);
			}
			// ADD Code  Deepak Giri
			
		}
return $root."/".$new_image;
}

function tyfuc($obj){
global $root;
if($obj){
$o="<img src='".$root."/images/ok_16x16.gif'>";
}else{
$o="<img src='".$root."/images/delete_16x16.gif'>";
}
return $o;
}
function insert_make_duty($arr){
global $root;
$username=$arr['username'];
$i=0;
$x='<table class="mytable" width="100%" border="0" cellspacing="10" cellpadding="10"><tr>';

$handle=fopen("duty.csv","r");
while($data=fgetcsv($handle,10000,",")){
$data[0]=iconv('GB2312', 'UTF-8//IGNORE',$data[0]);
$data[1]=iconv('GB2312', 'UTF-8//IGNORE',$data[1]);
$data[2]=iconv('GB2312', 'UTF-8//IGNORE',$data[2]);
$data[3]=iconv('GB2312', 'UTF-8//IGNORE',$data[3]);
$data[4]=iconv('GB2312', 'UTF-8//IGNORE',$data[4]);
$data[5]=iconv('GB2312', 'UTF-8//IGNORE',$data[5]);
$data[6]=iconv('GB2312', 'UTF-8//IGNORE',$data[6]);
$data[7]=iconv('GB2312', 'UTF-8//IGNORE',$data[7]);
$data[8]=iconv('GB2312', 'UTF-8//IGNORE',$data[8]);
$data[9]=iconv('GB2312', 'UTF-8//IGNORE',$data[9]);
$data[10]=iconv('GB2312', 'UTF-8//IGNORE',$data[10]);
$data[11]=iconv('GB2312', 'UTF-8//IGNORE',$data[11]);
$data[12]=iconv('GB2312', 'UTF-8//IGNORE',$data[12]);
$data[13]=iconv('GB2312', 'UTF-8//IGNORE',$data[13]);
$data[14]=iconv('GB2312', 'UTF-8//IGNORE',$data[14]);


if($i==0){
$x=$x."<td>".$data[1]."</td>";
$x=$x."<td>".$data[2]."</td>";
$x=$x."<td>".$data[3]."</td>";
$x=$x."<td>".$data[4]."</td>";
$x=$x."<td>".$data[5]."</td>";
$x=$x."<td>".$data[6]."</td>";
$x=$x."<td>".$data[7]."</td>";
$x=$x."<td>".$data[8]."</td>";
$x=$x."<td>".$data[9]."</td>";
$x=$x."<td>".$data[10]."</td>";
$x=$x."<td>".$data[11]."</td>";
$x=$x."<td>".$data[12]."</td>";
$x=$x."<td>".$data[13]."</td>";
$x=$x."<td>".$data[14]."</td>";
$x=$x."</tr>";
$x=$x."<tr>";
}else{

if($username==$data[0]){
$x=$x."<td>".tyfuc($data[1])."</td>";
$x=$x."<td>".tyfuc($data[2])."</td>";
$x=$x."<td>".tyfuc($data[3])."</td>";
$x=$x."<td>".tyfuc($data[4])."</td>";
$x=$x."<td>".tyfuc($data[5])."</td>";
$x=$x."<td>".tyfuc($data[6])."</td>";
$x=$x."<td>".tyfuc($data[7])."</td>";
$x=$x."<td>".tyfuc($data[8])."</td>";
$x=$x."<td>".tyfuc($data[9])."</td>";
$x=$x."<td>".tyfuc($data[10])."</td>";
$x=$x."<td>".tyfuc($data[11])."</td>";
$x=$x."<td>".tyfuc($data[12])."</td>";
$x=$x."<td>".tyfuc($data[13])."</td>";
$x=$x."<td>".tyfuc($data[14])."</td>";
}
}
$i++;
}
$x=$x."</tr></table>";
return $x;
}





function insert_tool_cutimg($arr){
global $root;
$rpath=$source_path=$arr['filename'];
$target_width=$arr['width'];
$target_height=$arr['height'];
$watermark=$arr['watermark'];
$source_path=str_replace(HTTPRO.$_SERVER['HTTP_HOST']."/",'',$source_path);
if(!file_exists($source_path)) return $rpath;
$exp=explode(".",$source_path);
$extd=end($exp);
$fne=str_replace('{','',$exp[0]);
$fne=str_replace('}','',$fne);
$new_file="dataimage/".$fne."-".$target_width."x".$target_height."-cut.".$extd;
$DIR_IMAGE=$_SERVER['DOCUMENT_ROOT'].'/';
if (!file_exists($new_file) || (filemtime($source_path) > filemtime($new_file))) {
$layer = \PHPImageWorkshop\ImageWorkshop::initFromPath($source_path);
$source_width=$layer->getWidth();
$source_height=$layer->getHeight();
$source_ratio = $source_height / $source_width;  //0.6666666
$target_ratio = $target_height / $target_width;  //1.0


if($target_width>$source_width || $target_height>$source_height){
// Get a squared layer
$layer->cropMaximumInPixel(0, 0, "MM");
// Resize the squared layer with the largest side of the expected thumb
$layer->resizeInPixel($target_width>$source_width?$source_width:$target_width, $target_height>$source_height?$source_height:$target_height,true);
// Crop the layer to get the expected dimensions
$layer->cropInPixel($target_width, $target_height, 0, 0, 'MM');
}else{
// 源图过高
if ($source_ratio > $target_ratio)
{
$layer->resizeInPixel($target_width, $target_width*$source_ratio);
}
// 源图过宽
elseif ($source_ratio < $target_ratio)
{
$layer->resizeInPixel($target_height*$source_width/$source_height, $target_height);
}else{
$layer->resizeInPixel($target_width, $target_height);
}
$layer->cropInPixel($target_width, $target_height, 0, 0, 'MM');
}





$dirPath = dirname(str_replace('../', '', $new_file));
$filename = basename($new_file);
$createFolders = true;
$backgroundColor = null; // transparent, only for PNG (otherwise it will be white if set null)
$imageQuality = 90; // useless for GIF, usefull for PNG and JPEG (0 to 100%)
$layer->save($dirPath, $filename, $createFolders, $backgroundColor, $imageQuality);
}			
return $root."/".$new_file;
}







//function insert_tool_cutimg($arr){
//
//global $root;
//$source_path=$arr['filename'];
//$target_width=$arr['width'];
//$target_height=$arr['height'];
//$watermark=$arr['watermark'];
//
//
//$source_path=str_replace(HTTPRO.$_SERVER['HTTP_HOST']."/",'',$source_path);
//$exp=explode(".",$source_path);
//
//$fne=str_replace('{','',$exp[0]);
//$fne=str_replace('}','',$fne);
//
//
//
//$new_file="dataimage/".$fne."-".$target_width."x".$target_height."-cut.".$exp[1];
//
//$DIR_IMAGE=$_SERVER['DOCUMENT_ROOT'].'/';
//if (!file_exists($new_file) || (filemtime($source_path) > filemtime($new_file))) {
//
//
//			$path = '';
//			
//			$directories = explode('/', dirname(str_replace('../', '', $new_file)));
//			
//			foreach ($directories as $directory) {
//				$path = $path . '/' . $directory;
//				
//				if (!file_exists($DIR_IMAGE . $path)) {
//					@mkdir($DIR_IMAGE . $path, 0777);
//				}		
//			}
//			
//			
//			
//
//$source_info = getimagesize($source_path);
//$source_width = $source_info[0];
//$source_height = $source_info[1];
//$source_mime = $source_info['mime'];
//$source_ratio = $source_height / $source_width;
//$target_ratio = $target_height / $target_width;
//
//// 源图过高
//if ($source_ratio > $target_ratio)
//{
//$cropped_width = $source_width;
//$cropped_height = $source_width * $target_ratio;
//$source_x = 0;
//$source_y = ($source_height - $cropped_height) / 2;
//}
//// 源图过宽
//elseif ($source_ratio < $target_ratio)
//{
//$cropped_width = $source_height / $target_ratio;
//$cropped_height = $source_height;
//$source_x = ($source_width - $cropped_width) / 2;
//$source_y = 0;
//}
//// 源图适中
//else
//{
//$cropped_width = $source_width;
//$cropped_height = $source_height;
//$source_x = 0;
//$source_y = 0;
//}
//
//switch ($source_mime)
//{
//case 'image/gif':
//$source_image = imagecreatefromgif($source_path);
//break;
//
//case 'image/jpeg':
//$source_image = imagecreatefromjpeg($source_path);
//break;
//
//case 'image/png':
//$source_image = imagecreatefrompng($source_path);
//break;
//
//default:
//return false;
//break;
//}
//
//$target_image = imagecreatetruecolor($target_width, $target_height);
//$cropped_image = imagecreatetruecolor($cropped_width, $cropped_height);
//
//if($source_mime!="image/jpeg"){
////2.上色 
//$color=imagecolorallocate($target_image,0,0,0); 
////3.设置透明 
//imagecolortransparent($target_image,$color); 
//// 裁剪
//}
//imagecopy($cropped_image, $source_image, 0, 0, $source_x, $source_y, $cropped_width, $cropped_height);
//// 缩放
//
//
//
//
//
//
//
//
//imagecopyresampled($target_image, $cropped_image, 0, 0, 0, 0, $target_width, $target_height, $cropped_width, $cropped_height);
//imagepng($target_image,'./'.$new_file);
//imagedestroy($target_image);
//}
//
//
//
//
//
//			// ADD Code  Deepak Giri
//			if ($target_width > 0 and $target_height > 0 and $watermark > 0) {
//            $image = new Image($DIR_IMAGE . $new_file);
//            $image->watermark($DIR_IMAGE . 'watermark.png');
//			$image->save($DIR_IMAGE . $new_file);
//			}
//			// ADD Code  Deepak Giri
//			
//			
//			
//			
//return $root."/".$new_file;
//}


?>