<!-- start: Main Menu -->
			<div id="sidebar-left" class="span2">
				<div class="nav-collapse sidebar-nav">
					<ul class="nav nav-tabs nav-stacked main-menu">
					<?php 
							foreach($getMenu as $menu):
							$ID_MENU = $menu->ID_MENU; 
							$IS_ALLOW_ID_MENU_CHILD = $menu->IS_ALLOW_ID_MENU_CHILD;
							$IS_HAVE_CHILD = $menu->IS_HAVE_CHILD;
							// Jika punya menu Child
							if($IS_HAVE_CHILD == 1){
					?> 
						<li>
							<a class="dropmenu" href="#"><i class=""></i><span class=""> <?php echo $menu->NAMA_MENU; ?></span><!--<span class="label label-important"> 3 </span>--></a>
							<ul>
								<?php //$groupName = $this->session->userdata('GROUP_NAME'); ?>
								<?php $em = mgetChild($ID_MENU); ?>
								<?php foreach($em->result() as $e): ?>
								<?php $URL_MENU = $e->URL_MENU; ?>
								<li><a class="submenu" href="<?php echo base_url('index.php/'.$URL_MENU); ?>"><i class="icon-file-alt"></i><span class=""><?php echo $e->NAMA_MENU; ?></span></a></li>
								<?php endforeach; ?>
							</ul>	
						</li>
					<?php 
							// Jika tidak punya menu child
							}else{ ?>
							<li><a href="<?php echo $menu->URL_MENU; ?>"><i class=""></i><span class=""> <?php echo $menu->NAMA_MENU; ?></span></a></li>
					<?php } endforeach; ?>
					</ul>
				</div>
			</div>
			<!-- end: Main Menu -->