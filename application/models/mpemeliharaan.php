<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mpemeliharaan extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dwh = $this->load->database('dwh', TRUE);
		$this->dbsw = $this->load->database('dbsw', TRUE);
    }
	public function mhasil_pencarian_awal($encodeACCTNO){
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
			c.CFBIR6,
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
			a.ACCTNO = '$decodeACCTNO1'
		");
		return $query->result();
	}
	
	public function mhasil_pencarian($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newACCTNO = substr($decodeACCTNO,0,1);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newACCTNO == 1){
			$ACCTNO = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else{
			$ACCTNO = "20000".$decodeACCTNO;
		}
		//print_r($ACCTNO);die;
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
			c.CFBIR6,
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
			a.ACCTNO = '$ACCTNO'
		");
		return $query->result();
	}
	
	
	public function getDetailAll($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
		//print_r($NO_REKENING1);die;
		$cekDetailRekening = $this->db->query("SELECT * FROM TM_NASABAH_SMS TMNS WHERE TMNS.S_NOREK = '$NO_REKENING1'");
		//print_r($cekDetailRekening);die;
		// jika baru ada 1 nomor rekening yang didaftarkan dengan 1 nomor HP maka tampilkan 1 baris saja supaya pada 
		// halaman website hanya tampil 1 text box
		if ($cekDetailRekening->num_rows() == 1){
			$query = $this->dwh->query("
			SELECT
				TOP 1
				a.acctno,
				a.CIFNO AS cif,
				b.CFEADC AS type_hp,
				b.cfeadd AS no_hp,
				b.CFCIF#, rtrim(c.CFNA1)+ rtrim(c.CFNA1A)AS nama,
				rtrim(d.CFNA2)+ ' ' + rtrim(d.CFNA3)+ ' ' + rtrim(d.CFNA4)+ ' ' + rtrim(d.CFNA5)AS alamat,
				c.CFBIRD AS TanggalLahir,
				c.CFBIR6,
				c.cfmotn AS ibu_kandung
			FROM
				DDMAST a
			LEFT JOIN CFCONN b ON a.CIFNO = b.CFCIF#
			AND b.CFEADC = 'HP'
			LEFT JOIN CfMAST c ON a.CIFNO = c.CFCIF#
			LEFT JOIN CFADDR d ON a.CIFNO = d.CFCIF#
			AND d.CFASEQ = 1
			WHERE
				a.ACCTNO = '$NO_REKENING1'
			");
			return $query->result();
		// Selain itu tampilkan maksimal 2 nomor telepon terdaftar
		}else{
			$query = $this->dwh->query("
			SELECT
				TOP 2
				a.acctno,
				a.CIFNO AS cif,
				b.CFEADC AS type_hp,
				b.cfeadd AS no_hp,
				b.CFCIF#, rtrim(c.CFNA1)+ rtrim(c.CFNA1A)AS nama,
				rtrim(d.CFNA2)+ ' ' + rtrim(d.CFNA3)+ ' ' + rtrim(d.CFNA4)+ ' ' + rtrim(d.CFNA5)AS alamat,
				c.CFBIRD AS TanggalLahir,
				c.cfbir6,
				c.cfmotn AS ibu_kandung
			FROM
				DDMAST a
			LEFT JOIN CFCONN b ON a.CIFNO = b.CFCIF#
			AND b.CFEADC = 'HP'
			LEFT JOIN CfMAST c ON a.CIFNO = c.CFCIF#
			LEFT JOIN CFADDR d ON a.CIFNO = d.CFCIF#
			AND d.CFASEQ = 1
			WHERE
				a.ACCTNO = '$NO_REKENING1'
			");
			return $query->result();
		}
	}
	
	public function mjumlahNoHP($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
		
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
			a.ACCTNO = '$NO_REKENING1'
		");
		return $query->num_rows();
		
		/*
		$get = $this->db->get('TBL_DEBITUR_DEPOSITOR');		
		return $data = $get->num_rows();
		*/
	}
	
	public function mgetSudahDidaftarkan($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		//print_r($decodeACCTNO);die;
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
		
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
			TMNS.S_NOREK = '$NO_REKENING1'
		AND 
			TMNS.N_STATUS NOT IN ('3','5','7','12');
		");
		return $query->result();
	}
	
	public function mdataHpDidaftarkan($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
		
		$N_STATUS = array('3','5','7');
		$query = $this->db->query("
		SELECT
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_NOREK
		FROM 
		TM_NASABAH_SMS TMNS
		WHERE
			TMNS.S_NOREK = '$NO_REKENING1'
		AND
		N_STATUS NOT IN ('3','5','7','12')
		");
		return $query->num_rows();
	}
	
	public function mdataStatusTerdaftar($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
		
		$N_STATUS = array('3','5','7');
		$query = $this->db->query("
		SELECT
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TMNS.S_NOREK
		FROM 
		TM_NASABAH_SMS TMNS
		WHERE
			TMNS.S_NOREK = '$NO_REKENING1'
		AND
		N_STATUS IN ('1','2')
		");
		return $query->num_rows();
	}
	
	public function mgetHpTerdaftar($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		$N_STATUS = array('5','12');
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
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
		$query = $this->db->where('S_NOREK', $NO_REKENING1)->where_not_in('N_STATUS', $N_STATUS)->get('TM_NASABAH_SMS');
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
		$ACCTNO2 = $this->input->post("ACCTNO");
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($ACCTNO2,0,1);
		//print_r($newNO_REKENING);die;
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$ACCTNO = "10000".$ACCTNO2;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$ACCTNO = "20000".$ACCTNO2;
		}else if($newNO_REKENING == 3){
			$ACCTNO = "30000".$ACCTNO2;
		}else if($newNO_REKENING == 4){
			$ACCTNO = "40000".$ACCTNO2;
		}else{
			$ACCTNO = "50000".$ACCTNO2;
		}
		
		$S_NOREK = $this->input->post("S_NOREK");
		$N_JENISTRANSAKSI = $this->input->post("N_JENISTRANSAKSI");
		$ID_NOMINALTRANSAKSI = $this->input->post("ID_NOMINALTRANSAKSI");
		//$ID_NOMINALTRANSAKSI2 = $this->input->post("ID_NOMINALTRANSAKSI");
		
		
		$N_NO_HP = preg_replace('/\s+/','',$this->input->post("N_NO_HP"));
		$N_NO_HP_TAMBAHAN = $this->input->post("N_NO_HP_TAMBAHAN");
		
		$NamaCabang = $this->input->post("NamaCabang");
		$NAMA_NASABAH = $this->input->post("NAMA_NASABAH");
		//$S_TANGGALINPUT = date('Y-m-d');

		$S_WAKTUINPUT = gmdate("His", time()+60*60*7);
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$S_BRANCH = $this->input->post("S_BRANCH");
		$N_STATUS = $this->input->post("N_STATUS");
		$N_DAFTAR = $this->input->post("N_DAFTAR");
		
		//$abc = "1 5000000";
		//print_r($S_BRANCH);die;
		
		
		// Variabel di bawah untuk disimpan ke DB Switching tabel temp_iso untuk welcoming sms
		$N_NO_HPiso = $this->input->post("N_NO_HP");
		$MILISECOND = round(microtime(true) * 1000);
		$his = gmdate("His", time()+60*60*7);
		$ymd = date('Ymd');
		//$substrN_NO_HP = $N_NO_HP;
		
		//$USERKEY = $his;
		//$USERKEY = date("Ymd").$his.$MILISECOND;
		$USERKEY = $this->input->post("USERKEY");
		// substr USERKEY untuk ambil nomor urut
		// pindahkan $urutanUSERKEY didalam for karena $USERKEY adalah array
		//$urutanUSERKEY = substr($USERKEY,-1);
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
		$NEW_BIT37 = substr($MILISECOND,0,11);
		//print_r($BIT37);die;
		
		// Tanggal dan waktu untuk template sms
		$WaktuTrans = gmdate("H:i", time()+60*60*7);
		$TanggalTrans = date('d/m');
		
		//$BIT48 = "Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP:" .$N_NO_HP[0]." No.Rek: ".$S_NOREK[0]." Minimal Nominal Trx Rp 100.000";
		
		//print_r($N_NO_HP);die;
		// end variabel untuk simpan ke temp_iso

		$cekEmpty = array_filter($N_NO_HP);
		$banyak2			= count($cekEmpty);
		$banyak		= count($USERKEY);
		//print_r($cekEmpty);die;
			for($i=0; $i<$banyak; $i++){
				$urutanUSERKEY = substr($USERKEY[$i],-1);
				//print_r($urutanUSERKEY);die;
				if(!empty($N_NO_HP[$i])){
				//if(!empty($cekEmpty)){
				//print_r($cekEmpty);die;
				//print_r($N_NO_HP[$i]);die;
				//echo"tidak kosong";die;
				// Ambil template iklan SMS
				$getIklan = $this->db->query("SELECT * FROM TM_ISI_SMS TMNS WHERE N_ID_JENIS_NOTIFIKASI='8' AND N_STATUS='1'");
				foreach ($getIklan->result() as $rowIklan){
				   $S_ISI_SMS1  = $rowIklan->S_ISI_SMS1;
				   $S_ISI_SMS2  = $rowIklan->S_ISI_SMS2;
				   $S_ISI_SMS3  = $rowIklan->S_ISI_SMS3;
				   $gabungIklan = $S_ISI_SMS1.' '.$S_ISI_SMS2.' '.$S_ISI_SMS3;
				}
				//print_r($gabungIklan);die;
				//echo"tidak kosong";die;
				//print_r($banyak);die;
					// Bagian ini untuk cek apakah digit pertama No Telp sudah Angka 6,
					// Format yang bisa dikirim SMS adalah No Telepon dengan digit pertama 62
					// contoh yang benar 6221968696, 628138085848
					// contoh yang salah 08138085848,021968696
					$cekNoTelp = substr($N_NO_HP[$i],0,1);
					if($cekNoTelp =='0'){
						$NoTelpValid[$i] = preg_replace('/0/','62',$N_NO_HP[$i],1);
					}else{
						$NoTelpValid[$i] = preg_replace('/6/','6',$N_NO_HP[$i],1);
					}
					if($ID_NOMINALTRANSAKSI =="1"){
						$nominal = "0";
					}else if($ID_NOMINALTRANSAKSI =="2"){
						$nominal = "100.000";
					}else if($ID_NOMINALTRANSAKSI =="3"){
						$nominal = "500.000";
					}else if($ID_NOMINALTRANSAKSI =="4"){
						$nominal = "1.000.000";
					}else if($ID_NOMINALTRANSAKSI =="5"){
						$nominal = "5.000.000";
					}else {
						$nominal = "10.000.000";
					}

					$data = array (
						'S_NOREK'=>$ACCTNO,
						'N_NAMA_CABANG'=>$NamaCabang,
						'N_NAMA_NASABAH'=>$NAMA_NASABAH,
						//'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI[$i],
						'N_JENISTRANSAKSI'=>$N_JENISTRANSAKSI,
						'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI,
						//'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI[$i],
						//'ID_NOMINALTRANSAKSI'=>$ID_NOMINALTRANSAKSI,
						//$N_NO_HP = preg_replace('/\s+/','',$this->input->post("N_NO_HP"));
						//'N_NO_HP'=>preg_replace('/\s+/','',$N_NO_HP[$i]),
						'N_NO_HP'=>preg_replace('/\s+/','',$NoTelpValid[$i]),
						//'S_TANGGALINPUT'=>$S_TANGGALINPUT,
						
						'S_WAKTUINPUT'=>$S_WAKTUINPUT,
						'S_USERINPUT'=>$S_USERINPUT,
						'S_BRANCH'=>$S_BRANCH,
						'N_JENIS_SMS'=>8,
						'N_STATUS'=>1
					);
					//print_r($data);die;
					$this->db->insert('TM_NASABAH_SMS',$data);
					$lastN_ID_NASABAH_SMS = $this->db->insert_id();
					
					// untuk ambil 3 digit terakhir No Telepon
					$cekNoTelp2[$i] = substr($N_NO_HP[$i],-3,3);
					
					// untuk ambil 3 digit terakhir No Rekening
					$ACCTNO2 = substr($ACCTNO,-3,3);
					
					$TempIso = array(
						'USERKEY'=>$USERKEY[$i],
						//'USERKEY'=>date("Ymd").$his.round(microtime(true) * 1000),
						//'USERKEY'=>date("Ymd").$his.round(microtime(true) * 1000)[$i],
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
						
						'BIT11'=>$BIT11.$urutanUSERKEY,
						'BIT12'=>$BIT12,
						'BIT13'=>$BIT13,
						'BIT15'=>$BIT15,
						'BIT18'=>$BIT18,
						
						'BIT32'=>$BIT32,
						'BIT37'=>$NEW_BIT37.$urutanUSERKEY,
						//'BIT39'=>"00",
						// format bit 48 => milisecond, no hp, isi sms
						//'BIT48'=>$BIT37.preg_replace('/\s+/','',$NoTelpValid[$i])." ".$TanggalTrans." ".$WaktuTrans. "Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP:" .preg_replace('/\s+/','',$N_NO_HP[$i])." No.Rek: ".$ACCTNO." Minimal Nominal Trx Rp " .$nominal,
						'BIT48'=>$NEW_BIT37.$urutanUSERKEY.preg_replace('/\s+/','',$NoTelpValid[$i])." ".$TanggalTrans." ".$WaktuTrans. "Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP: xxx" .preg_replace('/\s+/','',$cekNoTelp2[$i])." No.Rek: xxx".$ACCTNO2." Minimal Nominal Trx Rp " .$nominal.". ".$gabungIklan,
						'REK_DEBT'=>$ACCTNO,
						'REK_CREDIT'=>$ACCTNO,
						'BIT121'=>$lastN_ID_NASABAH_SMS,
						'BIT122'=>'1'
					);
					//print_r($TempIso);die;
					$this->db->insert('TM_TEMP_ISO',$TempIso);
					
					$insertTempIso = array(
						'USERKEY'=>$USERKEY[$i],
						//'USERKEY'=>date("Ymd").$his.round(microtime(true) * 1000)[$i],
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
						
						'BIT11'=>$BIT11.$urutanUSERKEY,
						'BIT12'=>$BIT12,
						'BIT13'=>$BIT13,
						'BIT15'=>$BIT15,
						'BIT18'=>$BIT18,
						
						'BIT32'=>$BIT32,
						'BIT37'=>$NEW_BIT37.$urutanUSERKEY,
						 //'BIT39'=>"00",
						 // format bit 48 => milisecond, no hp, isi sms
						'BIT48'=>$NEW_BIT37.$urutanUSERKEY.preg_replace('/\s+/','',$NoTelpValid[$i])." ".$TanggalTrans." ".$WaktuTrans. " Selamat Anda terdaftar di Mega Syariah Notifikasi No. HP: xxx" .preg_replace('/\s+/','',$cekNoTelp2[$i])." No.Rek: xxx".$ACCTNO2." Minimal Nominal Trx Rp " .$nominal.". ".$gabungIklan,
						'REK_DEBT'=>$ACCTNO,
						'REK_CREDIT'=>$ACCTNO,
						'BIT121'=>$lastN_ID_NASABAH_SMS,
						'BIT122'=>'1'
					);
					//print_r($insertTempIso);die;
					$this->dbsw->insert('temp_iso',$insertTempIso);
				}
				/*else{
					echo"JIKA KOSONG";
					//die;
				}*/
			   
			}
		
	}

	public function mdata_pemeliharaan(){
		//$this->db->select ("N_JENIS_SMS,S_NOREK,S_BRANCH,N_JENISTRANSAKSI,ID_NOMINALTRANSAKSI,N_NOMINALTRANSAKSI,N_NO_HP,S_USERINPUT,S_TANGGALINPUT,S_WAKTUINPUT,S_USERAUTH,S_TANGGALAUTH,S_WAKTUAUTH,N_DAFTAR");
		$N_STATUS = array('5','12');
		$this->db->select ("S_NOREK");
		$this->db->from("TM_NASABAH_SMS");
		$this->db->group_by("S_NOREK"); 
		//$this->db->where("N_STATUS !=",12);
		$this->db->where_not_in("N_STATUS",$N_STATUS);
		$query = $this->db->get();
		return $query->result();
	}

	public function mdetail_rekening($S_NOREK){
		$N_STATUS = array('5','12');
		$this->db->select ("
		TMNS.N_ID_NASABAH_SMS,
		TMNS.ID_NOMINALTRANSAKSI,
		TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TSM.N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->join("TS_JENISTRANSAKSI TSJ", 'TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI');
		$this->db->where("TMNS.S_NOREK",$S_NOREK);
		$this->db->where_not_in("TMNS.N_STATUS",$N_STATUS);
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
		//bagian ini tidak perlu cek panjang nomor rekening yang 15 digit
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
		TSM.S_ALIAS AS N_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN
		FROM 
		TM_NASABAH_SMS TMNS 
		JOIN TS_MINIMALNOMINAL TSM ON TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI
		JOIN TS_JENISTRANSAKSI TSJ ON TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI
		WHERE
			TMNS.S_NOREK = '$encodeACCTNO'
		AND 
			TMNS.N_STATUS NOT IN ('3','5','12')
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
	//print_r($S_NOREK);die;
	$N_HAPUS = $this->input->post("N_HAPUS");
	$banyak		= count($N_NO_HP);
		for($i=0; $i<$banyak; $i++){
			// Jika pilih hapus maka N_STATUS akan diupdate menjadi 12 tapi jika pilih
			// tidak dhihapus maka akan diabaikan saja dan tidak dilakukan proses update apapaun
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
	// perubahan logic untuk menampilkan Data Template SMS
	// Request by Mbak Canggih 2015-07-06
	public function mdata_template_sms_20150706(){
		$this->db->select ("
		CASE N_HAVE_DETAIL
		WHEN 0 THEN 'TIDAK'
		ELSE 'YA'
		END AS KET_DETAIL,
		*
		");
		$this->db->from("TM_TEMPLATE_SMS TMS");
		//$this->db->join("TM_JENIS_NOTIFIKASI TMJ","TMJ.N_ID_JENIS_NOTIFIKASI = TMS.S_JENISTRANS",'left');
		$this->db->join("TM_ISI_SMS TMIS","TMIS.N_ID_SMS = TMS.S_JENISTRANS",'left');
		$this->db->where("TMS.N_STATUS",1);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mdata_template_sms(){
		$this->db->select ("
		TMIS.N_IS_DETAIL,
		TMIS.N_ID_SMS,
		TMIS.S_KETERANGAN,
		TMIS.N_ID_JENIS_NOTIFIKASI,
		TMIS.S_ISI_SMS1,
		TMIS.S_ISI_SMS2,
		TMIS.S_ISI_SMS3,
		TMJN.S_JENIS_NOTIFIKASI
		");
		$this->db->from("TM_ISI_SMS TMIS");
		$this->db->join("TM_JENIS_NOTIFIKASI TMJN","TMIS.N_ID_JENIS_NOTIFIKASI = TMJN.N_ID_JENIS_NOTIFIKASI");
		$this->db->where("TMIS.N_STATUS",1);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mview_detail_template_sms($N_ID_SMS2){
		$N_ID_SMS = $this->enc->defog($N_ID_SMS2);
		$S_AUXTRC = "111111";
		$getID = $this->db->query("select N_IS_DETAIL,N_ID_SMS from TM_ISI_SMS WHERE N_ID_SMS='$N_ID_SMS'");

		foreach ($getID->result() as $row){
		   $N_ID_SMS = $row->N_ID_SMS;
		   $N_IS_DETAIL = $row->N_IS_DETAIL;
		}
		
		if($N_IS_DETAIL == 1){
			//echo"ada detail";
			//echo"tidak ada detail";
			$this->db->select ("
			*
			");
			$this->db->from("TD_TEMPLATE_SMS TMS");
			//$this->db->join("TM_JENIS_NOTIFIKASI TMJ","TMJ.N_ID_JENIS_NOTIFIKASI = TMS.S_JENISTRANS",'left');
			$this->db->join("TM_ISI_SMS TMIS","TMIS.N_ID_SMS = TMS.N_ID_SMS");
			$this->db->where("TMIS.N_ID_SMS",$N_ID_SMS);
			$this->db->where("TMS.N_STATUS",1);
			$query = $this->db->get();
			return $query->result();
		}else{	
			//echo"tidak ada detail";
			// direvisi 20151027
			$this->db->select ("*");
			$this->db->from("TM_ISI_SMS TMIS");
			$this->db->where("TMIS.N_ID_SMS",$N_ID_SMS);
			$this->db->where("TMIS.N_STATUS",1);
			$getData = $this->db->get();
			
			foreach ($getData->result() as $list){
			   $N_ID_JENIS_NOTIFIKASI =  $list->N_ID_JENIS_NOTIFIKASI;
			}
			
			
			$this->db->select ("
			CASE N_HAVE_DETAIL
			WHEN 0 THEN 'TIDAK'
			ELSE 'YA'
			END AS KET_DETAIL,
			*
			");
			$this->db->from("TM_TEMPLATE_SMS TMS");
			//$this->db->join("TM_JENIS_NOTIFIKASI TMJ","TMJ.N_ID_JENIS_NOTIFIKASI = TMS.S_JENISTRANS",'left');
			$this->db->join("TM_ISI_SMS TMIS","TMIS.N_ID_SMS = TMS.S_JENISTRANS",'left');
			//$this->db->where("TMS.S_JENISTRANS",$N_ID_SMS);
			$this->db->where("TMS.S_JENISTRANS",$N_ID_JENIS_NOTIFIKASI);
			$this->db->where("TMS.N_STATUS",1);
			$this->db->where_not_in("TMS.S_AUXTRC",$S_AUXTRC);
			$query = $this->db->get();
			return $query->result();
		}	
		
		//print_r($N_IS_DETAIL);die;
		
		
	}
	
	public function mproses_edit_template_sms($N_ID_JENIS_NOTIFIKASI2){
		$N_ID_JENIS_NOTIFIKASI = $this->enc->defog($N_ID_JENIS_NOTIFIKASI2);
		//print_r($N_ID_JENIS_NOTIFIKASI);die;
		
		$this->db->select ("*");
		$this->db->from("TM_ISI_SMS TMIS");
		$this->db->where("TMIS.N_ID_SMS",$N_ID_JENIS_NOTIFIKASI);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function msimpan_perubahan_template_sms(){
		$N_ID_SMS = $this->input->post('N_ID_SMS'); 
		$S_ISI_SMS1 = $this->input->post('S_ISI_SMS1'); 
		$S_ISI_SMS2 = $this->input->post('S_ISI_SMS2'); 	
		$S_ISI_SMS3 = $this->input->post('S_ISI_SMS3'); 
		//$S_TEMPLATE_SMS1 = $this->input->post('S_TEMPLATE_SMS1'); 
		//$S_TEMPLATE_SMS2 = $this->input->post('S_TEMPLATE_SMS2'); 
		
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		$data = array(
			'S_ISI_SMS1'=>$S_ISI_SMS1,
			'S_ISI_SMS2'=>$S_ISI_SMS2,
			'S_ISI_SMS3'=>$S_ISI_SMS3,			
			'UPDATED_ON'=> $UPDATED_ON,
			'UPDATED_ON'=> $UPDATED_ON,
			);
		$this->db->where('N_ID_SMS',$N_ID_SMS);
		$this->db->update('TM_ISI_SMS',$data);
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
		$this->db->where("TMJN.N_ID_JENIS_NOTIFIKASI !=",'1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function msimpan_edit_template_sms(){
		$ID_TEMPLATE_SMS = $this->input->post('ID_TEMPLATE_SMS'); 
		$S_JENISTRANS = $this->input->post('S_JENISTRANS'); 
		$S_AUXTRC = $this->input->post('S_AUXTRC'); 	
		$S_DORC = $this->input->post('S_DORC'); 
		//$S_TEMPLATE_SMS1 = $this->input->post('S_TEMPLATE_SMS1'); 
		//$S_TEMPLATE_SMS2 = $this->input->post('S_TEMPLATE_SMS2'); 
		
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		//print_r($S_JENISTRANS);die;
		
		if($S_JENISTRANS =='6' OR $S_JENISTRANS =='7'){
			//echo"ada detail sms";die;
			$getTemplate = $this->db->query("SELECT * FROM TM_ISI_SMS WHERE N_ID_JENIS_NOTIFIKASI='$S_JENISTRANS'");
			foreach ($getTemplate->result() as $row){
			   $N_ID_SMS= $row->N_ID_SMS;
			   $S_ISI_SMS1= $row->S_ISI_SMS1;
			   $S_ISI_SMS2= $row->S_ISI_SMS2;
			   $S_ISI_SMS3= $row->S_ISI_SMS3;
			}
			$data = array(
			'S_JENISTRANS'=>$N_ID_SMS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			//'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			//'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '1',
			
			'UPDATED_ON'=> $UPDATED_ON,
			'UPDATED_ON'=> $UPDATED_ON,
			//'N_STATUS'=> 2
			);
			$this->db->where('ID_TEMPLATE_SMS',$ID_TEMPLATE_SMS);
			$this->db->update('TM_TEMPLATE_SMS',$data);
		}else{
			//echo"tidak ada detail";die;
			$getTemplate = $this->db->query("SELECT * FROM TM_ISI_SMS WHERE N_ID_JENIS_NOTIFIKASI='$S_JENISTRANS'");
			foreach ($getTemplate->result() as $row){
			   $N_ID_SMS= $row->N_ID_SMS;
			   $S_ISI_SMS1= $row->S_ISI_SMS1;
			   $S_ISI_SMS2= $row->S_ISI_SMS2;
			   $S_ISI_SMS3= $row->S_ISI_SMS3;
			}
			$data = array(
			'S_JENISTRANS'=>$N_ID_SMS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			//'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			//'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '0',
			
			'UPDATED_ON'=> $UPDATED_ON,
			'UPDATED_ON'=> $UPDATED_ON,
			);
			$this->db->where('ID_TEMPLATE_SMS',$ID_TEMPLATE_SMS);
			$this->db->update('TM_TEMPLATE_SMS',$data);
		}	
	}
	// Revisi 20151027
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
			$getTemplate = $this->db->query("SELECT * FROM TM_ISI_SMS WHERE N_ID_JENIS_NOTIFIKASI='$S_JENISTRANS'");
			foreach ($getTemplate->result() as $row){
			   $N_ID_SMS= $row->N_ID_SMS;
			   $N_ID_JENIS_NOTIFIKASI= $row->N_ID_JENIS_NOTIFIKASI;
			   $S_ISI_SMS1= $row->S_ISI_SMS1;
			   $S_ISI_SMS2= $row->S_ISI_SMS2;
			   $S_ISI_SMS3= $row->S_ISI_SMS3;
			}
			$data = array(
			'S_JENISTRANS'=>$N_ID_SMS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			//'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			//'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			'N_HAVE_DETAIL'=> '1',
			
			'CREATED_BY'=> $CREATED_BY,
			'CREATED_ON'=> $CREATED_ON,
			//'N_STATUS'=> 2
			);
			$this->db->insert('TM_TEMPLATE_SMS',$data);
		}else{
			//echo"tidak ada detail";die;
			// Ambil templatenya dari tabel TM_ISI_SMS
			$getTemplate = $this->db->query("SELECT * FROM TM_ISI_SMS WHERE N_ID_JENIS_NOTIFIKASI='$S_JENISTRANS'");
			foreach ($getTemplate->result() as $row){
			    $N_ID_SMS= $row->N_ID_SMS;	
			   $N_ID_JENIS_NOTIFIKASI= $row->N_ID_JENIS_NOTIFIKASI;
			   $S_ISI_SMS1= $row->S_ISI_SMS1;
			   $S_ISI_SMS2= $row->S_ISI_SMS2;
			   $S_ISI_SMS3= $row->S_ISI_SMS3;
			}
			//die;
			$data = array(
			//'S_JENISTRANS'=>$N_ID_SMS,
			'S_JENISTRANS'=>$N_ID_JENIS_NOTIFIKASI,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			//'S_TEMPLATE_SMS1'=> $S_ISI_SMS1,
			//'S_TEMPLATE_SMS2'=> $S_ISI_SMS2,
			'N_HAVE_DETAIL'=> '0',
			
			'CREATED_BY'=> $CREATED_BY,
			'CREATED_ON'=> $CREATED_ON,
			'N_STATUS'=> '1'
			);
			//print_r($data);die;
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
		$N_ID_SMS = $this->input->post('N_ID_SMS'); 
		$S_AUXTRC2 = $this->input->post('S_AUXTRC2'); 
		$S_DORC2 = $this->input->post('S_DORC2'); 
		$KODE_PRODUK = $this->input->post('KODE_PRODUK'); 
		//$DETAIL_S_TEMPLATE_SMS1 = $this->input->post('DETAIL_S_TEMPLATE_SMS1'); 
		//$DETAIL_S_TEMPLATE_SMS2 = $this->input->post('DETAIL_S_TEMPLATE_SMS2'); 
		//$DETAIL_S_TEMPLATE_SMS3 = $this->input->post('DETAIL_S_TEMPLATE_SMS3'); 
		
		$CREATED_BY = $this->session->userdata('USER_IDX');
		$CREATED_ON = date('Y-m-d');	
		
		$data2 = array(
			'N_ID_SMS'=>$N_ID_SMS,
			'S_AUXTRC'=>$S_AUXTRC2,
			'S_DORC'=>$S_DORC2,
			'S_KODE_PRODUK'=>$KODE_PRODUK,
			//'S_TEMPLATE_SMS1'=> $DETAIL_S_TEMPLATE_SMS1,
			//'S_TEMPLATE_SMS2'=> $DETAIL_S_TEMPLATE_SMS2,
			//'S_TEMPLATE_SMS3'=> $DETAIL_S_TEMPLATE_SMS3,
			
			'CREATED_BY'=> $CREATED_BY,
			'CREATED_ON'=> $CREATED_ON,
			'N_STATUS'=> '1'
			);
		$this->db->insert('TD_TEMPLATE_SMS',$data2);	
	}
	
	public function mdata_sub_template_sms(){
		$this->db->select('*');
		$this->db->from('TD_TEMPLATE_SMS TTS');
		$this->db->join("TM_ISI_SMS TMIS","TMIS.N_ID_SMS = TTS.N_ID_SMS",'left');
		$this->db->where('TTS.N_STATUS',1);
		$query = $this->db->get();
		return $query->result();	
		
		
		/*$this->db->select ("
		CASE N_HAVE_DETAIL
		WHEN 0 THEN 'TIDAK'
		ELSE 'YA'
		END AS KET_DETAIL,
		*
		");
		$this->db->from("TM_TEMPLATE_SMS TMS");
		//$this->db->join("TM_JENIS_NOTIFIKASI TMJ","TMJ.N_ID_JENIS_NOTIFIKASI = TMS.S_JENISTRANS",'left');
		$this->db->join("TM_ISI_SMS TMIS","TMIS.N_ID_SMS = TMS.S_JENISTRANS",'left');
		$this->db->where("TMS.N_STATUS",1);
		$query = $this->db->get();
		return $query->result();*/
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
		$N_ID_SMS = $this->input->post('N_ID_SMS'); 
		$S_DORC = $this->input->post('S_DORC'); 
		$S_KODE_PRODUK = $this->input->post('S_KODE_PRODUK'); 
		$S_AUXTRC = $this->input->post('S_AUXTRC'); 
		//$S_TEMPLATE_SMS1 = $this->input->post('S_TEMPLATE_SMS1'); 
		//$S_TEMPLATE_SMS2 = $this->input->post('S_TEMPLATE_SMS2'); 
		//$S_TEMPLATE_SMS3 = $this->input->post('S_TEMPLATE_SMS3'); 
		
		$UPDATED_BY = $this->session->userdata('USER_IDX');
		$UPDATED_ON = date('Y-m-d');	
		
		$data = array(
			'N_ID_SMS'=>$N_ID_SMS,
			'S_AUXTRC'=>$S_AUXTRC,
			'S_DORC'=>$S_DORC,
			'S_KODE_PRODUK'=>$S_KODE_PRODUK,
			
			//'S_TEMPLATE_SMS1'=> $S_TEMPLATE_SMS1,
			//'S_TEMPLATE_SMS2'=> $S_TEMPLATE_SMS2,
			//'S_TEMPLATE_SMS3'=> $S_TEMPLATE_SMS3,
			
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
	
	// tambahan 2015-06-18 untuk perbaikan ubah layanan sms notifikasi karena perubahan dari pendaftaran
	public function msave_ubah_sms_notifikasi(){
		//echo"msave_ubah_sms_notifikasi";die;
		$N_ID_NASABAH_SMS = $this->input->post('N_ID_NASABAH_SMS'); 
		$S_NOREK = $this->input->post('S_NOREK'); 
		$defogS_NOREK = $this->enc->defog($S_NOREK);
		$N_NO_HP = $this->input->post('N_NO_HP'); 
		$N_JENISTRANSAKSI = $this->input->post('N_JENISTRANSAKSI'); 
		$ID_NOMINALTRANSAKSI = $this->input->post('ID_NOMINALTRANSAKSI'); 
		
		$S_WAKTU_UPDATE = gmdate("His", time()+60*60*7);
		$S_TANGGAL_UPDATE = date('Y-m-d');
		$S_USER_UPDATE = $this->session->userdata('USER_ID');
		
		$banyak		= count($N_ID_NASABAH_SMS);
		//print_r($banyak);die;
		//echo $N_JENISTRANSAKSI;die;
			for($i=0; $i<$banyak; $i++){
				//print_r($N_NO_HP[$i]);die;
				if(!empty($N_NO_HP[$i])){
					// perubahan Logic untuk ubah layanan sms notifikasi, 
					// jika pertama kali ubah layanan sms notifikasi maka jangan update master nasabah
					// tapi insert aja data yang diubah
					
					$cekNoTelp = substr($N_NO_HP[$i],0,1);
					if($cekNoTelp =='0'){
						$NoTelpValid[$i] = preg_replace('/0/','62',$N_NO_HP[$i],1);
					}else{
						$NoTelpValid[$i] = preg_replace('/6/','6',$N_NO_HP[$i],1);
					}
					//print_r($NoTelpValid[$i]);die;
					$update = array(
						'N_NO_HP_UPDATE'=>$NoTelpValid[$i],
						'N_JENISTRANSAKSI_UPDATE'=>$N_JENISTRANSAKSI,
						'ID_NOMINALTRANSAKSI_UPDATE'=> $ID_NOMINALTRANSAKSI,
						'S_WAKTU_UPDATE'=> $S_WAKTU_UPDATE,
						'S_TANGGAL_UPDATE'=> $S_TANGGAL_UPDATE,
						'S_USER_UPDATE'=> $S_USER_UPDATE,
						'N_STATUS'=> 2
					);
					//print_r($update);die;
					$this->db->where('N_ID_NASABAH_SMS',$N_ID_NASABAH_SMS[$i]);
					//$this->db->where('N_NO_HP',$N_NO_HP[$i]);
					$this->db->update('TM_NASABAH_SMS',$update);	
				}
			}
	}
	
	public function mgetJenisSMS(){	
		$this->db->select ("*");
		$this->db->from("TM_ISI_SMS TMIS");
		$this->db->where("TMIS.N_STATUS",'1');
		//$this->db->where("TMIS.N_IS_DETAIL !=",'1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mjenisDetailSMS(){	
		$this->db->select ("*");
		$this->db->from("TM_ISI_SMS TMIS");
		$this->db->where("TMIS.N_STATUS",'1');
		$this->db->where("TMIS.N_IS_DETAIL =",'1');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mgetTransaksiTerdaftar($encodeACCTNO){
		$decodeACCTNO = $this->enc->defog($encodeACCTNO);
		
		// Nomor rekening yang diinput formatnya hanya boleh 10 angka terakhir
		$newNO_REKENING = substr($decodeACCTNO,0,1);
		
		// jika 5 angka pertama 100000 tambahkan 10000 pada $decodeACCTNO
		if($newNO_REKENING == 1){
			$NO_REKENING1 = "10000".$decodeACCTNO;
		// jika 5 angka pertama 20000 tambahkan 20000 pada $decodeACCTNO
		}else if($newNO_REKENING == 2){
			$NO_REKENING1 = "20000".$decodeACCTNO;
		}else if($newNO_REKENING == 3){
			$NO_REKENING1 = "30000".$decodeACCTNO;
		}else if($newNO_REKENING == 4){
			$NO_REKENING1 = "40000".$decodeACCTNO;
		}else{
			$NO_REKENING1 = "50000".$decodeACCTNO;
		}
		
		$this->db->select ("TMNS.N_NO_HP,
		TMNS.N_JENISTRANSAKSI,
		TSM.N_NOMINALTRANSAKSI,
		TSM.ID_NOMINALTRANSAKSI,
		TMNS.S_NOREK,
		TSJ.S_KETERANGAN");
		$this->db->from("TM_NASABAH_SMS TMNS");
		$this->db->join("TS_MINIMALNOMINAL TSM","TMNS.ID_NOMINALTRANSAKSI = TSM.ID_NOMINALTRANSAKSI");
		$this->db->join("TS_JENISTRANSAKSI TSJ","TSJ.N_JENISTRANSAKSI = TMNS.N_JENISTRANSAKSI");
		//$this->db->join("TS_MINIMALNOMINAL TSM", 'TSM.ID_NOMINALTRANSAKSI = TMNS.ID_NOMINALTRANSAKSI');
		$this->db->where("TMNS.S_NOREK",$NO_REKENING1);
		$query = $this->db->get();
		return $query->result();
	}
	
	// tambahan untuk menampilkan daftar provider yang valid 2015-07-08
	public function mgetProvider(){
		$this->db->select (
		"TMNAMA.S_NAMA_OPERATOR,
		TMNOMOR.S_KODE_PREFIX,
		TMNOMOR.S_KETERANGAN
		");
		$this->db->from("TM_NOMOR_OPERATOR TMNOMOR");
		$this->db->join("TM_NAMA_OPERATOR TMNAMA","TMNAMA.ID_OPERATOR = TMNOMOR.ID_OPERATOR");
		$this->db->where("TMNOMOR.N_STATUS",1);
		$query = $this->db->get();
		return $query->result();
	}
}
?>