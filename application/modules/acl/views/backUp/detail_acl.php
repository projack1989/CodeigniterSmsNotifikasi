<link href="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
        <link href="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet" media="screen">
        <link href="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/vendors/easypiechart/jquery.easy-pie-chart.css" rel="stylesheet" media="screen">
        <link href="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/assets/styles.css" rel="stylesheet" media="screen">
        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
            <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/vendors/modernizr-2.6.2-respond-1.1.0.min.js"></script>
		<link href="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/assets/DT_bootstrap.css" rel="stylesheet" media="screen">
<div class="row-fluid">
                        <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                                <div class="muted pull-left">Setting User Role</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
                                    
  									<table class="table table-responsive table-striped">
									  <thead>
											<tr><th>Menu Utama</th><th>Sub Menu</th><th><center>Proses</center></th></tr>
										</thead>
										<tbody>
										<?php 
											$no = 1;
											foreach($getAllMenu as $data): 
											$ID_MENU = $data->ID_MENU; 
										?>
											<tr class="clickable" data-toggle="collapse" data-target=".row2">
												<td><i class="glyphicon glyphicon-plus"><?php echo $data->NAMA_MENU; ?></i></td>
												<td></td>
												<td>
												<center>
												<!--
												<input type="hidden" name="ID_MENU[]" value="<?php echo $data->ID_MENU; ?>">
												<select class="span6 m-wrap" name="remarks_parent[]">
	
													<option value="1">Tampil</option>
													<option value="0">Sembunyi</option>
												</select>-->
												<form method="post" action="<?php echo site_url('acl/simpan_setting_acl') ?>" id="validate_input_sima" class="form-horizontal">
												<input name="ID_MENU" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $data->ID_MENU; ?>">
												<input name="Group_NAME" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $Group_NAME; ?>">
												<button name="setViewHeader" class="btn btn-primary setAcl" value="1"><i class="icon-eye-open"></i> View</button>
												<button name="setHideHeader" class="btn btn-danger setAcl" value="0"><i class="icon-eye-open"></i> Hide</button>
												<img id="loader2" src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/images/loaders/loader3.gif" style="display:none" />
												</form>
												<!--<input name="remarks_parent[<?php echo $no++; ?>]" class="uniform_on" type="radio" id="optionsCheckbox" value="1"> Show  <input name="remarks_parent[<?php echo $no++; ?>]" class="uniform_on" type="radio" id="optionsCheckbox" value="0"> Hide-->
												</center>
												</td>  
												
											</tr>
										<?php $em = mgetSubMenu($ID_MENU); ?>
										<?php foreach($em->result() as $e): ?>
										<?php $URL_MENU = $e->URL_MENU; ?>
											<tr class="collapse row2">
												<td></td>
												<td><?php echo $e->NAMA_MENU; ?></td>
												<td>
												<center>
												<form method="post" action="<?php echo site_url('acl/simpan_setting_acl_sub_menu') ?>" id="validate_input_sima" class="form-horizontal">
												<input name="ID_MENU_CHILD" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $e->ID_MENU_CHILD; ?>">
												<input name="ID_MENU" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $e->ID_MENU; ?>">
												<input name="Group_NAME" class="uniform_on" type="hidden" id="optionsCheckbox" value="<?php echo $Group_NAME; ?>">
												<button name="setViewHeader" class="btn btn-success setAcl" value="1"><i class="icon-eye-open"></i> View</button>
												<button name="setHideHeader" class="btn btn-warning setAcl" value="0"><i class="icon-eye-open"></i> Hide</button>
												<img id="loader2" src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/images/loaders/loader3.gif" style="display:none" />
												</form>
												<!--
												<center>
												<select class="span6 m-wrap" name="remarks_child_menu[]">
													
													<option value="1">Tampil</option>
													<option value="0">Sembunyi</option>
												</select>
												-->
												<!--<input name="remarks_child_menu[]" class="uniform_on" type="checkbox" id="optionsCheckbox" value="1">-->
												</center>
												</td>  
												
											</tr>
										<?php endforeach; ?>
										<?php endforeach; ?>
										
										</tbody>
									</table>
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
					
					<script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/vendors/jquery-1.9.1.js"></script>
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/vendors/datatables/js/jquery.dataTables.min.js"></script>


        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/assets/scripts.js"></script>
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/assets/DT_bootstrap.js"></script>
        <script>
        $(function() {
            
        });
		
		/*$(".setAcl").click(function(){
		  alert("The paragraph was clicked.");
		});*/
		/*
		$(".setAcl").click(function(){
		var get = $(this).attr('.setAcl');
		alert(get);
			$.ajax({
				type: "POST",
				//url: "index.php",
				dataType: "json",
				data: JSON.stringify({ get: get }),
				success: function(msg){
					$('.answer').html(msg);
				}
			});
		});
		*/
        </script>