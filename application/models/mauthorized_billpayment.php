<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mauthorized_billpayment extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbautodebet = $this->load->database('dbautodebet', TRUE);
		$this->dbuser = $this->load->database('dbuser', TRUE);
    }
	
	public function mgetStatusNasabah(){
		$N_KODE_STATUS = array('1','5');
		$this->dbautodebet->SELECT("*");
		$this->dbautodebet->from("TM_STATUS_NASABAH TSN");
		$this->dbautodebet->where_in("N_KODE_STATUS",$N_KODE_STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_authorized(){
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TSM.S_KETERANGAN,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbautodebet->where("TNS.N_STSRECORD",$STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mproses_authorized_hapus(){
		$hapus = $this->input->post('hapus');		
		$S_IDPEL = $this->input->post('S_IDPEL');		
		$S_KODE_APP = $this->input->post('S_KODE_APP');		
		
		$N_STSRECORD = '6';
		$S_USERAUTH = $this->session->userdata('USER_ID');
		$S_TGLAUTH = date('Ymd');
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		
		$banyak		= count($hapus);
		for($i=0; $i<$banyak; $i++){
			$data = array (
					'N_STSRECORD' => $N_STSRECORD,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				$this->dbautodebet->where('N_IDX_KODE_APP',$hapus[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
		}
	}

	public function mproses_authorized_input(){
		$hapus = $this->input->post('hapus');		
		$S_IDPEL = $this->input->post('S_IDPEL');		
		$S_KODE_APP = $this->input->post('S_KODE_APP');		
		
		$N_STSRECORD = '2';
		$S_USERAUTH = $this->session->userdata('USER_ID');
		$S_TGLAUTH = date('Ymd');
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		
		$banyak		= count($hapus);
		for($i=0; $i<$banyak; $i++){
			$data = array (
					'N_STSRECORD' => $N_STSRECORD,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				$this->dbautodebet->where('N_IDX_KODE_APP',$hapus[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
		}
	}
	
	public function mgetCabang(){
		$this->dbuser->SELECT("*");
		$this->dbuser->from("tbl_mst_branchbsmi tmb");
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mload_cabang($BRANCHBSMI_IDX){
		$this->dbuser->SELECT("BRANCHBSMI_NAME");
		$this->dbuser->from("tbl_mst_branchbsmi");
		$this->dbuser->where("BRANCHBSMI_ID",$BRANCHBSMI_IDX);
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mload_cabang2($BRANCHBSMI_IDX){
		$this->dbuser->SELECT("BRANCHBSMI_NAME");
		$this->dbuser->from("tbl_mst_branchbsmi");
		$this->dbuser->where("BRANCHBSMI_ID",$BRANCHBSMI_IDX);
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mdata_report_cabang(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];

		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_TGLPROSES >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TTT.S_TGLPROSES <=",$PERIODE_INPUTAN_AKHIR2);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_report_inputan(){
		$STATUS = array('1','5');
		//$STATUS = array('1','2','3','4');
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TSM.S_KETERANGAN,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbautodebet->where_in("TNS.N_STSRECORD",$STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdownload_report_cabang($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		//$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		//$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		//$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_TGLPROSES >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TTT.S_TGLPROSES <=",$PERIODE_INPUTAN_AKHIR2);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdownload_report_inputan($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		$STATUS = array('1','5');
		//$STATUS = array('1','2','3','4');
		//$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		//$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		//$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TSM.S_KETERANGAN,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbautodebet->where_in("TNS.N_STSRECORD",$STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_report_nasabah(){
		$arrayN_STSRECORD = array('1','5','6');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TSM.S_KETERANGAN,
		PA.NAMA_APP,
		TMB.BRANCHBSMI_NAME
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("[USERMASTER].[dbo].[tbl_mst_branchbsmi] TMB","TMB.BRANCHBSMI_ID = TNS.S_CABANG");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where_not_in('N_STSRECORD', $arrayN_STSRECORD);
		$this->dbautodebet->where("TNS.S_IDPEL",$ID_PELANGGAN);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mpdf_report_nasabah($N_IDX_KODE_APP){
		$arrayN_STSRECORD = array('1','5','6');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TSM.S_KETERANGAN,
		PA.NAMA_APP,
		TMB.BRANCHBSMI_NAME
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("[USERMASTER].[dbo].[tbl_mst_branchbsmi] TMB","TMB.BRANCHBSMI_ID = TNS.S_CABANG");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where_not_in('N_STSRECORD', $arrayN_STSRECORD);
		$this->dbautodebet->where("TNS.N_IDX_KODE_APP",$N_IDX_KODE_APP);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_gagal_debet(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');

		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_RESPONSECODE",'99');
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdownload_report_gagal_debet($BRANCHBSMI_IDX){

		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_RESPONSECODE",'99');
		$query = $this->dbautodebet->get();
		return $query->result();
	}
}
?>