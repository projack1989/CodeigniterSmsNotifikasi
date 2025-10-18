<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
 
class Mmenu extends CI_Model{

    function __construct(){
        parent::__construct();
    }

	public function mgetMenu(){
		$groupName = $this->session->userdata('GROUP_NAME');
		$this->db->select ("DISTINCT(TMA.ID_MENU),TMU.NAMA_MENU,TMU.URL_MENU,TMU.IS_HAVE_CHILD,TMA.IS_ALLOW_ID_MENU_CHILD,TMU.IS_HAVE_CHILD");
		$this->db->from("TM_MENU TMU");
		$this->db->join(" TM_ACL TMA","TMA.ID_MENU = TMU.ID_MENU");
		$this->db->where("TMU.ISTATUS","1");
		$this->db->where("TMA.GROUP_NAME",$groupName);
		$this->db->where("TMA.IS_ALLOW_ID_MENU",1);
		$this->db->where("TMA.IS_ALLOW_ID_MENU_CHILD",1);
		//$this->db->where("TMA.ISTATUS",1);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function mgetChild($id_menu){
		$query = $this->db->query("
		SELECT
			tmenu_child.nama_menu,
			tmenu_child.parent_id
		FROM
			tmenu,
			tmenu_child
		WHERE
			tmenu.id_menu = tmenu_child.parent_id
		AND tmenu_child.parent_id = '$id_menu'
		");
		return $query->result();
	}
	
	
}
?>