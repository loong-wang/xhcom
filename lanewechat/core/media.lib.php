<?php
namespace LaneWeChat\Core;
/**
 * 多媒体的上传与下载 本接口将会被删除,请替换为source.lib.php
 * Created by Lane.
 * User: lane
 * Date: 14-8-11
 * Time: 上午9:51
 * E-mail: lixuan868686@163.com
 * WebSite: http://www.lanecn.com
 */
class Media{
    /**
     * 多媒体上传。上传图片、语音、视频等文件到微信服务器，上传后服务器会返回对应的media_id，公众号此后可根据该media_id来获取多媒体。
     * 上传的多媒体文件有格式和大小限制，如下：
     * 图片（image）: 1M，支持JPG格式
     * 语音（voice）：2M，播放长度不超过60s，支持AMR\MP3格式
     * 视频（video）：10MB，支持MP4格式
     * 缩略图（thumb）：64KB，支持JPG格式
     * 媒体文件在后台保存时间为3天，即3天后media_id失效。
     *
     * @param $filename，文件绝对路径
     * @param $type, 媒体文件类型，分别有图片（image）、语音（voice）、视频（video）和缩略图（thumb）
     * @return {"type":"TYPE","media_id":"MEDIA_ID","created_at":123456789}
     */
	 
public function json_encode_ex($value)
{
    if (version_compare(PHP_VERSION,'5.4.0','<'))
    {
        $str = json_encode($value);
        $str = preg_replace_callback(
                                    "#\\\u([0-9a-f]{4})#i",
                                    function($matchs)
                                    {
                                         return iconv('UCS-2BE', 'UTF-8', pack('H4', $matchs[1]));
                                    },
                                     $str
                                    );
        return $str;
    }
    else
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
}



    public static function upload($filename, $type){
        //获取ACCESS_TOKEN
        $accessToken = AccessToken::getAccessToken();
        $queryUrl = 'http://file.api.weixin.qq.com/cgi-bin/media/upload?access_token='.$accessToken.'&type='.$type;
        $data = array();
        $data['media'] = Curl::addFile($filename);
        return Curl::callWebServer($queryUrl, $data, 'POST', 1 , 0);
    }

    /**
     * 下载多媒体文件
     * @param $mediaId 多媒体ID
     * @return 头信息如下
     *
     * HTTP/1.1 200 OK
     * Connection: close
     * Content-Type: image/jpeg
     * Content-disposition: attachment; filename="MEDIA_ID.jpg"
     * Date: Sun, 06 Jan 2013 10:20:18 GMT
     * Cache-Control: no-cache, must-revalidate
     * Content-Length: 339721
     * curl -G "http://file.api.weixin.qq.com/cgi-bin/media/get?access_token=ACCESS_TOKEN&media_id=MEDIA_ID"
     */
	 
	     public static function download_tuwen($mediaId){
        //获取ACCESS_TOKEN
        $accessToken = AccessToken::getAccessToken();
        $queryUrl = 'https://api.weixin.qq.com/cgi-bin/material/get_material?access_token='.$accessToken;
        $data = array();
        $data['media_id'] = $mediaId;
        $data = json_encode($data);
        return Curl::callWebServer($queryUrl, $data, 'POST', 0);
    }
	
	
    public static function download($mediaId){
	
        //获取ACCESS_TOKEN
        $accessToken = AccessToken::getAccessToken();
        $queryUrl = 'http://file.api.weixin.qq.com/cgi-bin/media/get?access_token='.$accessToken.'&media_id='.$mediaId;
        return Curl::callWebServer($queryUrl, '', 'GET', 0);
    }



    public static function material_News($articles){
        $queryUrl = 'https://api.weixin.qq.com/cgi-bin/material/add_news?access_token='.AccessToken::getAccessToken();
        $queryAction = 'POST';
        foreach($articles as &$article){
            $article['author'] = urlencode($article['author']);
            $article['title'] = urlencode($article['title']);
            $article['content'] = urlencode($article['content']);
            $article['digest'] = urlencode($article['digest']);
        }
        $template = array();
        $template['articles'] = $articles;
        $template = json_encode($template);
        $template = urldecode($template);
        $result = Curl::callWebServer($queryUrl, $template, $queryAction);
        return $result;
    }
	
	
	    public static function material_News_update($articles){
        $queryUrl = 'https://api.weixin.qq.com/cgi-bin/material/update_news?access_token='.AccessToken::getAccessToken();
		$queryAction = 'POST';
		
		$articles['articles']['author'] = urlencode($articles['articles']['author']);
		$articles['articles']['title'] = urlencode($articles['articles']['title']);
		$articles['articles']['content'] = urlencode($articles['articles']['content']);
		$articles['articles']['digest'] = urlencode($articles['articles']['digest']);
		$articles = json_encode($articles);
		$articles = urldecode($articles);
		
        $result = Curl::callWebServer($queryUrl, $articles, $queryAction, 1 , 0);
        return $result;
    }
	
	
	
    public static function material_upload($filename, $type='image'){
        //获取ACCESS_TOKEN
        $accessToken = AccessToken::getAccessToken();
		if($type=='video'){
		//video
		}else{
		//other
		}
		
        $queryUrl = 'https://api.weixin.qq.com/cgi-bin/material/add_material?access_token='.AccessToken::getAccessToken();
        $data = array();
		$data['type'] =  $type;
        $data['media'] = Curl::addFile($filename);
//$result = Curl::callWebServer($queryUrl, $data, 'POST', 1 , 0);
		return Curl::callWebServer($queryUrl, $data, 'POST', 1 , 0);
    }
	
	
    public static function material_del($media_id){
        if(empty($media_id)) return false;
        $queryUrl = 'https://api.weixin.qq.com/cgi-bin/material/del_material?access_token='.AccessToken::getAccessToken();
        $data = array();
		$data = '{"media_id":"'.$media_id.'"}';
		return Curl::callWebServer($queryUrl, $data, 'POST', 1 , 0);
		
    }
	
	

}