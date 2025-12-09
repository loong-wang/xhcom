<?php
namespace LaneWeChat\Core;
/**
 * 用户管理 类
 * Created by Lane.
 * Author: lane
 * Date: 13-12-31
 * Time: 上午10:48
 * Mail: lixuan868686@163.com
 * Website: http://www.lanecn.com
 */
class CountManage{

    //-----------------------------组--------------管-------------理----------------------

    /**
     * @descrpition 创建分组
     * @param $groupName 组名 UTF-8
     * @return JSON {"group": {"id": 107,"name": "test"}}
     */
	 
	 

    public static function getUserCumulate($begin_date='',$end_date=''){
        //获取ACCESS_TOKEN
        $begin_date   = empty($begin_date)?date("Y")."-".date("m")."-".(date("d")-7):$begin_date;
        $end_date   = empty($end_date)?date("Y")."-".date("m")."-".(date("d")-1):$end_date;
        $accessToken = AccessToken::getAccessToken();
        $queryUrl = 'https://api.weixin.qq.com/datacube/getusercumulate?access_token='.$accessToken;
		
		$data = '{ 
    "begin_date": "'.$begin_date.'", 
    "end_date": "'.$end_date.'"
}';
      

        return Curl::callWebServer($queryUrl, $data, 'POST');
    }




    public static function getSummary($begin_date='',$end_date=''){
        //获取ACCESS_TOKEN
        $begin_date   = empty($begin_date)?date("Y")."-".date("m")."-".(date("d")-7):$begin_date;
        $end_date   = empty($end_date)?date("Y")."-".date("m")."-".(date("d")-1):$end_date;
        $accessToken = AccessToken::getAccessToken();
        $queryUrl = 'https://api.weixin.qq.com/datacube/getusersummary?access_token='.$accessToken;
		
		$data = '{ 
    "begin_date": "'.$begin_date.'", 
    "end_date": "'.$end_date.'"
}';
      

        return Curl::callWebServer($queryUrl, $data, 'POST');
    }

}