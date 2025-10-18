						<ul class="nav">
							<?php 
							foreach($getMenu as $menu):
							$ID_MENU = $menu->ID_MENU; 
							$IS_ALLOW_ID_MENU_CHILD = $menu->IS_ALLOW_ID_MENU_CHILD;
							$IS_HAVE_CHILD = $menu->IS_HAVE_CHILD;
							// Jika punya menu Child
							if($IS_HAVE_CHILD == 1){
							?> 
                            <li class="dropdown">
                                <a href="" role="button" class="dropdown-toggle" data-toggle="dropdown"><?php echo $menu->NAMA_MENU; ?> <i class="caret"></i>

                                </a>
                                <ul class="dropdown-menu">
								<?php //$groupName = $this->session->userdata('GROUP_NAME'); ?>
								<?php $em = mgetChild($ID_MENU); ?>
								<?php foreach($em->result() as $e): ?>
								<?php $URL_MENU = $e->URL_MENU; ?>
                                    <li>
                                        <a tabindex="-1" href="<?php echo base_url('index.php/'.$URL_MENU); ?>"><?php echo $e->NAMA_MENU; ?></a>
                                    </li>
								<?php endforeach; ?>
                                </ul>
                            </li>
							<?php 
							// Jika tidak punya menu child
							}else{ ?>
							<li>
                                <a href="<?php echo base_url('index.php/'.$menu->URL_MENU); ?>"><?php echo $menu->NAMA_MENU; ?></a>
                            </li>
							<?php } endforeach; ?>
                            
                        </ul>