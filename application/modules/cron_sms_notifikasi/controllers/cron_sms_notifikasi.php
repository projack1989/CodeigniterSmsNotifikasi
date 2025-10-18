<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cron_sms_notifikasi extends MX_Controller {
	
	function __construct(){
		/* Ini fungsi untuk menjaga agar function2 di bawah ini tidak bisa dijalankan via Browser dan hanya bisa lewat CMD */ 
		/*if (isset($_SERVER['REMOTE_ADDR'])) {
            die('Command Line Only!');
        }*/
		
		parent::__construct();
		$this->load->model('mcron_sms_notifikasi');
	}
	
	public function index(){
		echo"hello";
	}
	
	public function cronReversal(){
		$obj ="http://203.190.243.248/20150513.json";
		$this->mcron_sms_notifikasi->mcronReversal($obj);
	}
	
	// 2015-05-15
	// function di bawah ini untuk mengatasi kirim SMS yang macet karena SW Ahmad gak berjalan dengan semestinya
	// yang akan dikirim SMS Notifikasi adalah jika update dari SW Ahmad pada temp_iso dengan kondisi
	// KD_PERUSAHAAN = 'D001', AND MESSSTAT = '3', AND MESSTYPE = '0200'
	// Yang jadi patokan adalah nilai MESSSTAT harus 3
	// tapi ada beberapa kondisi dimana tidak berjalan seperti di atas dengan kondisi seperti berikut
	// KD_PERUSAHAAN = 'D001', AND MESSSTAT = '2', AND MESSTYPE = '0200', AND BIT39 IS NULL
	// biasanya ini terjadi pada tahap SW Ahmad habis di restart
	// Ini belum selesai, nanti lanjut lg bikin Schedulernya di Windows setelah Reversal(cronReversal) selesai
	public function cronKrimSmsUlang1(){
		$this->mcron_sms_notifikasi->mcronKrimSmsUlang1();
	}
	
	// nanti develop ini untuk mengatasi balikan bit39 dari Metalogic 68,67,63 waktu pertama kali proses 
	// debet Rp 500 untuk biaya kirim SMS
	public function cronKrimSmsUlang2(){
		$this->mcron_sms_notifikasi->mcronKrimSmsUlang2();
	}
	
	// function ini untuk melakukan 1x Reversal ulang karena proses Reversal yang gagal
	// proses Reversal yang berhasil adalah MESSSTAT='00', MESSTYPE='0430', BIT39='00'
	public function cronUlangReversal(){
		$this->mcron_sms_notifikasi->mcronUlangReversal();
	}
	
	public function directReversal(){
		$this->mcron_sms_notifikasi->mdirectReversal();
	}
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */