<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mlaporan extends CI_Model{
	
	function __construct(){
        parent::__construct();
		//$this->dwh = $this->load->database('dwh', TRUE);
    }
	
	public function mlaporan_data_nasabah(){
		// Revisi berdasarkan meeting pagi-pagi 2015-06-24 untuk pencarian data nasabah tidak perlu dengan tanggal
		/*$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];*/
		
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		
		$NO_REKENING = $this->input->post('NO_REKENING');
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		$N_STATUS = array('1','5','12');
		// Jika KODE_CABANG dan NO_REKENING diisi
		if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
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
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			//$this->db->where("TMNS.N_STATUS !=",'1');
			$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
			$query = $this->db->get();
			return $query->result();
		// Jika NO_REKENING atau KODE_CABANG dikosongkan
		}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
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
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.N_STATUS !=",'1');
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$query = $this->db->get();
			return $query->result();
		// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan	
		}else{
			if(!empty($NO_REKENING)){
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
				//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
				//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
				//$this->db->where("TMNS.N_STATUS !=",'1');
				$query = $this->db->get();
				return $query->result();
			}else{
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
				//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
				//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
				//$this->db->where("TMNS.N_STATUS !=",'1');
				$query = $this->db->get();
				return $query->result();
			}
		}
		//die;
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
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		//$N_STATUS = array('1','2');
		$N_STATUS = array('6');
		// Jika KODE_CABANG dan NO_REKENING diisi
		if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
			$this->db->select ("
			TNS.S_TANGGALINPUT,
			TMNS.N_ID_NASABAH_SMS,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TMNS.S_USER_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TH_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
			$this->db->order_by("TMNS.S_NOREK");
			$query = $this->db->get();
			return $query->result();
		// Jika NO_REKENING atau KODE_CABANG dikosongkan
		}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
			$this->db->select ("
			TNS.S_TANGGALINPUT,
			TMNS.N_ID_NASABAH_SMS,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TMNS.S_USER_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TH_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
			$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$this->db->order_by("TMNS.S_NOREK");
			$query = $this->db->get();
			return $query->result();
		// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
		}else{
			if(!empty($NO_REKENING)){
				$this->db->select ("
				TNS.S_TANGGALINPUT,
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				
				TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TMNS.S_USER_UPDATE,
				TMNS.S_TANGGAL_UPDATE,
				TSJ.S_KETERANGAN");
				$this->db->from("TH_NASABAH_SMS TMNS");
				$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
				$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
				$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
				$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$this->db->order_by("TMNS.S_NOREK");
				$query = $this->db->get();
				return $query->result();
			}else{
				$this->db->select ("
				TNS.S_TANGGALINPUT,
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				
				TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TMNS.S_USER_UPDATE,
				TMNS.S_TANGGAL_UPDATE,
				TSJ.S_KETERANGAN");
				$this->db->from("TH_NASABAH_SMS TMNS");
				$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
				$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
				$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$this->db->order_by("TMNS.S_NOREK");
				$query = $this->db->get();
				return $query->result();
			}
		}
	}

	public function mLaporanPenutupanSmsNotifikasi(){
		/*
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		*/
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		
		$NO_REKENING = $this->input->post('NO_REKENING');
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		//print_r($NO_REKENING);die;
		// Jika KODE_CABANG dan NO_REKENING diisi
		if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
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
			TMNS.S_USER_UPDATE,
			TMNS.S_WAKTU_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TM_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGAL_UPDATE >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			//$this->db->where("TMNS.S_TANGGAL_UPDATE <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$this->db->where("TMNS.N_STATUS",12);
			$query = $this->db->get();
			return $query->result();
		// Jika NO_REKENING atau KODE_CABANG dikosongkan
		}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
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
			TMNS.S_USER_UPDATE,
			TMNS.S_WAKTU_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TM_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGAL_UPDATE >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			//$this->db->where("TMNS.S_TANGGAL_UPDATE <=",$getTglAkhir);  
			$this->db->where("TMNS.N_STATUS",12);
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$query = $this->db->get();
			return $query->result();
		// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
		}else{
			if(!empty($NO_REKENING)){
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
				TMNS.S_USER_UPDATE,
				TMNS.S_WAKTU_UPDATE,
				TMNS.S_TANGGAL_UPDATE,
				TSJ.S_KETERANGAN");
				$this->db->from("TM_NASABAH_SMS TMNS");
				$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
				//$this->db->where("TMNS.S_TANGGAL_UPDATE >=",$getTglAwal); 
				//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
				//$this->db->where("TMNS.S_TANGGAL_UPDATE <=",$getTglAkhir);  
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$this->db->where("TMNS.N_STATUS",12);
				$query = $this->db->get();
				return $query->result();
			}else{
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
				TMNS.S_USER_UPDATE,
				TMNS.S_WAKTU_UPDATE,
				TMNS.S_TANGGAL_UPDATE,
				TSJ.S_KETERANGAN");
				$this->db->from("TM_NASABAH_SMS TMNS");
				$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
				//$this->db->where("TMNS.S_TANGGAL_UPDATE >=",$getTglAwal); 
				//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
				//$this->db->where("TMNS.S_TANGGAL_UPDATE <=",$getTglAkhir);  
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$this->db->where("TMNS.N_STATUS",12);
				$query = $this->db->get();
				return $query->result();
			}
		}
		//die;
	}
	
	public function mlaporan_pengiriman_sms(){
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$getTglAwal1= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$getTglAkhir2= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		
		$NO_REKENING = $this->input->post('NO_REKENING');
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		$N_CHILD_PARAMETER = $this->input->post('N_CHILD_PARAMETER');
		
		//print_r($N_CHILD_PARAMETER);die;
		if($N_CHILD_PARAMETER == 1){
			//echo"satu";die;
			// Jika KODE_CABANG dan NO_REKENING diisi
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
				$this->db->select ("
				DISTINCT
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				TMNS.S_TANGGALINPUT,
				TSM.N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				//$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND ltrim(substring(TIO.bit48,13,13)) = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.KD_PERUSAHAAN =","D001"); 
				$this->db->where("TIO.KD_PRODUK <=","D001"); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
				//echo"disini";die;
				$this->db->select ("
				DISTINCT
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				TMNS.S_TANGGALINPUT,
				TSM.N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.KD_PERUSAHAAN =","D001"); 
				$this->db->where("TIO.KD_PRODUK <=","D001"); 
				$this->db->where("TIO.MESSSTAT !=",9); 
				$this->db->where("TIO.MESSTYPE !=",0430); 
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
			}else{
				if(!empty($NO_REKENING)){
					$this->db->select ("
					DISTINCT
					TMNS.N_ID_NASABAH_SMS,
					TMNS.N_NAMA_CABANG,
					TMNS.S_BRANCH,
					TMNS.N_NAMA_NASABAH,
					TMNS.N_NO_HP,
					TMNS.N_JENISTRANSAKSI,
					TMNS.S_TANGGALINPUT,
					TSM.N_NOMINALTRANSAKSI,
					TMNS.S_NOREK,
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}else{
					$this->db->select ("
					DISTINCT
					TMNS.N_ID_NASABAH_SMS,
					TMNS.N_NAMA_CABANG,
					TMNS.S_BRANCH,
					TMNS.N_NAMA_NASABAH,
					TMNS.N_NO_HP,
					TMNS.N_JENISTRANSAKSI,
					TMNS.S_TANGGALINPUT,
					TSM.N_NOMINALTRANSAKSI,
					TMNS.S_NOREK,
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}
			}
			//die;
		}else if($N_CHILD_PARAMETER == 2){
			//echo"gagal debet";
			// Jika KODE_CABANG dan NO_REKENING diisi
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN 51 THEN
					'Gagal Debet'
				END AS STATUS_PENGIRIMAN
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'3');
				$this->db->where("TIO.MESSTYPE",'0200');
				$this->db->where("TIO.BIT39 !=",'00');
				
				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
				//echo"dua";die;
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN 51 THEN
					'Gagal Debet'
				END AS STATUS_PENGIRIMAN
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.MESSTYPE",'0210');
				$this->db->where("TIO.BIT39 !=",'00');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
			}else{
				if(!empty($NO_REKENING)){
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN 51 THEN
						'Gagal Debet'
					END AS STATUS_PENGIRIMAN
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
				
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					
					$this->db->where("TIO.MESSSTAT",'5');
					$this->db->where("TIO.MESSTYPE",'0210');
					$this->db->where("TIO.BIT39 !=",'00');
					
					$query = $this->db->get();
					return $query->result();
				}else{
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN 51 THEN
						'Gagal Debet'
					END AS STATUS_PENGIRIMAN
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
				
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					
					$this->db->where("TIO.MESSSTAT",'5');
					$this->db->where("TIO.MESSTYPE",'0210');
					$this->db->where("TIO.BIT39 !=",'00');
					
					$query = $this->db->get();
					return $query->result();
				}
			}
			//die;
		// Cari sms yang berhasil dikirim
		}else if($N_CHILD_PARAMETER == 3){
			//echo"terkirim";die;
			// Jika KODE_CABANG dan NO_REKENING diisi
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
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
				TSJ.S_KETERANGAN,	
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.MESSTYPE",'0210');

				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
			}else{
				if(!empty($NO_REKENING)){
					//echo"tiga";die;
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					
					$this->db->where("TIO.MESSSTAT",'5');
					$this->db->where("TIO.BIT39",'00');
					$this->db->where("TIO.MESSTYPE",'0210');
					
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}else{
					//echo"tiga";die;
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					
					$this->db->where("TIO.MESSSTAT",'5');
					$this->db->where("TIO.BIT39",'00');
					$this->db->where("TIO.MESSTYPE",'0210');
					
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}
			}
		// Cari sms yang gagal dikirim
		}else if($N_CHILD_PARAMETER == 4){
			//echo"gagal kirim";
			// Jika KODE_CABANG dan NO_REKENING diisi
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				CASE TIO.BIT39
				WHEN 99 THEN
					'Gagal Kirim'
				END AS STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.MESSTYPE",'0210');

				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				CASE TIO.BIT39
				WHEN 99 THEN
					'Gagal Kirim'
				END AS STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
			}else{
				if(!empty($NO_REKENING)){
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					CASE TIO.BIT39
					WHEN 99 THEN
						'Gagal Kirim'
					END AS STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);  
					
					$this->db->where("TIO.MESSSTAT",'5');
					$this->db->where("TIO.BIT39",'99');
					$this->db->where("TIO.MESSTYPE",'0210');
					
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}else{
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					CASE TIO.BIT39
					WHEN 99 THEN
						'Gagal Kirim'
					END AS STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);  
					
					$this->db->where("TIO.MESSSTAT",'5');
					$this->db->where("TIO.BIT39",'99');
					$this->db->where("TIO.MESSTYPE",'0210');
					
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}
			}
		}else{
			// Cari SMS yang lagi diproses
			// Jika KODE_CABANG dan NO_REKENING diisi
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'4');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');

				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'4');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan
			}else{
				if(!empty($NO_REKENING)){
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
							
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					
					$this->db->where("TIO.MESSSTAT",'4');
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}else{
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
					TSJ.S_KETERANGAN,
					TIO.BIT39,
					TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
					TIO.TRANSDATE,
					TIO.BIT48,
					TIO.BIT97
					"
					);
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
							
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
					
					$this->db->where("TIO.MESSSTAT",'4');
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING1);
					$query = $this->db->get();
					return $query->result();
				}
			}
		}
		//die;
	}
	
	public function mlaporan_koreksi(){
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		//$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		$getTglAwal= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		//$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$getTglAkhir= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		
		$NO_REKENING = $this->input->post('NO_REKENING');
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		$N_PARAM_REVERSAL = $this->input->post('N_PARAM_REVERSAL');
		
		$MESSTYPE = array('0420','0430');
		$MESSSTAT = array('1','9','99');
		$BIT39 = array('00','99');
		
		//print_r($N_PARAM_REVERSAL);die;
		
		if($N_PARAM_REVERSAL == 1016){
			//echo"1016 / Sukses";
			// Jika KODE_CABANG dan NO_REKENING diisi
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
				$this->db->select ("
				TIO.MESSTYPE,
				TIO.BIT39,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN  '00' THEN 'SUKSES'
				ELSE 'GAGAL'
				END AS STATUSNYA,
				TIO.MESSSTAT,
				TIO.TRANSDATE as TANGGAL_KOREKSI,
				TIO.TRANSDATE as S_TANGGAL_KIRIM,
				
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
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
				$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
				$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				$this->db->where("TIO.KD_PRODUK",'D001');
				
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
				//echo"dua";die;
				$this->db->select ("
				TIO.MESSTYPE,
				TIO.BIT39,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN  '00' THEN 'SUKSES'
				ELSE 'GAGAL'
				END AS STATUSNYA,
				TIO.MESSSTAT,
				TIO.TRANSDATE as TANGGAL_KOREKSI,
				TIO.TRANSDATE as S_TANGGAL_KIRIM,
				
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
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				//$this->db->join("DB_SMS_NOTIFIKASI.dbo.TH_STATUS_SMS THS", 'THS.N_MSISDN = TMNS.N_NO_HP');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
				$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
				$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				$this->db->where("TIO.KD_PRODUK",'D001');
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan	
			}else{
				//echo"tiga";die;
				if(!empty($NO_REKENING)){
					$this->db->select ("
					TIO.MESSTYPE,
					TIO.BIT39,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN  '00' THEN 'SUKSES'
					ELSE 'GAGAL'
					END AS STATUSNYA,
					TIO.MESSSTAT,
					TIO.TRANSDATE as TANGGAL_KOREKSI,
					TIO.TRANSDATE as S_TANGGAL_KIRIM,
					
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
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
					$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
					$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					$this->db->where("TIO.KD_PRODUK",'D001');
					
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					
					$query = $this->db->get();
					return $query->result();
				}else{
					$this->db->select ("
					TIO.MESSTYPE,
					TIO.BIT39,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN  '00' THEN 'SUKSES'
					ELSE 'GAGAL'
					END AS STATUSNYA,
					TIO.MESSSTAT,
					TIO.TRANSDATE as TANGGAL_KOREKSI,
					TIO.TRANSDATE as S_TANGGAL_KIRIM,
					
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
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
					$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
					$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					$this->db->where("TIO.KD_PRODUK",'D001');
					
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING1);
					
					$query = $this->db->get();
					return $query->result();
				}
			}
		}else if($N_PARAM_REVERSAL == 1017){
			//echo"gagal reversal";
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
				$this->db->select ("
				TIO.MESSTYPE,
				TIO.BIT39,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN  '00' THEN 'SUKSES'
				ELSE 'GAGAL'
				END AS STATUSNYA,
				TIO.MESSSTAT,
				TIO.TRANSDATE as TANGGAL_KOREKSI,
				TIO.TRANSDATE as S_TANGGAL_KIRIM,
				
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
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
				$this->db->where("TIO.MESSTYPE",'0430');
				$this->db->where("TIO.MESSSTAT",'9');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				$this->db->where("TIO.KD_PRODUK",'D001');
				
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
				//echo"dua";die;
				$this->db->select ("
				TIO.MESSTYPE,
				TIO.BIT39,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN  '00' THEN 'SUKSES'
				ELSE 'GAGAL'
				END AS STATUSNYA,
				TIO.MESSSTAT,
				TIO.TRANSDATE as TANGGAL_KOREKSI,
				TIO.TRANSDATE as S_TANGGAL_KIRIM,
				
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
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				//$this->db->join("DB_SMS_NOTIFIKASI.dbo.TH_STATUS_SMS THS", 'THS.N_MSISDN = TMNS.N_NO_HP');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
				$this->db->where("TIO.MESSTYPE",'0430');
				$this->db->where("TIO.MESSSTAT",'9');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				$this->db->where("TIO.KD_PRODUK",'D001');
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan	
			}else{
				//echo"tiga";die;
				if(!empty($NO_REKENING)){
					$this->db->select ("
					TIO.MESSTYPE,
					TIO.BIT39,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN  '00' THEN 'SUKSES'
					ELSE 'GAGAL'
					END AS STATUSNYA,
					TIO.MESSSTAT,
					TIO.TRANSDATE as TANGGAL_KOREKSI,
					TIO.TRANSDATE as S_TANGGAL_KIRIM,
					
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
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
					$this->db->where("TIO.MESSTYPE",'0430');
					$this->db->where("TIO.MESSSTAT",'9');
					$this->db->where("TIO.BIT39",'99');
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					$this->db->where("TIO.KD_PRODUK",'D001');
					
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					
					$query = $this->db->get();
					return $query->result();
				}else{
					$this->db->select ("
					TIO.MESSTYPE,
					TIO.BIT39,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN  '00' THEN 'SUKSES'
					ELSE 'GAGAL'
					END AS STATUSNYA,
					TIO.MESSSTAT,
					TIO.TRANSDATE as TANGGAL_KOREKSI,
					TIO.TRANSDATE as S_TANGGAL_KIRIM,
					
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
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
					$this->db->where("TIO.MESSTYPE",'0430');
					$this->db->where("TIO.MESSSTAT",'9');
					$this->db->where("TIO.BIT39",'99');
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					$this->db->where("TIO.KD_PRODUK",'D001');
					
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING1);
					
					$query = $this->db->get();
					return $query->result();
				}
			}
		// jika 1018
		}else{
			//echo"1018 Sukses";
			if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
				$this->db->select ("
				TIO.MESSTYPE,
				TIO.BIT39,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN  '00' THEN 'SUKSES'
				ELSE 'GAGAL'
				END AS STATUSNYA,
				TIO.MESSSTAT,
				TIO.TRANSDATE as TANGGAL_KOREKSI,
				TIO.TRANSDATE as S_TANGGAL_KIRIM,
				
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
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
				$this->db->where("TIO.MESSTYPE",'0430');
				$this->db->where("TIO.MESSSTAT",'9');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				$this->db->where("TIO.KD_PRODUK",'D001');
				
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
			// Jika NO_REKENING atau KODE_CABANG dikosongkan
			}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
				//echo"dua";die;
				$this->db->select ("
				TIO.MESSTYPE,
				TIO.BIT39,
				TIO.BIT97,
				CASE TIO.BIT39
				WHEN  '00' THEN 'SUKSES'
				ELSE 'GAGAL'
				END AS STATUSNYA,
				TIO.MESSSTAT,
				TIO.TRANSDATE as TANGGAL_KOREKSI,
				TIO.TRANSDATE as S_TANGGAL_KIRIM,
				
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
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				//$this->db->join("DB_SMS_NOTIFIKASI.dbo.TH_STATUS_SMS THS", 'THS.N_MSISDN = TMNS.N_NO_HP');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
				$this->db->where("TIO.MESSTYPE",'0430');
				$this->db->where("TIO.MESSSTAT",'9');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				$this->db->where("TIO.KD_PRODUK",'D001');
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan	
			}else{
				//echo"tiga";die;
				if(!empty($NO_REKENING)){
					$this->db->select ("
					TIO.MESSTYPE,
					TIO.BIT39,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN  '00' THEN 'SUKSES'
					ELSE 'GAGAL'
					END AS STATUSNYA,
					TIO.MESSSTAT,
					TIO.TRANSDATE as TANGGAL_KOREKSI,
					TIO.TRANSDATE as S_TANGGAL_KIRIM,
					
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
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
					$this->db->where("TIO.MESSTYPE",'0430');
					$this->db->where("TIO.MESSSTAT",'9');
					$this->db->where("TIO.BIT39",'00');
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					$this->db->where("TIO.KD_PRODUK",'D001');
					
					//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
					
					$query = $this->db->get();
					return $query->result();
				}else{
					$this->db->select ("
					TIO.MESSTYPE,
					TIO.BIT39,
					TIO.BIT97,
					CASE TIO.BIT39
					WHEN  '00' THEN 'SUKSES'
					ELSE 'GAGAL'
					END AS STATUSNYA,
					TIO.MESSSTAT,
					TIO.TRANSDATE as TANGGAL_KOREKSI,
					TIO.TRANSDATE as S_TANGGAL_KIRIM,
					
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
					$this->db->from("DB_Switching.dbo.temp_iso TIO");
					
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
					$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
					
					$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
					$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
					$this->db->where("TIO.MESSTYPE",'0430');
					$this->db->where("TIO.MESSSTAT",'9');
					$this->db->where("TIO.BIT39",'00');
					$this->db->where("TIO.KD_PERUSAHAAN",'D001');
					$this->db->where("TIO.KD_PRODUK",'D001');
					
					$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
					//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING1);
					
					$query = $this->db->get();
					return $query->result();
				}
			}
		}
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
/*************************************************************** Start Report Excel *********************************************************************************************/
	public function mexcel_laporan_data_nasabah1($N_ID_PARAMETER,$NO_REKENING){
		
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING = "20000".$NO_REKENING;
		}
		
		$N_STATUS = array('1','5','12');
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
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING);
			//$this->db->where("TMNS.N_STATUS !=",'1');
			$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
			$query = $this->db->get();
			return $query->result();
	}
	
	public function mexcel_laporan_data_nasabah2($N_ID_PARAMETER,$KODE_CABANG){
		
		$N_STATUS = array('1','5','12');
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
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.N_STATUS !=",'1');
			//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
			$query = $this->db->get();
			return $query->result();
	}
	
	public function mexcel_laporan_data_nasabah3($N_ID_PARAMETER ,$KODE_CABANG,$NO_REKENING){
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING = "20000".$NO_REKENING;
		}
		
		$N_STATUS = array('1','5','12');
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
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING);
			//$this->db->where("TMNS.N_STATUS !=",'1');
			$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
			$query = $this->db->get();
			return $query->result();
	}
	
	public function mexcel_laporan_data_nasabah4($N_ID_PARAMETER){
		
		$N_STATUS = array('1','5','12');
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
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.N_STATUS !=",'1');
			$query = $this->db->get();
			return $query->result();
	}
	
	public function mexcel_laporan_pengiriman_sms1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$getTglAwal1= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		//$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$getTglAkhir2= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		if($N_CHILD_PARAMETER == 1){
			$this->db->select ("
				DISTINCT
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				TMNS.S_TANGGALINPUT,
				TSM.N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				//$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.KD_PERUSAHAAN =","D001"); 
				$this->db->where("TIO.KD_PRODUK <=","D001"); 
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			//die;
		}else if($N_CHILD_PARAMETER == 2){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97,
				CASE TIO.BIT39
					WHEN 51 THEN
						'Gagal Debet'
					END AS STATUS_PENGIRIMAN
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.MESSTYPE",'0210');
				$this->db->where("TIO.BIT39 !=",'00');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		}else if($N_CHILD_PARAMETER == 3){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		// Cari sms yang gagal dikirim
		}else if($N_CHILD_PARAMETER == 4){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				CASE TIO.BIT39
				WHEN 99 THEN
					'Gagal Kirim'
				END AS STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		}else{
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'4');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		}
		
	}
	
	public function mexcel_laporan_pengiriman_sms2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$NO_REKENING){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$getTglAwal1= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		//$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$getTglAkhir2= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		if($N_CHILD_PARAMETER == 1){
			$this->db->select ("
				DISTINCT
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				TMNS.S_TANGGALINPUT,
				TSM.N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				//$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
			//die;
		}else if($N_CHILD_PARAMETER == 2){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97,
				CASE TIO.BIT39
					WHEN 51 THEN
						'Gagal Debet'
					END AS STATUS_PENGIRIMAN
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
			
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.MESSTYPE",'0210');
				$this->db->where("TIO.BIT39 !=",'00');
				
				$query = $this->db->get();
				return $query->result();
		}else if($N_CHILD_PARAMETER == 3){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
		// Cari sms yang gagal dikirim
		}else if($N_CHILD_PARAMETER == 4){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				CASE TIO.BIT39
				WHEN 99 THEN
					'Gagal Kirim'
				END AS STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);  
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
		}else{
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'4');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				
				//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
		}
		
	}
	
	public function mexcel_laporan_pengiriman_sms3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$KODE_CABANG){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$getTglAwal1= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		//$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$getTglAkhir2= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		if($N_CHILD_PARAMETER == 1){
			$this->db->select ("
				DISTINCT
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				TMNS.S_TANGGALINPUT,
				TSM.N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
			//die;
		}else if($N_CHILD_PARAMETER == 2){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97,
				CASE TIO.BIT39
					WHEN 51 THEN
						'Gagal Debet'
					END AS STATUS_PENGIRIMAN
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
			
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.MESSTYPE",'0210');
				$this->db->where("TIO.BIT39 !=",'00');
				
				$query = $this->db->get();
				return $query->result();
		}else if($N_CHILD_PARAMETER == 3){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		// Cari sms yang gagal dikirim
		}else if($N_CHILD_PARAMETER == 4){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				CASE TIO.BIT39
				WHEN 99 THEN
					'Gagal Kirim'
				END AS STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);  
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.MESSTYPE",'0210');
				
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		}else{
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.MESSSTAT",'4');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');
				
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
				$query = $this->db->get();
				return $query->result();
		}
		
	}
	
	public function mexcel_laporan_pengiriman_sms4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$N_CHILD_PARAMETER,$KODE_CABANG,$NO_REKENING){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$getTglAwal1= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		//$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		$getTglAkhir2= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		if($N_CHILD_PARAMETER == 1){
			$this->db->select ("
				DISTINCT
				TMNS.N_ID_NASABAH_SMS,
				TMNS.N_NAMA_CABANG,
				TMNS.S_BRANCH,
				TMNS.N_NAMA_NASABAH,
				TMNS.N_NO_HP,
				TMNS.N_JENISTRANSAKSI,
				TMNS.S_TANGGALINPUT,
				TSM.N_NOMINALTRANSAKSI,
				TMNS.S_NOREK,
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				
				$this->db->where("TIO.KD_PERUSAHAAN =","D001"); 
				$this->db->where("TIO.KD_PRODUK <=","D001"); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				$query = $this->db->get();
				return $query->result();
			//die;
		}else if($N_CHILD_PARAMETER == 2){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97,
				CASE TIO.BIT39
					WHEN 51 THEN
						'Gagal Debet'
					END AS STATUS_PENGIRIMAN
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.MESSTYPE",'0210');
				$this->db->where("TIO.BIT39 !=",'00');
				
				$query = $this->db->get();
				return $query->result();
		}else if($N_CHILD_PARAMETER == 3){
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
				TSJ.S_KETERANGAN,	
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'00');
				$this->db->where("TIO.MESSTYPE",'0210');

				$query = $this->db->get();
				return $query->result();
		// Cari sms yang gagal dikirim
		}else if($N_CHILD_PARAMETER == 4){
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				CASE TIO.BIT39
				WHEN 99 THEN
					'Gagal Kirim'
				END AS STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39');
				
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2); 
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'5');
				$this->db->where("TIO.BIT39",'99');
				$this->db->where("TIO.MESSTYPE",'0210');

				$query = $this->db->get();
				return $query->result();
		}else{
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
				TSJ.S_KETERANGAN,
				TIO.BIT39,
				TMP.S_KETERANGAN as STATUS_PENGIRIMAN,
				TIO.TRANSDATE,
				TIO.BIT48,
				TIO.BIT97
				"
				);
				$this->db->from("DB_Switching.dbo.temp_iso TIO");
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS", 'TIO.REK_CREDIT = TMNS.S_NOREK AND TIO.BIT121= TMNS.N_ID_NASABAH_SMS');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
				
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI','left');
				$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_PARAMETER TMP", 'TMP.S_NILAI_PARAMETER = TIO.BIT39','left');
						
				$this->db->where("TIO.TRANSDATE >=",$getTglAwal1); 
				$this->db->where("TIO.TRANSDATE <=",$getTglAkhir2);
				$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
				$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
				
				$this->db->where("TIO.MESSSTAT",'4');
				$this->db->where("TIO.KD_PERUSAHAAN",'D001');

				$query = $this->db->get();
				return $query->result();
		}
		
	}
	
	public function mexcel_laporan_perubahan_data_nasabah1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$N_STATUS = array('6');
		//$N_STATUS = array('1','2');
		$this->db->select ("
			TNS.S_TANGGALINPUT,
			TMNS.N_ID_NASABAH_SMS,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TMNS.S_TANGGALINPUT,
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TMNS.S_USER_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TH_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
			$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$this->db->order_by("TMNS.S_NOREK");
			$query = $this->db->get();
			return $query->result();
		
	}
	
	public function mexcel_laporan_perubahan_data_nasabah2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		//$N_STATUS = array('1','2');
		$N_STATUS = array('6');
		$this->db->select ("
			TNS.S_TANGGALINPUT,
			TMNS.N_ID_NASABAH_SMS,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TMNS.S_TANGGALINPUT,
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TMNS.S_USER_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TH_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
			$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$this->db->order_by("TMNS.S_NOREK");
			$query = $this->db->get();
			return $query->result();
		
	}
	
	public function mexcel_laporan_perubahan_data_nasabah3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		//$N_STATUS = array('1','2');
		$N_STATUS = array('6');
		$this->db->select ("
			TNS.S_TANGGALINPUT,
			TMNS.N_ID_NASABAH_SMS,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TMNS.S_TANGGALINPUT,
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TMNS.S_USER_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TH_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
			$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
			//$this->db->where("TMNS.S_NOREK",$NO_REKENING);
			$this->db->order_by("TMNS.S_NOREK");
			$query = $this->db->get();
			return $query->result();
		
	}
	
	public function mexcel_laporan_perubahan_data_nasabah4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		//$N_STATUS = array('1','2');
		$N_STATUS = array('6');
		$this->db->select ("
			TNS.S_TANGGALINPUT,
			TMNS.N_ID_NASABAH_SMS,
			TMNS.N_NAMA_CABANG,
			TMNS.S_BRANCH,
			TMNS.N_NAMA_NASABAH,
			TMNS.N_NO_HP,
			TMNS.N_JENISTRANSAKSI,
			TMNS.S_TANGGALINPUT,
			TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
			TMNS.S_NOREK,
			TMNS.S_USER_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TH_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TM_NASABAH_SMS TNS", 'TNS.N_ID_NASABAH_SMS = TMNS.N_ID_NASABAH_SMS');
			$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where_in("TMNS.N_STATUS",$N_STATUS);
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$this->db->order_by("TMNS.S_NOREK");
			$query = $this->db->get();
			return $query->result();
		
	}
	
	//public function mexcel_laporan_penutupan_sms_notifikasi1($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
	public function mexcel_laporan_penutupan_sms_notifikasi1($N_ID_PARAMETER){
	/*
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
	*/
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
			TMNS.S_USER_UPDATE,
			TMNS.S_WAKTU_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TM_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$this->db->where("TMNS.N_STATUS",12);
			$query = $this->db->get();
			return $query->result();
	}
	
	//public function mexcel_laporan_penutupan_sms_notifikasi2($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
	public function mexcel_laporan_penutupan_sms_notifikasi2($N_ID_PARAMETER,$NO_REKENING){
		/*
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		*/
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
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
			TMNS.S_USER_UPDATE,
			TMNS.S_WAKTU_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TM_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$this->db->where("TMNS.N_STATUS",12);
			$query = $this->db->get();
			return $query->result();
	}
	
	//public function mexcel_laporan_penutupan_sms_notifikasi3($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
	public function mexcel_laporan_penutupan_sms_notifikasi3($N_ID_PARAMETER ,$KODE_CABANG){
		/*
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		*/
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
			TMNS.S_USER_UPDATE,
			TMNS.S_WAKTU_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TM_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->or_where("TMNS.S_NOREK","");
			$this->db->where("TMNS.N_STATUS",12);
			$query = $this->db->get();
			return $query->result();
	}
	
	//public function mexcel_laporan_penutupan_sms_notifikasi4($N_ID_PARAMETER ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
	public function mexcel_laporan_penutupan_sms_notifikasi4($N_ID_PARAMETER ,$KODE_CABANG,$NO_REKENING){
		/*
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		*/
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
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
			TMNS.S_USER_UPDATE,
			TMNS.S_WAKTU_UPDATE,
			TMNS.S_TANGGAL_UPDATE,
			TSJ.S_KETERANGAN");
			$this->db->from("TM_NASABAH_SMS TMNS");
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			//$this->db->where("TMNS.S_TANGGALINPUT >=",$getTglAwal); 
			//$this->db->where("TMNS.S_TANGGALINPUT <=",$getTglAkhir); 
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$this->db->where("TMNS.N_STATUS",12);
			$query = $this->db->get();
			return $query->result();
	}
	
	public function mexcel_laporan_koreksi1($N_PARAM_REVERSAL ,$TANGGAL_AWAL,$TANGGAL_AKHIR){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		//$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		$getTglAwal= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];

		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		//$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$getTglAkhir= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		$MESSTYPE = array('0420','0430');
		$MESSSTAT = array('1','9','99');
		$BIT39 = array('00','99');
		
		if($N_PARAM_REVERSAL == 1016){
			//echo"1016 Semua";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
			$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$query = $this->db->get();
			return $query->result();
		}else if($N_PARAM_REVERSAL == 1017){
			//echo"1017 Gagal";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'99');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			
			$query = $this->db->get();
			return $query->result();
		}else{
			//echo"1018 Sukses";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'00');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');

			$query = $this->db->get();
			return $query->result();
		}
		//die;
	}
	
	public function mexcel_laporan_koreksi2($N_PARAM_REVERSAL ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$NO_REKENING){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		//$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		$getTglAwal= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];

		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		//$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$getTglAkhir= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		$MESSTYPE = array('0420','0430');
		$MESSSTAT = array('1','9','99');
		$BIT39 = array('00','99');
		
		if($N_PARAM_REVERSAL == 1016){
			//echo"1016 semua";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
			$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			
			$query = $this->db->get();
			return $query->result();
		}else if($N_PARAM_REVERSAL == 1017){
			//echo"1017 Gagal";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'99');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$query = $this->db->get();
			return $query->result();
		}else{
			//echo"1018 Sukses";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'00');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$query = $this->db->get();
			return $query->result();
			
		}

	}
	
	public function mexcel_laporan_koreksi3($N_PARAM_REVERSAL ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		//$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		$getTglAwal= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];

		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		//$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$getTglAkhir= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		$MESSTYPE = array('0420','0430');
		$MESSSTAT = array('1','9','99');
		$BIT39 = array('00','99');
		
		if($N_PARAM_REVERSAL == 1016){
			//echo"1016 semua";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
			$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			
			$query = $this->db->get();
			return $query->result();
		}else if($N_PARAM_REVERSAL == 1017){
			//echo"1017 Gagal";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'99');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$query = $this->db->get();
			return $query->result();
		}else{
			//echo"1018 Sukses";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'00');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$query = $this->db->get();
			return $query->result();
			
		}
	}
	
	public function mexcel_laporan_koreksi4($N_PARAM_REVERSAL ,$TANGGAL_AWAL,$TANGGAL_AKHIR,$KODE_CABANG,$NO_REKENING){
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		//$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		$getTglAwal= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];

		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		//$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$getTglAkhir= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($NO_REKENING,0,5);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 10000){
			$NO_REKENING1 = "10000".$NO_REKENING;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$NO_REKENING1 = "20000".$NO_REKENING;
		}
		
		// START
		
		$MESSTYPE = array('0420','0430');
		$MESSSTAT = array('1','9','99');
		$BIT39 = array('00','99');
		
		if($N_PARAM_REVERSAL == 1016){
			//echo"1016 semua";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where_in("TIO.MESSTYPE",$MESSTYPE);
			$this->db->where_in("TIO.MESSSTAT",$MESSSTAT);
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			
			$query = $this->db->get();
			return $query->result();
		}else if($N_PARAM_REVERSAL == 1017){
			//echo"1017 Gagal";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'99');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$query = $this->db->get();
			return $query->result();
		}else{
			//echo"1018 Sukses";
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			TIO.BIT97,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			TIO.TRANSDATE as S_TANGGAL_KIRIM,
			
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.MESSSTAT",'9');
			$this->db->where("TIO.BIT39",'00');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
			$query = $this->db->get();
			return $query->result();
			
		}
		
		// END 
	}
	
	public function mlaporan_koreksiDumy(){
		$TANGGAL_AWAL = $this->input->post('TANGGAL_AWAL');
		$explodeTglAwal =  explode("-", $TANGGAL_AWAL);
		//$getTglAwal= $explodeTglAwal[2].'-'.$explodeTglAwal[1].'-'.$explodeTglAwal[0];
		$getTglAwal= $explodeTglAwal[2].$explodeTglAwal[1].$explodeTglAwal[0];
		
		$TANGGAL_AKHIR = $this->input->post('TANGGAL_AKHIR');
		$explodeTglAkhir =  explode("-", $TANGGAL_AKHIR);
		//$getTglAkhir= $explodeTglAkhir[2].'-'.$explodeTglAkhir[1].'-'.$explodeTglAkhir[0];
		$getTglAkhir= $explodeTglAkhir[2].$explodeTglAkhir[1].$explodeTglAkhir[0];
		
		$KODE_CABANG = $this->input->post('KODE_CABANG');
		$NO_REKENING = $this->input->post('NO_REKENING');
		
		// Jika KODE_CABANG dan NO_REKENING diisi
		if($KODE_CABANG != NULL AND $NO_REKENING != NULL){
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			THS.S_TANGGAL_KIRIM,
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
			
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TH_STATUS_SMS THS", 'THS.N_MSISDN = TMNS.N_NO_HP');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->where("TMNS.S_NOREK",$NO_REKENING);
			$query = $this->db->get();
			return $query->result();
		// Jika NO_REKENING atau KODE_CABANG dikosongkan
		}else if($KODE_CABANG == NULL AND $NO_REKENING == NULL){
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			THS.S_TANGGAL_KIRIM,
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
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TH_STATUS_SMS THS", 'THS.N_MSISDN = TMNS.N_NO_HP');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			//$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			//$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			$query = $this->db->get();
			return $query->result();
		// Jika Salah 1 KODE_CABANG dan NO_REKENING dikosongkan	
		}else{
			$this->db->select ("
			TIO.MESSTYPE,
			TIO.BIT39,
			CASE TIO.BIT39
			WHEN  '00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA,
			TIO.MESSSTAT,
			TIO.TRANSDATE as TANGGAL_KOREKSI,
			THS.S_TANGGAL_KIRIM,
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
			
			$this->db->from("DB_Switching.dbo.temp_iso TIO");
			
			$this->db->join("DB_SMS_NOTIFIKASI.dbo.TM_NASABAH_SMS TMNS ", 'TIO.BIT124 = TMNS.N_NO_HP');
			$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
			$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
			$this->db->join("TH_STATUS_SMS THS", 'THS.N_MSISDN = TMNS.N_NO_HP');
			
			$this->db->where("TIO.TRANSDATE >=",$getTglAwal); 
			$this->db->where("TIO.TRANSDATE <=",$getTglAkhir); 
			$this->db->where("TIO.MESSTYPE",'0430');
			$this->db->where("TIO.KD_PERUSAHAAN",'D001');
			$this->db->where("TIO.KD_PRODUK",'D001');
			
			$this->db->where("TMNS.S_BRANCH",$KODE_CABANG);
			$this->db->or_where("TMNS.S_NOREK",$NO_REKENING);
			
			$query = $this->db->get();
			return $query->result();
		}
		//die;
	}
	
/*************************************************************** Start Report Excel *********************************************************************************************/
}
?>