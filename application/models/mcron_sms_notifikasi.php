<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mcron_sms_notifikasi extends CI_Model{
	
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
	
	public function mcronReversal($obj){
	// Sebelum proses bersihkan dulu data di TH_STATUS_SMS
	$S_DAY_INSERT= date('Ymd');
	$this->db->query("DELETE TH_STATUS_SMS where S_DAY_INSERT ='$S_DAY_INSERT'");
			
	$his = gmdate("His", time()+60*60*7);
	$MILISECOND = round(microtime(true) * 1000);
	$USERKEY1 = substr($MILISECOND,0,4);
	$USERKEY = gmdate("YmdHis", time()+60*60*7);
	//print_r($his);die;
	//$valid_Json ='[{"msisdn":"6285710103389","date":"2015-04-27 23:53:08","message":"0 TESTING iso megasyariah add bit 37 part 2","status":"gagal","oid":"4","operator":"ISAT","audit_number":"328372","reference_number":"000000328372"},{"msisdn":"6285710103389","date":"2015-04-27 00:06:34","message":"0 TESTING iso megasyariah add bit 37 part 3","status":"gagal","oid":"4","operator":"ISAT","audit_number":"955666","reference_number":"000000955666"}]';
	
	/*
	//dibawah ini akan digunakan jika ambil data dari jsonnya si detik
	$contohJson = file_get_contents($obj);
	$substr8 = substr($contohJson,8,-1);
	$array = json_decode($substr8, true);
	*/
	// jika 3 x kirim
	//$valid_Json = "K:\Daniel-Yulianto/Json-File/20150507cm5json.json";
	// lebih dari 4 atau semua pasti Reversal
	//$valid_Json = "K:\Daniel-Yulianto/Json-File/20150507LebihDari4.json";
	//$valid_Json = "K:\Daniel-Yulianto/Json-File/20150519-2.json";
	$valid_Json = "K:\Daniel-Yulianto/Json-File/20150520.json";
	// jika 4x kirim
	//$valid_Json = "K:\Daniel-Yulianto/Json-File/20150507v1.json";
	$array = json_decode(file_get_contents($valid_Json), true);
	$randNumber = rand();
	//print_r($array);die;
		foreach($array as $row){
			$tanggalKirim = $row['date'];
			$substrTanggalKirim = substr($tanggalKirim,10,9);
			$explSubstrTanggalKirim = explode(":",$substrTanggalKirim);
			$getNewTglKirim = $explSubstrTanggalKirim[0].$explSubstrTanggalKirim[1].$explSubstrTanggalKirim[2];
			$status = $row['status'];
			$msisdn = $row['msisdn'];
			$audit_number = $row['audit_number']; // AS BIT11
			$reference_number = $row['reference_number']; // AS BIT37
			$createUSERKEY= $audit_number.$reference_number.$MILISECOND;
			$TRANSDATE= date('Ymd');
			$TRANSTIME= gmdate("His", time()+60*60*7);
			
			//print_r($audit_number);die;
			// jika status pengiriman SMS dari detik sukses maka langsung Exit saja prosesnya
			if($status =="sukses"){
				// dibawah ini untuk cek apakah transaksi pengiriman SMS pada Json pernah dikirim atau tidak
				// caranya cek aja bit11 dan bit37 ada atau gak di temp_iso
				$verifikasiJson = $this->dbsw->query("select * from temp_iso where BIT11 = '".$row['audit_number']."' AND BIT37 = '".$row['reference_number']."'");
				if ($verifikasiJson->num_rows() > 0){
					$N_IS_TRUE= '1';
				}else{
					$N_IS_TRUE= '5';
				}
				//echo"kondisi sukses";die;
				$data_sukses = array (
						//$age = $data['personal']['age'];
						'N_MSISDN'=>$row['msisdn'],
						'S_TANGGAL_KIRIM'=>$row['date'],
						'S_ISI_SMS'=>$row['message'],
						'S_STATUS'=>$row['status'],
						'S_OPERATOR'=>$row['operator'],
						'S_BIT11'=>$row['audit_number'],
						'S_BIT37'=>$row['reference_number'],
						'S_DAY_INSERT'=>$TRANSDATE,
						'N_IS_TRUE'=>$N_IS_TRUE
					);
				$this->db->insert('TH_STATUS_SMS',$data_sukses);
			// jika status pengiriman SMS dari detik gagal maka simpan ke table2 di bawah ini untuk proses Reversal
			}else{
				
				//echo"statusnya gagal";die;
				//$this->dbsw->query("DELETE FROM temp_iso where bit125='Reversal'");
				$cekDuplikasiData = $this->db->query("select * from TH_STATUS_SMS where N_MSISDN='$msisdn' AND S_BIT37='$reference_number' AND S_BIT11='$audit_number' and S_STATUS='gagal'");
				//print_r($cekDuplikasiData);die;
				
				// Jika <= 4 maka coba kirim ulang
				if ($cekDuplikasiData->num_rows() < 4){
					//echo"satu";die;
					
					// dibawah ini untuk cek apakah transaksi pengiriman SMS pada Json pernah dikirim atau tidak
					// caranya cek aja bit11 dan bit37 ada atau gak di temp_iso
					$verifikasiJson2 = $this->dbsw->query("select * from temp_iso where BIT11 = '".$row['audit_number']."' AND BIT37 = '".$row['reference_number']."'");
					if ($verifikasiJson2->num_rows() > 0){
						$N_IS_TRUE2= '1';
					}else{
						$N_IS_TRUE2= '5';
					}
				
					$dataGagal2 = array (
						//$age = $data['personal']['age'];
						'N_MSISDN'=>$row['msisdn'],
						'S_TANGGAL_KIRIM'=>$row['date'],
						'S_ISI_SMS'=>$row['message'],
						'S_STATUS'=>$row['status'],
						'S_OPERATOR'=>$row['operator'],
						'S_BIT11'=>$row['audit_number'],
						'S_BIT37'=>$row['reference_number'],
						'S_DAY_INSERT'=>$TRANSDATE,
						'N_IS_TRUE'=>$N_IS_TRUE2
					);
					
					$this->db->insert('TH_STATUS_SMS',$dataGagal2);
					
					// ngerjain eror karena USERKEY duplicate mulu di temp_iso dari 13-05-2015 s/d 14-05-2015 
					// akhirnya selesai juga dengan solusi menambahkan lastId atau nomor urut setelah insert ke TH_STATUS_SMS
					// Thank's God
					$lastId = $this->db->insert_id();
					
					//print_r($createUSERKEY);die;
					//print_r($lastId);die;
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
						BIT39,
						BIT48,
						BIT49,
						BIT122,
						BIT123,
						BIT124,
						BIT125,
						BIT42				
					)
					SELECT TOP 1
						KD_PERUSAHAAN,
						KD_PRODUK,
						'3',
						'0200',
						'".$TRANSDATE."',
						'".$TRANSTIME."',
						'".$createUSERKEY."".$lastId."',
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
						'00',
						BIT48,
						BIT49,
						BIT122,
						BIT123,
						BIT124,
						'Reversal',
						BIT42
					FROM
						temp_iso
					WHERE
						BIT11 = '".$row['audit_number']."'
					AND BIT37 = '".$row['reference_number']."'
					AND USERKEY != '".$createUSERKEY."'
					AND KD_PERUSAHAAN='D001'
					AND KD_PRODUK='D001'
					AND MESSTYPE='0210'
					");
				// jika lebih dari 4 maka langsung Reversal MESSSTAT =1 dan MESSTYPE=0420
				}else {
					//echo"dua";die;
					$cekDuplikasiReversal = $this->dbsw->query("
					select 
					* 
					from 
					temp_iso 
					where 
					BIT11 = '".$row['audit_number']."'
					AND BIT37 = '".$row['reference_number']."'
					AND MESSTYPE='0430'
					");
					
					if ($cekDuplikasiReversal->num_rows() == 0){
						// dibawah ini untuk cek apakah transaksi pengiriman SMS pada Json pernah dikirim atau tidak
						// caranya cek aja bit11 dan bit37 ada atau gak di temp_iso
						$verifikasiJson3 = $this->dbsw->query("select * from temp_iso where BIT11 = '".$row['audit_number']."' AND BIT37 = '".$row['reference_number']."'");
						if ($verifikasiJson3->num_rows() > 0){
							$N_IS_TRUE3= '1';
						}else{
							$N_IS_TRUE3= '5';
						}
						//echo"lebih dari 4";die;
						$dataGagal1 = array (
							//$age = $data['personal']['age'];
							'N_MSISDN'=>$row['msisdn'],
							'S_TANGGAL_KIRIM'=>$row['date'],
							'S_ISI_SMS'=>$row['message'],
							'S_STATUS'=>$row['status'],
							'S_OPERATOR'=>$row['operator'],
							'S_BIT11'=>$row['audit_number'],
							'S_BIT37'=>$row['reference_number'],
							'S_DAY_INSERT'=>$TRANSDATE,
							'N_IS_TRUE'=>$N_IS_TRUE3,
						);
						$this->db->insert('TH_STATUS_SMS',$dataGagal1);
						
						$lastId2 = $this->db->insert_id();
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
						SELECT TOP 1
							KD_PERUSAHAAN,
							KD_PRODUK,
							'1',
							'0420',
							'".$TRANSDATE."',
							'".$TRANSTIME."',
							'".$createUSERKEY."".$lastId2."',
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
						AND KD_PERUSAHAAN='D001'
						AND KD_PRODUK='D001'
						");
					}
				}
			}
		}
	}
	
	public function mcronUlangReversal(){
		$TRANSDATE= date('Ymd');
		$TRANSTIME= gmdate("His", time()+60*60*7);
		$qry1 = $this->dbsw->query("select * from temp_iso where KD_PERUSAHAAN='D001' and KD_PRODUK='D001' and MESSSTAT='9' AND MESSTYPE='0430' AND BIT39 !='00' AND TRANSDATE='$TRANSDATE'");
		foreach ($qry1->result_array() as $row){
		   $KD_PERUSAHAAN = $row['KD_PERUSAHAAN'];
		   $KD_PRODUK = $row['KD_PRODUK'];
		   $BIT11 = $row['BIT11'];
		   $BIT37 = $row['BIT37'];
		   
		   $qry2 = $this->db->query("
			   select 
			   * 
			   from 
			   TH_LOG_REVERSAL 
			   where 
			   KD_PERUSAHAAN='D001' 
			   and KD_PRODUK='D001' 
			   and MESSSTAT='9' AND 
			   MESSTYPE='0430' AND 
			   BIT39 !='00' AND 
			   BIT11='$BIT11' 
			   AND BIT37='$BIT37'
		   ");
			if ($qry2->num_rows() == 0){
				$insertToSw = $this->db->query("
					INSERT INTO TH_LOG_REVERSAL (
						KD_PERUSAHAAN,
						KD_PRODUK,
						MESSSTAT,
						MESSTYPE,
						USERKEY,
						S_NOREK,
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
						BIT39,
						BIT48,
						BIT49,
						CREATED_ON,
						TIME_CREATED		
					)
					SELECT
						KD_PERUSAHAAN,
						KD_PRODUK,
						MESSSTAT,
						MESSTYPE,
						USERKEY,
						REK_DEBT,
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
						BIT39,
						BIT48,
						BIT49,
						'".$TRANSDATE."',
						'".$TRANSTIME."'
					FROM
						[DB_Switching].[dbo].[temp_iso]
					WHERE
						BIT11 = '".$BIT11."'
					AND BIT37 = '".$BIT37."'
					AND KD_PERUSAHAAN='D001'
					AND KD_PRODUK='D001'
					AND MESSSTAT='9'
					AND MESSTYPE='0430'
					AND BIT39 !='00'
					");
					// setelah insert ke TH_LOG_REVERSAL untuk catat maximal 1 x reversal kemudian update pada tabel temp_iso
					// MESSSTAT = 1, MESSTYPE = 0430 ,BIT39 = NULL
					$this->dbsw->query("
						update 
						temp_iso 
						set 
						MESSSTAT='1', 
						MESSTYPE='0420',
						BIT39 = NULL
						WHERE
							BIT11 = '".$BIT11."'
						AND BIT37 = '".$BIT37."'
						AND KD_PERUSAHAAN='D001'
						AND KD_PRODUK='D001'
						AND MESSSTAT='9'
						AND MESSTYPE='0430'
						AND BIT39 !='00'
					");
			}else{
				echo"tdak insert";
			}
		}
	}
	
	public function mcronKrimSmsUlang2(){
		$TRANSDATE= date('Ymd');
		$this->dbsw->query(
		"
		update 
		temp_iso SET 
		bit39 = NULL, 
		MESSSTAT='1',
		MESSTYPE='0200' 
		where 
		KD_PERUSAHAAN='D001' 
		and KD_PRODUK='D001' 
		and TRANSDATE='$TRANSDATE' 
		and BIT39 IS NULL 
		AND MESSSTAT='2' 
		AND MESSTYPE='0200'
		"
		);
	}
	
	/*
	
		UPDATE temp_iso
		SET bit39 = NULL,
		 MESSSTAT = '1',
		 MESSTYPE = '0200'
		WHERE
			KD_PERUSAHAAN = 'D001'
		AND KD_PRODUK = 'D001'
		AND TRANSDATE = '$TRANSDATE'
		AND BIT39 IS NULL
		AND MESSSTAT = '2'
		AND MESSTYPE = '0200'
	*/
	
		public function mdirectReversal(){
		// Untuk kondisi Reversal ubah MESSSTAT =1 dan MESSTYPE=0420
		
		$his = gmdate("His", time()+60*60*7);
		$MILISECOND = round(microtime(true) * 1000);
		$USERKEY1 = substr($MILISECOND,0,4);
		$USERKEY = gmdate("YmdHis", time()+60*60*7);
		
		//$createUSERKEY = 
		
		$TRANSDATE= date('Ymd');
		$TRANSTIME= gmdate("His", time()+60*60*7);
		
		$cekStatusReversal = $this->dbsw->query("
			select * from 
			temp_iso
			WHERE
				BIT39 ='99'
			AND MESSSTAT='5'
			AND MESSTYPE='0210'
			AND TRANSDATE='".$TRANSDATE."'
			AND KD_PERUSAHAAN='D001'
			AND KD_PRODUK='D001'
			AND BIT120 is NULL
		");
		
		if ($cekStatusReversal->num_rows() > 0){
		
			foreach ($cekStatusReversal->result() as $row){
				$BIT121 = $row->BIT121;
				$USERKEY= $row->USERKEY;
				
				//print_r($USERKEY);die;
				// Supaya diproses Reversal oleh Ahmad MESSSTAT=1 dan MESSTYPE = 0420 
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
						BIT97,
						BIT121,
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
						TRANSDATE,
						TRANSTIME,
						'".$USERKEY."".$BIT121."',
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
						BIT97,
						BIT121,
						BIT122,
						BIT123,
						BIT124,
						BIT42
					FROM
						temp_iso
					WHERE
						BIT39 ='99'
					AND MESSSTAT='5'
					AND MESSTYPE='0210'
					AND TRANSDATE='".$TRANSDATE."'
					AND USERKEY = '".$USERKEY."'
					AND KD_PERUSAHAAN='D001'
					AND KD_PRODUK='D001'
					");
				}
			}
		}

}
?>