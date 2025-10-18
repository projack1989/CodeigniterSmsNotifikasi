<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mbillpayment extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbautodebet = $this->load->database('dbautodebet', TRUE);
		$this->dwh = $this->load->database('dwh', TRUE);
    }
	
	public function mGetBiller(){
		$this->dbautodebet->SELECT("ta.S_KODE_APP,ta.N_STATUS,ta.S_USERUPDATE,ta.S_LASTUPDATE,pa.Nama_App");
		$this->dbautodebet->from("TS_APP ta");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] pa","pa.kode_app = ta.S_KODE_APP");
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mcari_detail_nasabah($encodeNO_REK_PENDEBETAN){
		$decodeNO_REK_PENDEBETAN = $this->enc->defog($encodeNO_REK_PENDEBETAN);
		$query = $this->dwh->query("
		SELECT top 1
			a.acctno,
			a.BRANCH,
			a.CIFNO AS cif,
			b.CFEADC AS type_hp,
			b.cfeadd AS no_hp,
			b.CFCIF#, rtrim(c.CFNA1)+ rtrim(c.CFNA1A)AS nama,
			rtrim(d.CFNA2)+ ' ' + rtrim(d.CFNA3)+ ' ' + rtrim(d.CFNA4)+ ' ' + rtrim(d.CFNA5)AS alamat,
			c.CFBIRD AS TanggalLahir,
			c.cfmotn AS ibu_kandung,
			e.JDNAME as NamaCabang
		FROM
			DDMAST a
		LEFT JOIN CFCONN b ON a.CIFNO = b.CFCIF#
		AND b.CFEADC = 'HP'
		LEFT JOIN CfMAST c ON a.CIFNO = c.CFCIF#
		LEFT JOIN CFADDR d ON a.CIFNO = d.CFCIF#
		AND d.CFASEQ = 1
		LEFT JOIN JHDATA e ON a.BRANCH = e.JDBR
		WHERE
			a.ACCTNO = '$decodeNO_REK_PENDEBETAN'
		");
		return $query->result();
	}
	
	public function msimpan_pendaftaran(){
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[0].$explodeTANGGAL_DEBET[1];
		$N_STSRECORD = '1';
		$S_TGLINPUT = date('Ymd');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');
		$S_WAKTUINPUT = gmdate("His", time()+60*60*7);
		
		//$banyak		= count($BILLER);
		//for($i=0; $i<$banyak; $i++){
			$data = array (
				'S_IDPEL' => $ID_PELANGGAN,
				'S_KODE_APP' => $BILLER,
				'S_NOREK' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $NAMA_NASABAH,
				'S_NEXTPROCESSDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_USERINPUT' => $S_USERINPUT,
				'S_TGLINPUT' => $S_TGLINPUT,
				'S_WAKTUINPUT' => $S_WAKTUINPUT,
				'S_CABANG' => $S_CABANG,
			);
			//print_r($data);die;
			$this->dbautodebet->insert('TM_NASABAH',$data);
		//}
	}
	
	public function mproses_edit_billpayment(){
		$arrayN_STSRECORD = array('5','6');
		$S_IDPEL = $this->input->post('S_IDPEL');
		$BILLER = $this->input->post('BILLER');
		$this->dbautodebet->select('*');
		$this->dbautodebet->from('TM_NASABAH');
		$this->dbautodebet->where('S_IDPEL',$S_IDPEL);
		$this->dbautodebet->where('S_KODE_APP',$BILLER);
		$this->dbautodebet->where_not_in('N_STSRECORD', $arrayN_STSRECORD);
		$query = $this->dbautodebet->get();
		//print_r($query);die;
		return $query->result();		
	}
	
	public function msimpan_edit_billpayment(){
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$ID_PELANGGAN_AWAL = $this->input->post('ID_PELANGGAN_AWAL');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[0].$explodeTANGGAL_DEBET[1];
		$N_STSRECORD = '2';
		$S_TGLINPUT = date('Y-m-d h:i:s');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		//print_r($BILLER );die;
		$data = array (
				'S_IDPEL' => $ID_PELANGGAN,
				//'S_KODE_APP' => $BILLER,
				'S_NOREK' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $NAMA_NASABAH,
				'S_NEXTPROCESSDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'N_STSRECORD' => '3',
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			//print_r($data);die;
			$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN_AWAL);
			$this->dbautodebet->where('S_KODE_APP',$BILLER);
			$this->dbautodebet->update('TM_NASABAH',$data);
	}
	
	public function mproses_hapus_billpayment(){
		$arrayN_STSRECORD = array('5','6');
		$S_IDPEL = $this->input->post('S_IDPEL');
		$BILLER = $this->input->post('BILLER');
		$this->dbautodebet->select('*');
		$this->dbautodebet->from('TM_NASABAH');
		$this->dbautodebet->where('S_IDPEL',$S_IDPEL);
		$this->dbautodebet->where('S_KODE_APP',$BILLER);
		$this->dbautodebet->where_not_in('N_STSRECORD', $arrayN_STSRECORD);
		$query = $this->dbautodebet->get();
		return $query->result();		
	}
	
	public function msimpan_hapus_billpayment(){
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$ID_PELANGGAN_AWAL = $this->input->post('ID_PELANGGAN_AWAL');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		$S_KETERANGAN = $this->input->post('S_KETERANGAN');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[0].$explodeTANGGAL_DEBET[1];
		$N_STSRECORD = '5';
		$S_TGLINPUT = date('Y-m-d h:i:s');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		
		$this->dbautodebet->trans_begin();
		
		$data = array (
				'S_IDPEL' => $ID_PELANGGAN,
				'S_NOREK' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $NAMA_NASABAH,
				'S_NEXTPROCESSDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'N_STSRECORD' => '5',
				'S_KETERANGAN' => $S_KETERANGAN,
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN_AWAL);
			$this->dbautodebet->where('S_KODE_APP',$BILLER);
			$this->dbautodebet->update('TM_NASABAH',$data);
			
		//$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN_AWAL);
		//$this->dbautodebet->where('S_KODE_APP',$BILLER);
		//$this->dbautodebet->delete('TM_NASABAH'); 
		
		if ($this->dbautodebet->trans_status() === FALSE){
			$this->dbautodebet->trans_rollback();
		}else{
			$this->dbautodebet->trans_commit();
		}

	}
	
}
?>