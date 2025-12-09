<?php

/*********************/
/*                   */
/*  Version : 5.1.0  */
/*  Author  : RM     */
/*  Comment : 071223 */
/*                   */
/*********************/

class dbclass
{

	var $username;
	var $password;
	var $database;
	var $hostname;
	var $link;
	var $result;

	function dbclass( $username, $password, $database, $hostname = "localhost", $mysql_error )
	{
		$this->username = $username;
		$this->password = $password;
		$this->database = $database;
		$this->hostname = $hostname;
		$this->mysql_error = $mysql_error;
	}
	function test( )
	{
		return "ok";
	}
	function connect( )
	{
		if ( !( $this->link = mysql_connect( $this->hostname, $this->username, $this->password ) ) )
		{
			exit( "Sorry,can not connect to database" );
		}
		return $this->link;
	}

	function select( )
	{
		mysql_select_db( $this->database, $this->link );
	}

	function db_error( )
	{
		mysql_error( );
	}

	function query( $sql )
	{
		if ( $this->result = mysql_query( $sql, $this->link ) )
		{
			return $this->result;
		}
		if ( $this->mysql_error == 1 )
		{
			//echo "SQL语句错误： <font color=red>".$sql."</font> <BR><BR>错误信息： ".mysql_error( );
		}
		return false;
	}

	function getarray( $result )
	{
		return @mysql_fetch_array( $result );
	}

	function getfirst( $sql )
	{
		return mysql_fetch_array( @$this->query( $sql ) );
	}

	function getcount( $sql )
	{
		return mysql_num_rows( @$this->query( $sql ) );
	}

	function update( $sql )
	{
		return $this->query( $sql );
	}

	function update_list( $table, $record, $condition, $list, $noescape = 1 )
	{
		if ( $noescape == 1 )
		{
			$record = array_map( "mysql_real_escape_string", $record );
		}
		$str = "";
		$list_ = explode( "|", $list );
		foreach ( $list_ as $l => $m )
		{
			$list__[$m] = $l;
		}
		foreach ( $record as $k => $v )
		{
			if ( $list__[$k] != "" )
			{
				$str .= "`".$k."`='{$v}',";
			}
		}
		$str = substr( $str, 0, -1 );
		$sql = "UPDATE ".$table." SET {$str} WHERE {$condition}";
		return $this->query( $sql );
	}

	function insert( $sql )
	{
		$this->query( $sql );
		return mysql_insert_id( );
	}

	function insert_list( $table, $record, $list, $noescape = 1 )
	{
		if ( $noescape == 1 )
		{
			$record = array_map( "mysql_real_escape_string", $record );
		}
		$str1 = "";
		$str2 = "";
		$list_ = explode( "|", $list );
		foreach ( $list_ as $l => $m )
		{
			$list__[$m] = $l;
		}
		foreach ( $record as $k => $v )
		{
		
			
			if ( $list__[$k] != "" ){
				$str1 .= "`".$k."`,";
				$str2 .= "'".$v."',";
			}
		}
		$str1 = "(".substr( $str1, 0, -1 ).")";
		$str2 = "(".substr( $str2, 0, -1 ).")";
		$sql = "insert into ".$table." {$str1} values {$str2}";
		
		return $this->query( $sql );
	}

	function getid( )
	{
		return mysql_insert_id( );
	}

	function del( $sql )
	{
		return $this->query( $sql );
	}

//以下是静态化方法


}
global $db_username, $db_password, $db_database, $db_hostname, $mysql_error;
$db = new dbclass( $db_username, $db_password, $db_database, $db_hostname, $mysql_error );
$db->connect( );
$db->select( );
$serverVersion = str_replace( ".", "", mysql_get_server_info( ) );
$serverVersion = substr( intval( $serverVersion ), 0, 4 );
$db->query( "set NAMES 'UTF8'" );
//if ( $utf8 == 1 && 4100 <= $serverVersion )
//{
//	$db->query( "set NAMES 'UTF8'" );
//}
include_once(__DIR__."/addslashes.php");
?>
