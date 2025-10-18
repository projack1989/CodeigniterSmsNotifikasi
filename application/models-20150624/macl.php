<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Macl extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbuser = $this->load->database('dbuser', TRUE);
    }
	
	public function mgetAllMenu(){
		$this->db->select ("*");
		$this->db->from("TM_MENU");
		$this->db->where("ISTATUS","1");
		$query = $this->db->get();
		return $query->result();
	}
	
	public function msimpan_setting_acl(){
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
		// end create unique key
	
		$Group_NAME = $this->input->post('Group_NAME');
		$ID_MENU = $this->input->post('ID_MENU');
		
		$setViewHeader = $this->input->post('setViewHeader');
		$setHideHeader = $this->input->post('setHideHeader');
		
		if($setViewHeader == 1){
			
			$cekMenu = $this->db->query("select * from TM_ACL TMA where TMA.Group_NAME = '$Group_NAME' and TMA.ID_MENU = '$ID_MENU'");
			//print_r($cekMenu);die;
			if ($cekMenu->num_rows() > 0){
				$data = array(
					'IS_ALLOW_ID_MENU' => 1,
					'IS_ALLOW_ID_MENU_CHILD' => 1
				);
				//print_r($data);
				$this->db->where('Group_NAME',$Group_NAME);
				$this->db->where('ID_MENU',$ID_MENU);
				$this->db->update('TM_ACL',$data);
			}else{
				$data = array(
					'UNIQUE_ID' => $random_use,
					'Group_NAME' => $Group_NAME,
					'ID_MENU' => $ID_MENU,
					'IS_ALLOW_ID_MENU' => 1,
					'IS_ALLOW_ID_MENU_CHILD' => 1,
					'ISTATUS' => 1
				);
				$this->db->insert('TM_ACL',$data);
			}
		}elseif($setHideHeader == 0){
			
			$data = array(
				'IS_ALLOW_ID_MENU' => 0,
				'IS_ALLOW_ID_MENU_CHILD' => 0
			);
			$this->db->where('Group_NAME',$Group_NAME);
			$this->db->where('ID_MENU',$ID_MENU);
			$this->db->update('TM_ACL',$data);
		}else{
			exit();
		}
		
	}
	
	public function msimpan_setting_acl_sub_menu(){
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
		// end create unique key
		
		$Group_NAME = $this->input->post('Group_NAME');
		$ID_MENU_CHILD = $this->input->post('ID_MENU_CHILD');
		$ID_MENU = $this->input->post('ID_MENU');
		
		$setViewHeader = $this->input->post('setViewHeader');
		$setHideHeader = $this->input->post('setHideHeader');
		
		if($setViewHeader == 1){
		
			$cekMenu = $this->db->query("select * from TM_ACL TMA where TMA.Group_NAME = '$Group_NAME' and TMA.ID_MENU_CHILD = '$ID_MENU_CHILD'");
			//print_r($cekMenu);die;
			
			if ($cekMenu->num_rows() > 0){
				$data = array(
					'IS_ALLOW_ID_MENU_CHILD' => 1
				);
				//print_r($data);
				$this->db->where('Group_NAME',$Group_NAME);
				$this->db->where('ID_MENU_CHILD',$ID_MENU_CHILD);
				$this->db->update('TM_ACL',$data);
			}else{
				$data = array(
					'UNIQUE_ID' => $random_use,
					'Group_NAME' => $Group_NAME,
					'ID_MENU' => $ID_MENU,
					'ID_MENU_CHILD' => $ID_MENU_CHILD,
					'IS_ALLOW_ID_MENU' => 1,
					'IS_ALLOW_ID_MENU_CHILD' => 1,
					'ISTATUS' => 1
				);
				//print_r($data);die;
				$this->db->insert('TM_ACL',$data);
			}
		}elseif($setHideHeader == 0){
			
			$data = array(
				'IS_ALLOW_ID_MENU_CHILD' => 0
			);
			$this->db->where('Group_NAME',$Group_NAME);
			$this->db->where('ID_MENU_CHILD',$ID_MENU_CHILD);
			$this->db->update('TM_ACL',$data);
		}else{
			exit();
		}
		
	}
	
	
}
?>