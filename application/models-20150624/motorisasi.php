<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Motorisasi extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbsw = $this->load->database('dbsw', TRUE);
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
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		//print_r($N_ID_PARAMETER);die;
		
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
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.S_TANGGALINPUT >=","$getTglAwal"); 
		$this->db->where("TMNS.S_TANGGALINPUT <=","$getTglAkhir"); 
		$this->db->where("TMNS.N_STATUS","$N_ID_PARAMETER"); 
		$this->db->where("TMNS.N_JENIS_SMS",8); 
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mList_perubahan(){
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$N_ID_PARAMETER = $this->input->post('N_ID_PARAMETER');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		//print_r($N_ID_PARAMETER);die;
		
		$this->db->select ("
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
		$this->db->where("TMNS.S_TANGGAL_UPDATE >=","$getTglAwal"); 
		$this->db->where("TMNS.S_TANGGAL_UPDATE <=","$getTglAkhir"); 
		$this->db->where("TMNS.N_STATUS","$N_ID_PARAMETER"); 
		$this->db->where("TMNS.N_JENIS_SMS",8); 
		$this->db->group_by("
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

		$this->db->select ("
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
		$this->db->group_by("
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
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.N_ID_NASABAH_SMS",$N_ID_NASABAH_SMS); 
		$query = $this->db->get();
		return $query->result();
	}
	
	public function new_mdetail_perubahan2($N_ID_NASABAH_SMS){

		$this->db->select ("
		
		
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
		$this->db->where("TMNS.S_NOREK",$N_ID_NASABAH_SMS); 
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
		$S_NOREK = $this->input->post('S_NOREK');
		
		$S_WAKTUAUTH_UPDATE = gmdate("His", time()+60*60*7);
		$S_TANGGALAUTH_UPDATE = date('Y-m-d');
		$S_USERAUTH_UPDATE = $this->session->userdata('USER_ID');
		
		$S_USER_UPDATE = $this->session->userdata('USER_ID');
		
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_TANGGALAUTH = date('Y-m-d');
		$S_USERAUTH = $this->session->userdata('USER_ID');
		
		$data = array(
		'N_STATUS'=>'6',
		'S_USER_UPDATE'=>$S_USER_UPDATE,
		'S_USERAUTH'=>$S_USERAUTH,
		'S_TANGGALAUTH'=>$S_TANGGALAUTH,
		'S_WAKTUAUTH'=>$S_WAKTUAUTH,
		'S_USERAUTH_UPDATE'=>$S_USERAUTH_UPDATE,
		'S_TANGGALAUTH_UPDATE'=>$S_TANGGALAUTH_UPDATE,
		'S_WAKTUAUTH_UPDATE'=>$S_WAKTUAUTH_UPDATE,
		);
		
		$this->db->where('S_NOREK', $S_NOREK);
		$this->db->update('TM_NASABAH_SMS',$data); 
		
	}
	
}
?>