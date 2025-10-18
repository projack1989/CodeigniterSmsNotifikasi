<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Motorisasi extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbsw = $this->load->database('dbsw', TRUE);
		$this->dbuser = $this->load->database('dbuser', TRUE);
    }
	
	public function mParameterOtorisasi(){
		$ID = array(1,2);
		$this->db->select ("*");
		$this->db->from("TM_PARAMETER");
		$this->db->where_in("N_ID_PARAMETER",$ID);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mList_otorisasi(){
		$BRANCHBSMI_ID = $this->session->userdata('BRANCHBSMI_ID');
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		// Get All user pada BRANCHBSMI_ID yang sama
		/*
		$this->dbuser->select("tmu.USER_ID");
		$this->dbuser->from("[USERMASTER].[dbo].[tbl_mst_user] tmu");
		$this->dbuser->where("BRANCHBSMI_ID",$BRANCHBSMI_ID);
		$getUsers = $this->dbuser->get();
		//$result = $getUsers->result();
		
		foreach($getUsers->result() as $list){
			$USER_ID = $list->USER_ID;
		}
		
		//$testArray = array($result);
		
		//print_r($USER_ID);die;
		*/
		// End here
		
		//print_r($N_ID_PARAMETER);die;
		
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		// Jika Production maka arahkan UserMaster pada Ip 10.1.1.15
		//$this->db->join("[10.1.1.15].[UserMaster].[dbo].[tbl_mst_user] tblmu", 'tblmu.user_id = TMNS.S_USERINPUT','left');
		$this->db->join("[UserMaster].[dbo].[tbl_mst_user] tblmu", 'tblmu.user_id = TMNS.S_USERINPUT','left');
		
		$this->db->where("TMNS.S_TANGGALINPUT >=","$getTglAwal"); 
		$this->db->where("TMNS.S_TANGGALINPUT <=","$getTglAkhir"); 
		$this->db->where("TMNS.N_STATUS","$N_ID_PARAMETER"); 
		$this->db->where("TMNS.N_JENIS_SMS",8); 
		//$this->db->where_in("TMNS.S_USERINPUT",$USER_ID); 
		$this->db->where("tblmu.BRANCHBSMI_ID",$BRANCHBSMI_ID); 
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mList_perubahan(){
		$BRANCHBSMI_ID = $this->session->userdata('BRANCHBSMI_ID');
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		//print_r($N_ID_PARAMETER);die;
		// NO HP (TMNS.N_NO_HP,) DIHILANGKAN AGAR TIDAK TERJADI DATA DOUBLE 
		$this->db->select ("
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_JENISTRANSAKSI,
		
		TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.S_TANGGAL_UPDATE >=","$getTglAwal"); 
		$this->db->where("TMNS.S_TANGGAL_UPDATE <=","$getTglAkhir"); 
		$this->db->where("TMNS.N_STATUS","$N_ID_PARAMETER"); 
		$this->db->where("TMNS.N_JENIS_SMS",8); 
		$this->db->join("[UserMaster].[dbo].[tbl_mst_user] tblmu", 'tblmu.user_id = TMNS.S_USERINPUT','left');
		$this->db->where("tblmu.BRANCHBSMI_ID",$BRANCHBSMI_ID); 
		//$this->db->where("TMNS.S_BRANCH",$BRANCHBSMI_ID); 
		$this->db->group_by("
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_JENISTRANSAKSI,
			
			TSM.S_ALIAS,
			TMNS.S_NOREK,
			TSJ.S_KETERANGAN
		"); 
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mdetail_perubahan($N_ID_NASABAH_SMS){

		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TH_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.N_ID_NASABAH_SMS",$N_ID_NASABAH_SMS); 
		$this->db->limit('1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function new_mdetail_perubahan($N_ID_NASABAH_SMS){
		// variabel N_ID_NASABAH_SMS isinya adalah NO REKENING terdaftar
		$cekRekening = $this->db->query("SELECT COUNT(*) AS JUMLAH FROM TM_NASABAH_SMS TMNS WHERE S_NOREK='$N_ID_NASABAH_SMS' AND N_STATUS not in ('5','12')");
		//return $N_NO_HP;
		foreach ($cekRekening->result() as $row){
		   $JUMLAH= $row->JUMLAH;
		}
		//print_r($JUMLAH);die;
		$N_STATUS = array('5');
		if ($JUMLAH == 1 ){
			$this->db->select ("
			TOP 1
			TMNS.N_ID_NASABAH_SMS,
			TMNS.S_HISTORY_ACTION_TIMESTAMP,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TNS.S_TANGGALINPUT,
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TSM.N_NOMINALTRANSAKSI,
			TSJ.S_KETERANGAN");
		}else{
			$this->db->select ("
			TOP 2
			TMNS.N_ID_NASABAH_SMS,
			TMNS.S_HISTORY_ACTION_TIMESTAMP,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TNS.S_TANGGALINPUT,
			TSM.S_ALIAS,
			TMNS.S_NOREK,
			TSM.N_NOMINALTRANSAKSI,
			TSJ.S_KETERANGAN");
		}
		$this->db->from("TH_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
		$this->db->where("TMNS.S_NOREK",$N_ID_NASABAH_SMS); 
		$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
		$this->db->order_by('S_HISTORY_ACTION_TIMESTAMP DESC');
		//$this->db->limit('1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function new_mdetail_perubahan20150701($N_ID_NASABAH_SMS){
		$cekRekening = $this->db->query("SELECT * FROM TM_NASABAH_SMS TMNS WHERE S_NOREK='$N_ID_NASABAH_SMS' AND N_STATUS in ('5','12')");
		foreach($cekRekening->result() as $row)
		{
			$N_NO_HP[] = $row->N_NO_HP; // add each user id to the array
		}
		//return $N_NO_HP;
		//print_r($array);die;
		$N_STATUS = array('5');
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS1,
		TMNS.S_HISTORY_ACTION_TIMESTAMP,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TH_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.S_NOREK",$N_ID_NASABAH_SMS); 
		$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
		if ($cekRekening->num_rows() > 0){
		$this->db->where_not_in("TMNS.N_NO_HP",$N_NO_HP);
		}
		$this->db->group_by("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.S_HISTORY_ACTION_TIMESTAMP,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN
		");
		//$this->db->limit('1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mdetail_perubahan2($N_ID_NASABAH_SMS){
		
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS1,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.N_ID_NASABAH_SMS",$N_ID_NASABAH_SMS); 
		
		$query = $this->db->get();
		return $query->result();
	}
	
	public function new_mdetail_perubahan2($N_ID_NASABAH_SMS){
		$N_STATUS = array('5');
		$this->db->select ("
		TMNS.N_JENISTRANSAKSI_UPDATE,
		TMNS.ID_NOMINALTRANSAKSI_UPDATE,
		TMNS.N_NO_HP_UPDATE,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TMNS.S_TANGGAL_UPDATE,
		TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		//$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI_UPDATE');
		//$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI_UPDATE');
		$this->db->where("TMNS.S_NOREK",$N_ID_NASABAH_SMS); 
		$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
		$this->db->group_by("
		TMNS.N_JENISTRANSAKSI_UPDATE,
		TMNS.ID_NOMINALTRANSAKSI_UPDATE,
		TMNS.N_NO_HP_UPDATE,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TMNS.S_TANGGAL_UPDATE,
		TSM.S_ALIAS,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN
		");
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mapprove_otorisasi_pendaftaran(){
		$proses = $this->input->post('proses');
		if ($proses == "approve_pendaftaran") {
			$N_STATUS = $this->input->post('N_STATUS');
			$N_ID_NASABAH_SMS = $this->input->post('N_ID_NASABAH_SMS');
			
			$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
			$S_TANGGALAUTH = date('Y-m-d');
			$S_USERAUTH = $this->session->userdata('USER_ID');
			for ($i=0; $i < count($N_ID_NASABAH_SMS) ; $i++) {
				//print_r($N_ID_NASABAH_SMS);die;
				// Jika pendaftaran ditolak
				if($N_STATUS[$i] == '5'){
					//echo"5";die;
					$data = array(
					'N_STATUS'=>$N_STATUS[$i],
					'S_TANGGALAUTH'=>$S_TANGGALAUTH,
					'S_WAKTUAUTH'=>$S_WAKTUAUTH,
					'S_USERAUTH'=>$S_USERAUTH
					);
					$this->db->where('N_ID_NASABAH_SMS', $N_ID_NASABAH_SMS[$i]);
					$this->db->update('TM_NASABAH_SMS', $data); 
					
					$data2 = array(
					'BIT39'=>'200'					
					);
					$this->db->where('N_ID_NASABAH_SMS', $N_ID_NASABAH_SMS[$i]);
					$this->db->update('TM_TEMP_ISO', $data2);
					
					$getData = $this->db->query("SELECT BIT11,BIT37 FROM TM_TEMP_ISO WHERE N_ID_NASABAH_SMS='$N_ID_NASABAH_SMS[$i]' ");
					//die;
					foreach($getData->result() as $row){
						$BIT11 = $row->BIT11;
						$BIT37 = $row->BIT37;
						//echo $BIT11;die;
						// update di DB_SWITCHING tabel temp_iso
						$updateData = $this->dbsw->query("update temp_iso set BIT39='200' where BIT11='$BIT11' and BIT37='$BIT37' and KD_PERUSAHAAN ='D001' ");
					}
					
				// Jika pendaftaran diterima
				}else{
					//echo"4";die;
					$data = array(
					'N_STATUS'=>$N_STATUS[$i],
					'S_TANGGALAUTH'=>$S_TANGGALAUTH,
					'S_WAKTUAUTH'=>$S_WAKTUAUTH,
					'S_USERAUTH'=>$S_USERAUTH
					);
					$this->db->where('N_ID_NASABAH_SMS', $N_ID_NASABAH_SMS[$i]);
					$this->db->update('TM_NASABAH_SMS', $data); 
					
					$data2 = array(
					'BIT39'=>'00'					
					);
					$this->db->where('N_ID_NASABAH_SMS', $N_ID_NASABAH_SMS[$i]);
					$this->db->update('TM_TEMP_ISO', $data2); 
					
					$getData = $this->db->query("SELECT BIT11,BIT37 FROM TM_TEMP_ISO WHERE N_ID_NASABAH_SMS='$N_ID_NASABAH_SMS[$i]' ");
					foreach($getData->result() as $row){
						$BIT11 = $row->BIT11;
						$BIT37 = $row->BIT37;
						//echo $BIT11;die;
						// update di DB_SWITCHING tabel temp_iso
						$updateData = $this->dbsw->query("update temp_iso set BIT39='00' where BIT11='$BIT11' and BIT37='$BIT37' and KD_PERUSAHAAN ='D001' ");
					}
				}
			}
		}
	}
	
	public function mapprove_otorisasi_perubahan(){
		$proses = $this->input->post('proses');
		if ($proses == "approve_pendaftaran") {
			$N_STATUS = $this->input->post('N_STATUS');
			$N_ID_NASABAH_SMS = $this->input->post('N_ID_NASABAH_SMS');
			
			$S_WAKTUAUTH_UPDATE = gmdate("His", time()+60*60*7);
			$S_TANGGALAUTH_UPDATE = date('Y-m-d');
			$S_USERAUTH_UPDATE = $this->session->userdata('USER_ID');
			
			$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
			$S_TANGGALAUTH = date('Y-m-d');
			$S_USERAUTH = $this->session->userdata('USER_ID');
			
			for ($i=0; $i < count($N_ID_NASABAH_SMS) ; $i++) {
				$data = array(
				'N_STATUS'=>$N_STATUS[$i],
				'S_TANGGALAUTH_UPDATE'=>$S_TANGGALAUTH_UPDATE,
				'S_WAKTUAUTH_UPDATE'=>$S_WAKTUAUTH_UPDATE,
				'S_USERAUTH_UPDATE'=>$S_USERAUTH_UPDATE,
				
				'S_TANGGALAUTH'=>$S_TANGGALAUTH,
				'S_WAKTUAUTH'=>$S_WAKTUAUTH,
				'S_USERAUTH'=>$S_USERAUTH
				);
				$this->db->where('N_ID_NASABAH_SMS', $N_ID_NASABAH_SMS[$i]);
				$this->db->update('TM_NASABAH_SMS', $data); 
			}
		}
	}
	
	public function msetujui_perubahan(){
		//$N_ID_NASABAH_SMS = $this->input->post('N_ID_NASABAH_SMS');
		$proses = $this->input->post('proses');
		$N_ID_NASABAH_SMS = $this->input->post('N_ID_NASABAH_SMS');
		$S_NOREK = $this->input->post('S_NOREK');
		
		$S_WAKTUAUTH_UPDATE = gmdate("His", time()+60*60*7);
		$S_TANGGALAUTH_UPDATE = date('Y-m-d');
		$S_USERAUTH_UPDATE = $this->session->userdata('USER_ID');
		
		$S_USER_UPDATE = $this->session->userdata('USER_ID');
		
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_WAKTU_UPDATE = gmdate("His", time()+60*60*7);
		$S_TANGGALAUTH = date('Y-m-d');
		$S_TANGGAL_UPDATE = date('Y-m-d');
		$S_USERAUTH = $this->session->userdata('USER_ID');
		
		$N_STATUS = array('5','12');
		
		$banyak		= count($N_ID_NASABAH_SMS);
		//print_r($N_ID_NASABAH_SMS);die;
		
		if($proses == "approve_otorisasi"){
			//echo"approve";die;
			for($i=0; $i<$banyak; $i++){
				$cekLastStatus = $this->db->query("SELECT TOP 1 * FROM TM_NASABAH_SMS WHERE N_ID_NASABAH_SMS='$N_ID_NASABAH_SMS[$i]'");
				
				foreach ($cekLastStatus->result() as $row){
				   $N_JENISTRANSAKSI_UPDATE =  $row->N_JENISTRANSAKSI_UPDATE;
				   $ID_NOMINALTRANSAKSI_UPDATE =  $row->ID_NOMINALTRANSAKSI_UPDATE;
				   $N_NO_HP_UPDATE =  $row->N_NO_HP_UPDATE;
				   
				}
				//print_r($N_NO_HP_UPDATE);die;
				$data = array(
					'N_STATUS'=>'6',
					'S_USER_UPDATE'=>$S_USER_UPDATE,
					'S_USERAUTH'=>$S_USERAUTH,
					'S_TANGGALAUTH'=>$S_TANGGALAUTH,
					'S_WAKTUAUTH'=>$S_WAKTUAUTH,
					'S_USERAUTH_UPDATE'=>$S_USERAUTH_UPDATE,
					'S_TANGGALAUTH_UPDATE'=>$S_TANGGALAUTH_UPDATE,
					'S_WAKTUAUTH'=>$S_WAKTUAUTH_UPDATE,
					'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI_UPDATE,
					'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI_UPDATE,
					'N_NO_HP'=>$N_NO_HP_UPDATE
					);
					//print_r($data);die;
					//$this->db->where('S_NOREK', $S_NOREK);
					$this->db->where('N_ID_NASABAH_SMS',$N_ID_NASABAH_SMS[$i]);
					$this->db->where_not_in('N_STATUS', $N_STATUS);
					$this->db->update('TM_NASABAH_SMS',$data); 
			}
		// Jika Otorisasi Direct
		}else{
			//echo"reject";die;			
			for($i=0; $i<$banyak; $i++){
				//print_r($N_NO_HP[$i]);die;
				//if(!empty($N_NO_HP[$i])){
				// untuk cek detail rekening terakhir pada TH_NASABAH_SMS
				$cekLastStatus = $this->db->query("SELECT TOP 1 * FROM TM_NASABAH_SMS WHERE N_ID_NASABAH_SMS='$N_ID_NASABAH_SMS[$i]'");
				//print_r($cekLastStatus);die;
				foreach ($cekLastStatus->result() as $row){
				   $N_JENISTRANSAKSI =  $row->N_JENISTRANSAKSI;
				   $ID_NOMINALTRANSAKSI =  $row->ID_NOMINALTRANSAKSI;
				   $N_NO_HP =  $row->N_NO_HP;
				   
				}
				//print_r($N_JENISTRANSAKSI_UPDATE);die;
					$data = array(
						'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI,
						'ID_NOMINALTRANSAKSI'=> $ID_NOMINALTRANSAKSI,
						'N_NO_HP'=> $N_NO_HP,
						//'ID_NOMINALTRANSAKSI_UPDATE'=> $ID_NOMINALTRANSAKSI,
						'S_WAKTU_UPDATE'=> $S_WAKTU_UPDATE,
						'S_TANGGAL_UPDATE'=> $S_TANGGAL_UPDATE,
						
						'S_USER_UPDATE'=> $S_USER_UPDATE,
						'N_STATUS'=> 7
					);
					//print_r($data);die;
					//$this->db->where('S_NOREK',$defogS_NOREK);
					$this->db->where('N_ID_NASABAH_SMS',$N_ID_NASABAH_SMS[$i]);
					//$this->db->where('N_NO_HP',$N_NO_HP[$i]);
					$this->db->update('TM_NASABAH_SMS',$data);
				//}
			}
			
			//print_r($N_NO_HP);die;
		}
	}
	
}
?>