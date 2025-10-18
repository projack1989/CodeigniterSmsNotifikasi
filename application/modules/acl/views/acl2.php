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
<div class="span12" id="content">   
				<?php echo $this->session->flashdata('message');?>
					<div class="row-fluid">
                        <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                                <div class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
                                    
  									<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example">
										<thead>
											<tr>
												<th>Nomor</th>
												<th>Group Name</th>
												<th>Group Description</th>
												<th><center>Proses</center></th>
											</tr>
										</thead>
										<tbody>
										<?php 
										$no=1;
										foreach($getGroupUser as $row): ?>
											<tr>
												<td><?php echo $no++; ?></td>
												<td><?php echo $row->Group_NAME; ?></td>
												<td><?php echo $row->Group_DESCRIPTION; ?></td>
												<td><a href="<?php echo base_url('index.php/acl/detail_acl/'.$row->Group_NAME); ?>"/><center><button class="btn btn-info">Setting Role</button></center></a></td>
											</tr>
										<?php endforeach; ?>
										</tbody>
									</table>
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
				</div>
				
				<script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/vendors/jquery-1.9.1.js"></script>
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/vendors/datatables/js/jquery.dataTables.min.js"></script>


        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/assets/scripts.js"></script>
        <script src="<?php echo base_url('template_admin2/Bootstrap-Admin-Theme-master'); ?>/assets/DT_bootstrap.js"></script>
        <script>
        $(function() {
            
        });
        </script>