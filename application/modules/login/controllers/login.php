<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->db = $this->load->database('dbuser', TRUE);
		//print_r($this->db);die;
		//$this->load->model('login_model');
	}
	
	public function index(){
        $login_page_RSS = "http://localhost/anto/CI-RSS/index.php/login";
        echo '<script>window.location = "'.$login_page_RSS.'"</script>';
    }
	
	
	public function process($USER_ID){
		$correct_ip_address = $_SERVER['REMOTE_ADDR']; 
        // Run the query
        $this->db->where('USER_ID', $USER_ID);
        $this->db->where('SESSION_LOGINFLAG', 1);
        $this->db->where('SESSION_WKIP', $correct_ip_address);
        
        // Run the query
        $query = $this->db->get('tbl_trx_session');
		//print_r($query);die;
        // Let's check if there are any results
        //if($query->num_rows == 1)
        if($query->num_rows == 1)
        {
            // If there is a user, then create session data
            $row = $query->row();
            $data = array(
                   
                    'IDX' => $row->IDX,
                    'USER_ID' => $row->USER_ID,
                    'APP_ID' => $row->APP_ID,
                    'SESSION_WKIP' => $row->SESSION_WKIP,
                    'SESSION_LOGINFLAG' => $row->SESSION_LOGINFLAG,
                    'validated' => true
                    );
			//print_r($data);die;
            $this->session->set_userdata($data);
            
			redirect('dashboard');
            return true;
			//echo"sukses";die;
        }
        // If the previous process did not validate
        // then return false.
        $your_location = "http://localhost/anto/CI-RSS/index.php/login";
        echo '<script>window.location = "'.$your_location.'"</script>';
        return false;
        //echo"gagal";die;
    }

    public function sukses_login(){
        // Load our view to be displayed
        // to the user
        echo"sukses_login";
     }
	
	public function do_logout(){
		$correct_ip_address = $_SERVER['REMOTE_ADDR'];  
		$IDX = $this->session->userdata('IDX');
		$USER_ID = $this->session->userdata('USER_ID');
		$created_on = date('Y-m-d H:i:s');
		$aktivitas = "logout_user";
		//$this->login_model->simpan_log($username,$aktivitas,$correct_ip_address);
		//print_r($username);die;
        $this->session->sess_destroy();
		
		$data=array(
		'SESSION_ENDLOGIN'=>$created_on,
		'SESSION_LOGINFLAG'=>0	
		);
		$this->db->where('USER_ID', $USER_ID);
		$this->db->where('SESSION_LOGINFLAG', 1);
		$this->db->update('tbl_trx_session', $data); 
		
        redirect('http://localhost/anto/CI-RSS/index.php/login');                          
    }
}

/* End of file users.php */
/* Location: ./application/modules/users/controllers/users.php */