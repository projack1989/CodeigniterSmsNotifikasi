<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mmaster');
		//$this->load->library('datatables');
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		$this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
		//if (!$this->input->is_cli_request()) show_error('Direct access is not allowed');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index()
	{
		$GROUP_NAME = $this->session->userdata('GROUP_NAME');
		//print_r($GROUP_NAME);die;
		if($GROUP_NAME == "DACON"){
			redirect('acl/acl_dacon/');
		}else{
			$data['getMenu'] = $this->mmenu->mgetMenu();
			//print_r($data['getMenu']);die;
			$this->template->load('template', 'dashboard',$data);
			//$this->load->view('dashboard',$data);
		}
	}
	
	public function test_template()
	{
		//$data['getMenu'] = $this->mmenu->mgetMenu();
		$this->load->view('test_template');
		//$this->load->view('dashboard',$data);
	}
	
	public function test(){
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
		echo $random_use;
	}
	
	public function testJson(){
		
			// ini testing baca data Json untuk keperluan reversal
			//$url ="http://203.190.243.248/20150325.json";
			$obj ="http://203.190.243.248/20150410.json";
			//$data = $this->curl->simple_get($url);
			//$api = file_get_contents($url);
			//$obj = json_decode($api);
			$this->mmaster->mtestJson($obj);
			//print_r($obj);
		
	}
	
	public function cekTltx(){
		$this->load->view('import_excel');
	}
	
	function save_import_excel(){
	$created_on = date('Y-m-d H:i:s');
		if ($this->input->post('save')) {
		    $fileName = $_FILES['import']['name'];
			$config = array(
				'upload_path'=>'./excel/',
				'file_name'=> $fileName,
				'allowed_types'=>'*',
				'max_size'=> 10000
				
			);
			
			//print_r($config);die;
			$this->load->library('upload');
			$this->upload->initialize($config);

			if(! $this->upload->do_upload('import') ){
				$errMsg = $this->upload->display_errors();
				$this->session->set_flashdata('message', 
				'
				<div class="alert alert-success alert-dismissable">
					<i class="fa fa-check"></i>
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<b>Gagal Upload File'.$errMsg.'</b> 
				</div>
				');
				redirect('dashboard/cekTltx');
				//echo"gagal";die;
				//$this->upload->display_errors();die;
			}else{
				//echo"berhasil";die;
				$media = $this->upload->data('import');
				$inputFileName = './excel/'.$fileName;
				//print_r($inputFileName);die;
				//  Read your Excel workbook
				try {
					$inputFileType = IOFactory::identify($inputFileName);
					$objReader = IOFactory::createReader($inputFileType);
					$objPHPExcel = $objReader->load($inputFileName);
				} catch(Exception $e) {
					die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
				}

				//  Get worksheet dimensions
				$sheet = $objPHPExcel->getSheet(0);
				$highestRow = $sheet->getHighestRow();
				$highestColumn = $sheet->getHighestColumn();
				//PHPExcel_Shared_Date::ExcelToPHP();
				//  Loop through each row of the worksheet in turn
				for ($row = 1; $row <= $highestRow; $row++){  				//  Read a row of data into an array 				
					$rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
											NULL,
											TRUE,
											FALSE);
					//  Insert row data array into your database of choice here
					
					$data = array(
							"S_DORC"=>  $rowData[0][0],
							"S_KETERANGAN"=> $rowData[0][1]
					);
					//print_r($data);die;
					$cek = $this->db->query("select * from TM_TEMPLATE_SMS WHERE S_AUXTRC='".$data['S_DORC']."'");
					
					// Jika TXTX atau S_AUXTRC sudah ada pada tabel TM_TEMPLATE_SMS
					if ($cek->num_rows() > 0){
						$row1 = array(
							"S_DORC"=>  $rowData[0][0],
							"S_KETERANGAN"=> $rowData[0][1],
							"N_STATUS"=> 1
						);
						$this->db->insert("TM_CEK_TLTX",$row1);
					// Jika TXTX atau S_AUXTRC belum ada pada tabel TM_TEMPLATE_SMS
					}else{
						$row2 = array(
							"S_DORC"=>  $rowData[0][0],
							"S_KETERANGAN"=> $rowData[0][1],
							"N_STATUS"=> 2
						);
						$this->db->insert("TM_CEK_TLTX",$row2);
						
						$rowC = array(
							"S_JENISTRANS"=> 1,
							"S_AUXTRC"=>  $rowData[0][0],
							"S_KETERANGAN"=> $rowData[0][1],
							"S_DORC"=> 'C',
							"N_HAVE_DETAIL"=> '0',
							"CREATED_ON"=> date('Y-m-d'),
							"CREATED_BY"=> '111',
							"N_BILLPAYMENT"=> '0',
							"N_STATUS"=> '1'							
						);
						$this->db->insert("TM_TEMPLATE_SMS",$rowC);
						
						$rowD = array(
							"S_JENISTRANS"=> 2,
							"S_AUXTRC"=>  $rowData[0][0],
							"S_KETERANGAN"=> $rowData[0][1],
							"S_DORC"=> 'D',
							"N_HAVE_DETAIL"=> '0',
							"CREATED_ON"=> date('Y-m-d'),
							"CREATED_BY"=> '111',
							"N_BILLPAYMENT"=> '0',
							"N_STATUS"=> '1'							
						);
						$this->db->insert("TM_TEMPLATE_SMS",$rowD);
						
					}
				}
			}
			redirect('dashboard/cekTltx');
		}
	}
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */