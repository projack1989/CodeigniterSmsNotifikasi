<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mpemeliharaan extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dwh = $this->load->database('dwh', TRUE);
		$this->dbsw = $this->load->database('dbsw', TRUE);
    }
	
	public function mhasil_pencarian($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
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
			a.ACCTNO = '$decodeACCTNO'
		");
		return $query->result();
	}
	
	
	public function getDetailAll($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$query = $this->dwh->query("
		SELECT
			a.acctno,
			a.CIFNO AS cif,
			b.CFEADC AS type_hp,
			b.cfeadd AS no_hp,
			b.CFCIF#, rtrim(c.CFNA1)+ rtrim(c.CFNA1A)AS nama,
			rtrim(d.CFNA2)+ ' ' + rtrim(d.CFNA3)+ ' ' + rtrim(d.CFNA4)+ ' ' + rtrim(d.CFNA5)AS alamat,
			c.CFBIRD AS TanggalLahir,
			c.cfmotn AS ibu_kandung
		FROM
			DDMAST a
		LEFT JOIN CFCONN b ON a.CIFNO = b.CFCIF#
		AND b.CFEADC = 'HP'
		LEFT JOIN CfMAST c ON a.CIFNO = c.CFCIF#
		LEFT JOIN CFADDR d ON a.CIFNO = d.CFCIF#
		AND d.CFASEQ = 1
		WHERE
			a.ACCTNO = '$decodeACCTNO'
		");
		return $query->result();
	}
	
	public function mgetSudahDidaftarkan($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$query = $this->db->query("
		SELECT  
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN
		FROM 
		TM_NASABAH_SMS TMNS 
		JOIN TS_MINIMALNOMINAL TSM ON TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI
		JOIN TS_JENISTRANSAKSI TSJ ON TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI
		WHERE
			S_NOREK = '$decodeACCTNO'
		");
		return $query->result();
	}
	
	public function mgetHpTerdaftar($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		/*
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$query = $this->db->query("
		SELECT  
		TMNS.N_NO_HP
		FROM 
		TM_NASABAH_SMS TMNS 
		JOIN TS_MINIMALNOMINAL TSM ON TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI
		WHERE
			S_NOREK = '$decodeACCTNO'
		");
		return $query->row_array();
		*/
		/*
		$this->db->select('TMNS.N_NO_HP');
		$this->db->from('TM_NASABAH_SMS TMNS ');
		$this->db->join('TS_MINIMALNOMINAL TSM', 'TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI');
		$this->db->where('S_NOREK', '$decodeACCTNO');
		*/
		$query = $this->db->where('S_NOREK', $decodeACCTNO)->get('TM_NASABAH_SMS');
		//$query = $this->db->get('table_name');
		$array = array();

		foreach($query->result() as $row)
		{
			$array[] = $row->N_NO_HP; // add each user id to the array
		}

		return $array;
		
	}
	
	/*public function mdaftarsmsnotifikasi2(){
	
		if (isset($_POST['N_DAFTAR'])) {
		
		$S_NOREK = $this->input->post("S_NOREK");
		$N_JENISTRANSAKSI = $this->input->post("N_JENISTRANSAKSI");
		$ID_NOMINALTRANSAKSI = $this->input->post("ID_NOMINALTRANSAKSI");
		$N_NO_HP = $this->input->post("N_NO_HP");
		$NamaCabang = $this->input->post("NamaCabang");
		$NAMA_NASABAH = $this->input->post("NAMA_NASABAH");
		//$S_TANGGALINPUT = date('Ymd');
		//$S_TANGGALINPUT = date('Y-m-d');

		$S_WAKTUINPUT = gmdate("His", time()+60*60*7);
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$S_BRANCH = $this->session->userdata('BRANCHBSMI_ID');
		$N_DAFTAR = $this->input->post("N_DAFTAR");
		$banyak		= count($N_DAFTAR);
		//print_r($N_DAFTAR);die;
			for($i=0; $i<$banyak; $i++){
				$data = array (
					'S_NOREK'=>$S_NOREK,
					'NamaCabang'=>$NamaCabang,
					'NAMA_NASABAH'=>$NAMA_NASABAH,
					'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI[$i],
					'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI[$i],
					'N_NO_HP'=>$N_DAFTAR[$i],
					//'S_TANGGALINPUT'=>$S_TANGGALINPUT,
					
					'S_WAKTUINPUT'=>$S_WAKTUINPUT,
					'S_USERINPUT'=>$S_USERINPUT,
					'S_BRANCH'=>$S_BRANCH,
					'N_DAFTAR'=>$N_DAFTAR[$i]
				);
				print_r($data);die;
				$this->db->insert('TM_NASABAH_SMS',$data);
			}
		}else{
			return false;
		}
	}*/
	
	public function mdaftarsmsnotifikasi(){
		//echo"simpan";die;
		$ACCTNO = $this->input->post("ACCTNO");
		$S_NOREK = $this->input->post("S_NOREK");
		$N_JENISTRANSAKSI = $this->input->post("N_JENISTRANSAKSI");
		$ID_NOMINALTRANSAKSI = $this->input->post("ID_NOMINALTRANSAKSI");
		//$ID_NOMINALTRANSAKSI2 = $this->input->post("ID_NOMINALTRANSAKSI");
		
		
		$N_NO_HP = $this->input->post("N_NO_HP");
		
		$NamaCabang = $this->input->post("NamaCabang");
		$NAMA_NASABAH = $this->input->post("NAMA_NASABAH");
		//$S_TANGGALINPUT = date('Y-m-d');

		$S_WAKTUINPUT = gmdate("His", time()+60*60*7);
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$S_BRANCH = $this->input->post("S_BRANCH");
		$N_STATUS = $this->input->post("N_STATUS");
		$N_DAFTAR = $this->input->post("N_DAFTAR");
		
		//$abc = "1 5000000";
		//print_r($N_NO_HP);die;
		
		
		// Variabel di bawah untuk disimpan ke DB Switching tabel temp_iso untuk welcoming sms
		$N_NO_HPiso = $this->input->post("N_NO_HP");
		$MILISECOND = round(microtime(true) * 1000);
		$his = gmdate("His", time()+60*60*7);
		$ymd = date('Ymd');
		//$substrN_NO_HP = $N_NO_HP;
		
		//$USERKEY = $his;
		//$USERKEY = date("Ymd").$his.$MILISECOND;
		$USERKEY = $this->input->post("USERKEY");
		//print_r($USERKEY);die;
		$KD_PERUSAHAAN = "D001";
		$KD_PRODUK = "D001";
		$MESSSTAT = "3";
		$MESSTYPE = "0200";
		
		$TRANSDATE = gmdate("Ymd", time()+60*60*7);
		$TRANSTIME = $his;
		// Kolom REK_DEBT = $S_NOREK;
		$BIT3 = 999001;
		$BIT4 = "000000000000";
		$BIT7 = date('md').gmdate("his", time()+60*60*7);
		
		// awalnya BI11 lebih dari 6 digit tapi atas saran ahmad diubah saja jadi 6 digit
		// 2015-04-22
		$BIT11 = gmdate("his", time()+60*60*7);
		//print_r($BIT11);die;
		$BIT12 = $his;
		$BIT13 = date("md");
		$BIT15 = date("md");
		$BIT18 = 6017;
		
		$BIT32 = 506;
		$BIT37 = substr($MILISECOND,0,12);
		//$BIT48 = "Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP:" .$N_NO_HP[0]." No.Rek: ".$S_NOREK[0]." Minimal Nominal Trx Rp 100.000";
		
		//print_r($BIT7);die;
		// end variabel untuk simpan ke temp_iso
		$banyak		= count($N_NO_HP);
			for($i=0; $i<$banyak; $i++){
				if($N_DAFTAR[$i] == 1){
					// Bagian ini untuk cek apakah digit pertama No Telp sudah Angka 6,
					// Format yang bisa dikirim SMS adalah No Telepon dengan digit pertama 62
					// contoh yang benar 6221968696, 628138085848
					// contoh yang salah 08138085848,021968696
					$cekNoTelp = substr($N_NO_HP[$i],0,1);
					if($cekNoTelp =='0'){
						$NoTelpValid = preg_replace('/0/','62',$N_NO_HP[$i],1);
					}else{
						$NoTelpValid = preg_replace('/6/','6',$N_NO_HP[$i],1);
					}
					if($ID_NOMINALTRANSAKSI[$i] =="1"){
						$nominal = "0.000";
					}else if($ID_NOMINALTRANSAKSI[$i] =="2"){
						$nominal = "100.000";
					}else if($ID_NOMINALTRANSAKSI[$i] =="3"){
						$nominal = "500.000";
					}else if($ID_NOMINALTRANSAKSI[$i] =="4"){
						$nominal = "1.000.000";
					}else if($ID_NOMINALTRANSAKSI[$i] =="5"){
						$nominal = "5.000.000";
					}else {
						$nominal = "10.000.000";
					}
					
					$data = array (
						'S_NOREK'=>$ACCTNO,
						'N_NAMA_CABANG'=>$NamaCabang,
						'N_NAMA_NASABAH'=>$NAMA_NASABAH,
						'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI[$i],
						//'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI[$i],
						'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI[$i],
						//$N_NO_HP = preg_replace('/\s+/','',$this->input->post("N_NO_HP"));
						//'N_NO_HP'=>preg_replace('/\s+/','',$N_NO_HP[$i]),
						'N_NO_HP'=>preg_replace('/\s+/','',$NoTelpValid),
						//'S_TANGGALINPUT'=>$S_TANGGALINPUT,
						
						'S_WAKTUINPUT'=>$S_WAKTUINPUT,
						'S_USERINPUT'=>$S_USERINPUT,
						'S_BRANCH'=>$S_BRANCH,
						'N_JENIS_SMS'=>8,
						'N_STATUS'=>1
					);
					//print_r($data);
					$this->db->insert('TM_NASABAH_SMS',$data);
					$lastN_ID_NASABAH_SMS = $this->db->insert_id();
					// start untuk handle varifikasi dulu baru kirim sms
					$TempIso = array(
						//'USERKEY'=>$USERKEY[$i],
						'USERKEY'=>date("Ymd").$his.round(microtime(true) * 1000),
						'N_ID_NASABAH_SMS'=>$lastN_ID_NASABAH_SMS,
						'KD_PERUSAHAAN'=>$KD_PERUSAHAAN,
						'KD_PRODUK'=>$KD_PRODUK,
						'MESSSTAT'=>$MESSSTAT,
						'MESSTYPE'=>$MESSTYPE,
						//'S_TANGGALINPUT'=>$S_TANGGALINPUT,
						
						'TRANSDATE'=>$TRANSDATE,
						'TRANSTIME'=>$TRANSTIME,
						'BIT3'=>$BIT3,
						'BIT4'=>$BIT4,
						'BIT7'=>$BIT7,
						
						'BIT11'=>$BIT11,
						'BIT12'=>$BIT12,
						'BIT13'=>$BIT13,
						'BIT15'=>$BIT15,
						'BIT18'=>$BIT18,
						
						'BIT32'=>$BIT32,
						'BIT37'=>$BIT37,
						'BIT39'=>"00",
						// format bit 48 => milisecond, no hp, isi sms
						'BIT48'=>$BIT37.preg_replace('/\s+/','',$NoTelpValid)." Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP:" .preg_replace('/\s+/','',$N_NO_HP[$i])." No.Rek: ".$ACCTNO." Minimal Nominal Trx Rp " .$nominal,
						'REK_DEBT'=>$ACCTNO,
						'REK_CREDIT'=>$ACCTNO,
						'BIT122'=>'1'
					);
					//print_r($insertTempIso);die;
					$this->db->insert('TM_TEMP_ISO',$TempIso);
					// end here
					
					$insertTempIso = array(
						//'USERKEY'=>$USERKEY[$i],
						'USERKEY'=>date("Ymd").$his.round(microtime(true) * 1000),
						'KD_PERUSAHAAN'=>$KD_PERUSAHAAN,
						'KD_PRODUK'=>$KD_PRODUK,
						'MESSSTAT'=>$MESSSTAT,
						'MESSTYPE'=>$MESSTYPE,
						//'S_TANGGALINPUT'=>$S_TANGGALINPUT,
						
						'TRANSDATE'=>$TRANSDATE,
						'TRANSTIME'=>$TRANSTIME,
						'BIT3'=>$BIT3,
						'BIT4'=>$BIT4,
						'BIT7'=>$BIT7,
						
						'BIT11'=>$BIT11,
						'BIT12'=>$BIT12,
						'BIT13'=>$BIT13,
						'BIT15'=>$BIT15,
						'BIT18'=>$BIT18,
						
						'BIT32'=>$BIT32,
						'BIT37'=>$BIT37,
						'BIT39'=>"00",
						// format bit 48 => milisecond, no hp, isi sms
						'BIT48'=>$BIT37.preg_replace('/\s+/','',$NoTelpValid)." Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP:" .preg_replace('/\s+/','',$N_NO_HP[$i])." No.Rek: ".$ACCTNO." Minimal Nominal Trx Rp " .$nominal,
						'REK_DEBT'=>$ACCTNO,
						'REK_CREDIT'=>$ACCTNO,
						'BIT122'=>'1'
					);
					//print_r($insertTempIso);die;
					$this->dbsw->insert('temp_iso',$insertTempIso);
				}
				/*}else{
					echo"simpan di luar if";die;
				}*/
			}
	}

	public function mdata_pemeliharaan(){
		//$this->db->select ("N_JENIS_SMS,S_NOREK,S_BRANCH,N_JENISTRANSAKSI,ID_NOMINALTRANSAKSI,N_NOMINALTRANSAKSI,N_NO_HP,S_USERINPUT,S_TANGGALINPUT,S_WAKTUINPUT,S_USERAUTH,S_TANGGALAUTH,S_WAKTUAUTH,N_DAFTAR");
		$this->db->select ("S_NOREK");
		$this->db->from("TM_NASABAH_SMS");
		$this->db->group_by("S_NOREK"); 
		$this->db->where("N_STATUS !=",12);
		$query = $this->db->get();
		return $query->result();
	}

	public function mdetail_rekening($S_NOREK){
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.S_NOREK",$S_NOREK);
		$query = $this->db->get();
		return $query->result();
	}	
	
	public function mubah_sms_notifikasi($N_ID_NASABAH_SMS){
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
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
	
	public function msimpan_perubahan_sms_notifikasi(){
		$N_ID_NASABAH_SMS = $this->input->post('N_ID_NASABAH_SMS'); 
		$defogN_ID_NASABAH_SMS = $this->enc->defog($N_ID_NASABAH_SMS);
		$N_NO_HP = $this->input->post('N_NO_HP'); 
		$defogN_NO_HP = $this->enc->defog($N_NO_HP);		
		$N_JENISTRANSAKSI = $this->input->post('N_JENISTRANSAKSI'); 
		$ID_NOMINALTRANSAKSI = $this->input->post('ID_NOMINALTRANSAKSI'); 
		$UBAH_NO_HP = $this->input->post('UBAH_NO_HP'); 
		
		$S_WAKTU_UPDATE = gmdate("His", time()+60*60*7);
		$S_TANGGAL_UPDATE = date('Y-m-d');
		$S_USER_UPDATE = $this->session->userdata('USER_ID');
		
		$data = array(
			'N_NO_HP'=>$UBAH_NO_HP,
			'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI,
			'ID_NOMINALTRANSAKSI'=> $ID_NOMINALTRANSAKSI,
			'S_WAKTU_UPDATE'=> $S_WAKTU_UPDATE,
			'S_TANGGAL_UPDATE'=> $S_TANGGAL_UPDATE,
			
			'S_USER_UPDATE'=> $S_USER_UPDATE,
			'N_STATUS'=> 2
		);
		$this->db->where('N_ID_NASABAH_SMS',$defogN_ID_NASABAH_SMS);
		$this->db->update('TM_NASABAH_SMS',$data);
		
	}
	
/*******************************************************************************************************************************/
	// mulai proes hapus layanan notifikasi
	public function mgetDetail($encodeACCTNO){
			//$decodeACCTNO = $this->enc->defog($encodeACCTNO);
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
				a.ACCTNO = '$encodeACCTNO'
			");
			return $query->result();
			
		}
	
	public function mgetDetailAll($encodeACCTNO){
		//$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$query = $this->dwh->query("
		SELECT
			a.acctno,
			a.CIFNO AS cif,
			b.CFEADC AS type_hp,
			b.cfeadd AS no_hp,
			b.CFCIF#, rtrim(c.CFNA1)+ rtrim(c.CFNA1A)AS nama,
			rtrim(d.CFNA2)+ ' ' + rtrim(d.CFNA3)+ ' ' + rtrim(d.CFNA4)+ ' ' + rtrim(d.CFNA5)AS alamat,
			c.CFBIRD AS TanggalLahir,
			c.cfmotn AS ibu_kandung
		FROM
			DDMAST a
		LEFT JOIN CFCONN b ON a.CIFNO = b.CFCIF#
		AND b.CFEADC = 'HP'
		LEFT JOIN CfMAST c ON a.CIFNO = c.CFCIF#
		LEFT JOIN CFADDR d ON a.CIFNO = d.CFCIF#
		AND d.CFASEQ = 1
		WHERE
			a.ACCTNO = '$encodeACCTNO'
		");
		return $query->result();
	}
	
	public function getSudahDidaftarkan($encodeACCTNO){
		//$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$query = $this->db->query("
		SELECT  
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN
		FROM 
		TM_NASABAH_SMS TMNS 
		JOIN TS_MINIMALNOMINAL TSM ON TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI
		JOIN TS_JENISTRANSAKSI TSJ ON TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI
		WHERE
			S_NOREK = '$encodeACCTNO'
		");
		return $query->result();
	}
	
	public function getHpTerdaftar($encodeACCTNO){
		//$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		/*
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$query = $this->db->query("
		SELECT  
		TMNS.N_NO_HP
		FROM 
		TM_NASABAH_SMS TMNS 
		JOIN TS_MINIMALNOMINAL TSM ON TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI
		WHERE
			S_NOREK = '$decodeACCTNO'
		");
		return $query->row_array();
		*/
		/*
		$this->db->select('TMNS.N_NO_HP');
		$this->db->from('TM_NASABAH_SMS TMNS ');
		$this->db->join('TS_MINIMALNOMINAL TSM', 'TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI');
		$this->db->where('S_NOREK', '$decodeACCTNO');
		*/
		$query = $this->db->where('S_NOREK', $encodeACCTNO)->get('TM_NASABAH_SMS');
		//$query = $this->db->get('table_name');
		$array = array();

		foreach($query->result() as $row)
		{
			$array[] = $row->N_NO_HP; // add each user id to the array
		}

		return $array;
		
	}
	
	public function mhapus_sms_notifikasi(){
	$S_USERINPUT = $this->session->userdata('USER_ID');
	$S_TANGGALAUTH_UPDATE = gmdate("Y-m-d", time()+60*60*7);
	$S_WAKTUAUTH_UPDATE = gmdate("his", time()+60*60*7);
	
	$N_NO_HP = $this->input->post("N_NO_HP");
	$S_NOREK = $this->input->post("S_NOREK");
	$N_HAPUS = $this->input->post("N_HAPUS");
	$banyak		= count($N_NO_HP);
		for($i=0; $i<$banyak; $i++){
				if($N_HAPUS[$i] == 12){
					$data = array (
						'N_STATUS'=>'12',
						'S_USER_UPDATE'=>$S_USERINPUT,
						//'S_TANGGALAUTH_UPDATE'=>$S_TANGGALAUTH_UPDATE,
						//'S_WAKTUAUTH_UPDATE'=>$S_WAKTUAUTH_UPDATE,
						'S_TANGGAL_UPDATE'=>$S_TANGGALAUTH_UPDATE,
						'S_WAKTU_UPDATE'=>$S_WAKTUAUTH_UPDATE
						
					);
					//$this->db->delete('TM_NASABAH_SMSe',$data);
					$this->db->where('N_NO_HP',$N_NO_HP[$i]);
					$this->db->where('S_NOREK',$S_NOREK);
					$this->db->update('TM_NASABAH_SMS',$data);
				}
		}
	}
/*******************************************************************************************************************************/

	public function mdata_template_sms(){
		$this->db->select ("
		CASE N_HAVE_DETAIL
		WHEN 0 THEN 'TIDAK'
		ELSE 'YA'
		END AS KET_DETAIL,
		*
		");
		$this->db->from("TM_TEMPLATE_SMS TMS");
		$this->db->join("TM_JENIS_NOTIFIKASI TMJ","TMJ.N_ID_JENIS_NOTIFIKASI = TMS.S_JENISTRANS",'left');
		$this->db->where("TMS.N_STATUS",1);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mdetail_template_sms($S_AUXTRC){
		$this->db->select ("*");
		$this->db->from("TD_TEMPLATE_SMS TDTMS");
		$this->db->where("TDTMS.S_AUXTRC",$S_AUXTRC);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function medit_template_sms($ID_TEMPLATE_SMS){
		$this->db->select ("*");
		$this->db->from("TM_TEMPLATE_SMS TMMS");
		$this->db->where("TMMS.ID_TEMPLATE_SMS",$ID_TEMPLATE_SMS);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mgetJenisNotifikasi(){
		$this->db->select ("*");
		$this->db->from("TM_JENIS_NOTIFIKASI TMJN");
		$this->db->where("TMJN.N_STATUS",'1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function msimpan_edit_template_sms(){
		$ID_TEMPLATE_SMS = $this->input->post('ID_TEMPLATE_SMS'); 
		$S_JENISTRANS = $this->input->post('S_JENISTRANS'); 
		$S_AUXTRC = $this->input->post('S_AUXTRC'); 	
		$S_DORC = $this->input->post('S_DORC'); 
		$S_TEMPLATE_SMS1 = $this->input->post('S_TEMPLATE_SMS1'); 
		$S_TEMPLATE_SMS2 = $this->input->post('S_TEMPLATE_SMS2'); 
		
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		//print_r($S_JENISTRANS);die;
		
		if($S_JENISTRANS =='6' OR $S_JENISTRANS =='7'){
			//echo"ada detail sms";die;
			$data = array(
			'S_JENISTRANS'=>$S_JENISTRANS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '1',
			
			'UPDATED_ON'=> $UPDATED_ON,
			'CREATED_ON'=> $CREATED_ON,
			//'N_STATUS'=> 2
			);
			$this->db->where('ID_TEMPLATE_SMS',$ID_TEMPLATE_SMS);
			$this->db->update('TM_TEMPLATE_SMS',$data);
		}else{
			//echo"tidak ada detail";die;
			$data = array(
			'S_JENISTRANS'=>$S_JENISTRANS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '0',
			
			'UPDATED_ON'=> $UPDATED_ON,
			'CREATED_ON'=> $CREATED_ON,
			);
			$this->db->where('ID_TEMPLATE_SMS',$ID_TEMPLATE_SMS);
			$this->db->update('TM_TEMPLATE_SMS',$data);
		}	
	}
	
	public function msimpan_tambah_template_sms(){
		$S_JENISTRANS = $this->input->post('S_JENISTRANS'); 
		$S_AUXTRC = $this->input->post('S_AUXTRC'); 	
		$S_DORC = $this->input->post('S_DORC'); 
		$S_TEMPLATE_SMS1 = $this->input->post('S_TEMPLATE_SMS1'); 
		$S_TEMPLATE_SMS2 = $this->input->post('S_TEMPLATE_SMS2'); 
		
		$CREATED_BY = $this->session->userdata('USER_IDX');
		$CREATED_ON = date('Y-m-d');	
		
		//print_r($S_JENISTRANS);die;
		
		if($S_JENISTRANS =='6' OR $S_JENISTRANS =='7'){
			//echo"ada detail sms";die;
			$data = array(
			'S_JENISTRANS'=>$S_JENISTRANS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '1',
			
			'CREATED_BY'=> $CREATED_BY,
			'CREATED_ON'=> $CREATED_ON,
			//'N_STATUS'=> 2
			);
			$this->db->insert('TM_TEMPLATE_SMS',$data);
		}else{
			//echo"tidak ada detail";die;
			$data = array(
			'S_JENISTRANS'=>$S_JENISTRANS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '0',
			
			'CREATED_BY'=> $CREATED_BY,
			'CREATED_ON'=> $CREATED_ON,
			//'N_STATUS'=> 2
			);
			$this->db->insert('TM_TEMPLATE_SMS',$data);
		}
		//die;
		
	}
	
	public function mgetAuxtrc(){
		$this->db->select('S_AUXTRC');
		$this->db->from('TM_TEMPLATE_SMS');
		$this->db->group_by('S_AUXTRC');
		$query = $this->db->get();
		return $query->result();	
	}
	
	public function msimpan_tambah_detail_template_sms(){
		// ini untuk detail sms
		$S_AUXTRC2 = $this->input->post('S_AUXTRC2'); 
		$S_DORC2 = $this->input->post('S_DORC2'); 
		$KODE_PRODUK = $this->input->post('KODE_PRODUK'); 
		$DETAIL_S_TEMPLATE_SMS1 = $this->input->post('DETAIL_S_TEMPLATE_SMS1'); 
		$DETAIL_S_TEMPLATE_SMS2 = $this->input->post('DETAIL_S_TEMPLATE_SMS2'); 
		$DETAIL_S_TEMPLATE_SMS3 = $this->input->post('DETAIL_S_TEMPLATE_SMS3'); 
		
		$CREATED_BY = $this->session->userdata('USER_IDX');
		$CREATED_ON = date('Y-m-d');	
		
		$data2 = array(
			'S_AUXTRC'=>$S_AUXTRC2,
			'S_DORC'=>$S_DORC2,
			'S_KODE_PRODUK'=>$KODE_PRODUK,
			'S_TEMPLATE_SMS1'=> $DETAIL_S_TEMPLATE_SMS1,
			'S_TEMPLATE_SMS2'=> $DETAIL_S_TEMPLATE_SMS2,
			'S_TEMPLATE_SMS3'=> $DETAIL_S_TEMPLATE_SMS3,
			
			'CREATED_BY'=> $CREATED_BY,
			'CREATED_ON'=> $CREATED_ON,
			'N_STATUS'=> '1'
			);
		$this->db->insert('TD_TEMPLATE_SMS',$data2);	
	}
	
	public function mdata_sub_template_sms(){
		$this->db->select('*');
		$this->db->from('TD_TEMPLATE_SMS');
		$this->db->where('N_STATUS',1);
		$query = $this->db->get();
		return $query->result();	
	}
	
	public function medit_template_sub_sms($ID_TD_TEMPLATE_SMS){
		$this->db->select ("*");
		$this->db->from("TD_TEMPLATE_SMS TDTS");
		$this->db->where("TDTS.ID_TD_TEMPLATE_SMS",$ID_TD_TEMPLATE_SMS);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mdelete_template_sms($ID_TEMPLATE_SMS){
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		$data = array(
			'UPDATED_BY'=> $UPDATED_BY,
			'UPDATED_ON'=> $UPDATED_ON,
			'N_STATUS'=> '5'
			);
		$this->db->where('ID_TEMPLATE_SMS',$ID_TEMPLATE_SMS);
		$this->db->update('TM_TEMPLATE_SMS',$data);
	}
	
	public function msimpan_edit_sub_template_sms(){
		// ini untuk detail sms
		$ID_TD_TEMPLATE_SMS = $this->input->post('ID_TD_TEMPLATE_SMS'); 
		$S_DORC = $this->input->post('S_DORC'); 
		$S_KODE_PRODUK = $this->input->post('S_KODE_PRODUK'); 
		$S_TEMPLATE_SMS1 = $this->input->post('S_TEMPLATE_SMS1'); 
		$S_TEMPLATE_SMS2 = $this->input->post('S_TEMPLATE_SMS2'); 
		$S_TEMPLATE_SMS3 = $this->input->post('S_TEMPLATE_SMS3'); 
		
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		$data = array(
			'S_DORC'=>$S_DORC,
			'S_KODE_PRODUK'=>$S_KODE_PRODUK,
			'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'S_TEMPLATE_SMS3'=> $S_TEMPLATE_SMS3,
			
			'UPDATED_BY'=> $UPDATED_BY,
			'UPDATED_ON'=> $UPDATED_ON,
			'N_STATUS'=> '1'
			);
		$this->db->where('ID_TD_TEMPLATE_SMS',$ID_TD_TEMPLATE_SMS);
		$this->db->update('TD_TEMPLATE_SMS',$data);
	}
	
	public function mdelete_sub_template_sms($ID_TD_TEMPLATE_SMS){
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		$data = array(
			'UPDATED_BY'=> $UPDATED_BY,
			'UPDATED_ON'=> $UPDATED_ON,
			'N_STATUS'=> '5'
			);
		$this->db->where('ID_TD_TEMPLATE_SMS',$ID_TD_TEMPLATE_SMS);
		$this->db->update('TD_TEMPLATE_SMS',$data);
	}
}
?>