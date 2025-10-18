<?php

	function test($case_no){
		$ci = &get_instance();
		echo $case_no;
	}

	
	function mgetSubMenu($ID_MENU){
		$ci = &get_instance();
		$sql = $ci->db->select('TMD.NAMA_MENU,TMD.URL_MENU,TMD.ISTATUS,TMD.ID_MENU_CHILD,TM.ID_MENU')
		->from('TM_MENU TM')
		->join('TD_MENU_CHILD TMD','TM.ID_MENU = TMD.PARENT_ID')
		->where('TM.ID_MENU = TMD.PARENT_ID')
		->where("TMD.PARENT_ID = '$ID_MENU'")
		->where("TMD.ISTATUS = '1'")
		->get();
		return $sql;
	}
	
	function mgetChild($ID_MENU){
		$ci = &get_instance();
		$groupName = $ci->session->userdata('GROUP_NAME');
		$sql = $ci->db->select('*')
		->from('TM_ACL TMA')
		->join('TD_MENU_CHILD TMD','TMD.ID_MENU_CHILD = TMA.ID_MENU_CHILD')
		->where('TMA.ID_MENU',$ID_MENU)
		->where("TMA.GROUP_NAME",$groupName)
		->where("TMA.IS_ALLOW_ID_MENU_CHILD",1)
		->get();
		return $sql;
	}
	
	function mgetHpTerdaftar($getHpTerdaftar,$S_NOREK){
		$ci = &get_instance();
		$ci->dwh = $ci->load->database('dwh', TRUE);
		//print_r($S_NOREK);die;
		//$test = $getHpTerdaftar;
		/*
		$arr = array('Hello','World!','Beautiful','Day!');
		print_r($arr);
		echo implode(" ",$arr)."<br>";
		echo implode("+",$arr)."<br>";
		echo implode("-",$arr)."<br>"; 
		echo implode("X",$arr);
		die;
		*/
		//$abc = 123;
		//$newarray = implode(",", $getHpTerdaftar);
		$newarray2 = implode("','", $getHpTerdaftar);
		//$newarray3 = explode(",", $newarray2);
		//$implodeArray = array($getHpTerdaftar);
		//$explodeArray = explode(" ",$implodeArray);
		//print_r($newarray2);die;
		//print_r($data['getHpTerdaftar']);die;
		//$arrayNoHp = $N_NO_HP;
		//$getHpTerdaftar = explode(" ",$getHpTerdaftar);
		//print_r(array_chunk($getHpTerdaftar,2));die;
		//$getHp = implode($getHpTerdaftar,",");
		$groupName = $ci->session->userdata('GROUP_NAME');
		
		
		$sql = $ci->dwh->select("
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
			a.ACCTNO = '$S_NOREK'
			and b.cfeadd not in ('$newarray2');
		")->get();
		return $sql;
		
		/*
		$sql = "select a.acctnor,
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
			a.ACCTNO = '200002001849458'
			and b.cfeadd not in ($newarray)"; 
        $query = $ci->db->query($sql);
        $row = $query->result();*/
	}
	
	
	function cekAcl($GROUP_NAME){
		$ci = &get_instance();
		$cekAcl = $ci->db->select('count(*)')->from('TM_ACL TMA')->where("TMA.GROUP_NAME = '$GROUP_NAME'")->where("TMA.ISTATUS = '1'")->get();
		return $cekAcl;
	}
	
	function mgetStatusTmMenu($ID_MENU,$Group_NAME){
		$ci = &get_instance();
		$sql = $ci->db->select('COUNT(*) AS jumlah')
		->from('TM_ACL TMA')
		->where("TMA.GROUP_NAME = '$Group_NAME'")
		->where("TMA.ID_MENU = '$ID_MENU'")
		->where("TMA.IS_ALLOW_ID_MENU",1)
		->where("TMA.ID_MENU_CHILD IS NULL")
		->where("TMA.ISTATUS = '1'")
		->get();
		return $sql;
	}
	
	function mgetStatusTmAcl($ID_MENU_CHILD,$Group_NAME){
		$ci = &get_instance();
		$sql = $ci->db->select('COUNT(*) AS jumlah')
		->from('TM_ACL TMA')
		->where("TMA.GROUP_NAME = '$Group_NAME'")
		->where("TMA.ID_MENU_CHILD = '$ID_MENU_CHILD'")
		->where("TMA.IS_ALLOW_ID_MENU_CHILD",1)
		->where("TMA.ISTATUS = '1'")
		->get();
		return $sql;
	}
	