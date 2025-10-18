<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mmaster extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbuser = $this->load->database('dbuser', TRUE);
		$this->dbsw = $this->load->database('dbsw', TRUE);
		
		// create unique key http://www.fandratt.com/2013/01/cara-membuat-id-unik-secara-otomatis-di.html
		//determine the length 
		$length = '12';

		//generate a random id. Encrypt it and set it as $random
		$random = crypt(uniqid(rand(),1)); 

		//if you want to remove any slashes
		$random_no_slashes = strip_tags(stripslashes($random));

		//remove any . and or reversing the string
		$random_id = str_replace(".","",$random_no_slashes); 
		$random_final = strrev(str_replace("/","",$random_id));

		//take the first 10 characters from $random_final
		$random_use = substr($random_final,0,$length); 
		$this->globalRandomKey = $random_use;
		// end create unique key
		
    }
	public function cekHakAkses($getMenuName){
		$GROUP_NAME =$this->session->userdata('GROUP_NAME');
		//$getMenuName = $this->uri->uri_string();
		//$getIdMenuChild = $this->db->query("select ID_MENU_CHILD from TD_MENU_CHILD where URL_MENU = '$getMenuName'");	
		//print_r($getIdMenuChild);die;
		$query = $this->db->query("select ID_MENU_CHILD from TD_MENU_CHILD where URL_MENU = '$getMenuName'");	

		foreach ($query->result() as $row){
		   $ID_MENU_CHILD =  $row->ID_MENU_CHILD;
		   //print_r($ID_MENU_CHILD);die;
		}
		
		$cekAcl = $this->db->select('*')
		->from('TM_ACL TMA')
		->join('TD_MENU_CHILD TMD','TMD.ID_MENU_CHILD = TMA.ID_MENU_CHILD')
		->where('TMA.ID_MENU_CHILD',$ID_MENU_CHILD)
		->where("TMA.GROUP_NAME",$GROUP_NAME)
		->where("TMA.IS_ALLOW_ID_MENU_CHILD",1)
		->get();
		
		if ($cekAcl->num_rows() == 0){
			echo"Sory, Anda tidak berhak akses halaman ini";
			exit;
		}
	}
	
	public function mgetGroupUser(){
		$this->dbuser->select ("*");
		$this->dbuser->from("tbl_mst_Group");
		//$this->db->where("ISTATUS","1");
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function macl_dacon(){
		//$this->dbuser->select ("*1");
		//$this->dbuser->from("tbl_mst_Group");
		//$this->db->where_not_in("GROUP_NAME","DACON");
		
		//$query = $this->dbuser->query("select * from tbl_mst_Group where Group_IDX not in ('7','12','79')");
		$query = $this->dbuser->query("select * from tbl_mst_Group where Group_IDX in (SELECT N_Group_IDX FROM DB_SMS_NOTIFIKASI.dbo.TM_USER_GROUP WHERE N_STATUS='1')");
		//$query = $this->dbuser->query("select * from USERMASTER.dbo.tbl_mst_Group where Group_NAME in (SELECT S_Group_NAME FROM [10.20.81.132].DB_SMS_NOTIFIKASI.dbo.TM_USER_GROUP WHERE N_STATUS='1')");
		//$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mgetPilihanTransaksi(){
		$this->db->select ("*");
		$this->db->from("TS_JENISTRANSAKSI");
		$this->db->where("N_STATUS","1");
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mGetNominalTransaksi(){
		$this->db->select ("*");
		$this->db->from("TS_MINIMALNOMINAL");
		$this->db->where("N_STATUS","1");
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mtestJson3($obj){
	$contohJson = file_get_contents($obj);
	$substr8 = substr($contohJson,8,-1);
	$array = json_decode($substr8, true);
	print_r($array);die;
	$rows = array();                        
	
	foreach($array['data'] as $key => $value)                         
		$rows[] = "('" . $key . "', '" . $value . "')"; 

	$values = implode(",", $rows);
	
	}
	
	public function mcronReversal($obj){
	$his = gmdate("His", time()+60*60*7);
	$MILISECOND = round(microtime(true) * 1000);
	$USERKEY1 = substr($MILISECOND,0,4);
	$USERKEY = gmdate("YmdHis", time()+60*60*7);
	//$valid_Json ='[{"msisdn":"6285710103389","date":"2015-04-27 23:53:08","message":"0 TESTING iso megasyariah add bit 37 part 2","status":"gagal","oid":"4","operator":"ISAT","audit_number":"328372","reference_number":"000000328372"},{"msisdn":"6285710103389","date":"2015-04-27 00:06:34","message":"0 TESTING iso megasyariah add bit 37 part 3","status":"gagal","oid":"4","operator":"ISAT","audit_number":"955666","reference_number":"000000955666"}]';
	/*
	dibawah ini akan digunakan jika ambil data dari jsonnya si detik
	$contohJson = file_get_contents($obj);
	$substr8 = substr($contohJson,8,-1);
	$array = json_decode($substr8, true);
	*/
	$valid_Json = "C:\xampp\htdocs\anto\CI-SMS-Notifikasi\File-Json\20150427.json";
	$array = json_decode($valid_Json, true);
	
	print_r($array);die;
		foreach($array as $row){
			$status = $row['status'];
			$msisdn = $row['msisdn'];
			$audit_number = $row['audit_number']; // AS BIT11
			$reference_number = $row['reference_number']; // AS BIT37
			$createUSERKEY= $audit_number.$reference_number;
			$TRANSDATE= date('Ymd');
			$TRANSTIME= date('his');
			// jika status pengiriman SMS dari detik sukses maka langsung Exit saja prosesnya
			if($status =="sukses"){
				//echo"kondisi sukses";die;
				exit;
			// jika status pengiriman SMS dari detik gagal maka simpan ke table2 di bawah ini untuk proses Reversal
			}else{
				//echo"statusnya gagal";die;
				$cekDuplikasiData = $this->db->query("select * from TH_STATUS_SMS where N_MSISDN='$msisdn' AND S_BIT37='$reference_number' AND S_BIT11='$audit_number'");
				//print_r($cekDuplikasiData);die;
				if ($cekDuplikasiData->num_rows() > 0){
					exit;
				}else{
					//print_r($cekDuplikasiData);die;
					$data = array (
						//$age = $data['personal']['age'];
						'N_MSISDN'=>$row['msisdn'],
						'S_TANGGAL_KIRIM'=>$row['date'],
						'S_ISI_SMS'=>$row['message'],
						'S_STATUS'=>$row['status'],
						'S_OPERATOR'=>$row['operator'],
						'S_BIT11'=>$row['audit_number'],
						'S_BIT37'=>$row['reference_number'],
					);
					$this->db->insert('TH_STATUS_SMS',$data);
					
					// Ini untuk simpan ke DB Switching tabel temp_iso
					
					$insertToSw = $this->dbsw->query("
					INSERT INTO temp_iso (
						KD_PERUSAHAAN,
						KD_PRODUK,
						MESSSTAT,
						MESSTYPE,
						TRANSDATE,
						TRANSTIME,
						USERKEY,
						REK_DEBT,
						REK_CREDIT,
						BIT3,
						BIT4,
						BIT7,
						BIT11,
						BIT12,
						BIT13,
						BIT15,
						BIT18,
						BIT32,
						BIT37,
						BIT48,
						BIT49,
						BIT122,
						BIT123,
						BIT124,
						BIT42				
					)
					SELECT
						KD_PERUSAHAAN,
						KD_PRODUK,
						'1',
						'0420',
						'".$TRANSDATE."',
						'".$TRANSTIME."',
						'".$createUSERKEY."',
						REK_DEBT,
						REK_CREDIT,
						BIT3,
						BIT4,
						BIT7,
						BIT11,
						BIT12,
						BIT13,
						BIT15,
						BIT18,
						BIT32,
						BIT37,
						BIT48,
						BIT49,
						BIT122,
						BIT123,
						BIT124,
						BIT42
					FROM
						temp_iso
					WHERE
						BIT11 = '".$row['audit_number']."'
					AND BIT37 = '".$row['reference_number']."'
					AND USERKEY != '".$createUSERKEY."'
					");
					
					//print_r($insertToSw);die;
				}
			}
		}
	}
	
	// ditambahkan 2015-08-05
	public function msimpan_fraud($S_KETERANGAN){
		$S_USER_ID = $this->session->userdata('USER_ID');
		$S_BRANCHBSMI_ID = $this->session->userdata('BRANCHBSMI_ID');
		$S_Group_NAME = $this->session->userdata('GROUP_NAME');
		$uri1 = $this->uri->segment(1);
		$uri2 = $this->uri->segment(2);
		$gabungUri = $uri1.'/'.$uri2;
		$S_CREATED_ON = date('Ymd');
		$S_IP_ADRESS = $_SERVER['REMOTE_ADDR']; 
		
		$data = array(
			'S_IP_ADRESS'=>$S_IP_ADRESS,
			'S_USER_ID'=>$S_USER_ID,
			'S_Group_NAME'=>$S_Group_NAME,
			'S_BRANCHBSMI_ID'=>$S_BRANCHBSMI_ID,			
			'S_KETERANGAN'=> $S_KETERANGAN,
			'S_CREATED_ON'=> $S_CREATED_ON
			);
		$this->db->insert('TH_FRAUD',$data);	
	}

}
?>