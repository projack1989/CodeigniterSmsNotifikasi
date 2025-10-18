<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mlaporan extends CI_Model{
	
	function __construct(){
        parent::__construct();
		//$this->dwh = $this->load->database('dwh', TRUE);
    }
	
	public function mlaporan_data_nasabah(){
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		$NO_REKENING = $this->input->post('NO_REKENING');
		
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
		$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
		$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
		$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
		$this->db->where("TMNS.S_NOREK",$NO_REKENING);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mlaporan_perubahan_data_nasabah(){
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		$NO_REKENING = $this->input->post('NO_REKENING');
		
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.N_NAMA_CABANG,
		TMNS.S_BRANCH,
		TMNS.N_NAMA_NASABAH,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_TANGGALINPUT,
		TMNS.S_USER_UPDATE,
		TMNS.S_TANGGAL_UPDATE,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
		$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
		$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
		$this->db->where("TMNS.S_NOREK",$NO_REKENING);
		$this->db->where("TMNS.N_STATUS",2);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mgetParameterLaporan(){
		$this->db->select ("*");
		$this->db->from("TM_PARAMETER_LAPORAN TMPL");
		$this->db->where("TMPL.N_STATUS",1);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mgetDetailParamLaporan($N_ID_PARAMETER){
		$query = $this->db->query("
		select * from TD_PARAMETER_LAPORAN where N_PARENT_PARAMETER='$N_ID_PARAMETER' AND N_STATUS ='1' ORDER BY N_ID_DETAIL ASC
		");
		return $query->result();
	}
}
?>