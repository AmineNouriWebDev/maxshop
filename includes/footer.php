 <!--------------- Footer --------------------->
	
	<footer>

		<div class="footer-widget pt-4">
			<div class="container">
				<div class="row">
	                <div class="col-lg-3 col-md-6 col-sm-12 cl1 text-center">
	                    <div class="info justify-content-center">
	                        <a class="logo" href="<?php echo lienAccueil();?>"><img src="media/site/<?php echo $logo;?>"  class="logo" style="max-width:140px"></a>
	                    </div>
	                    <div  class="align-items-centerrow align-items-center rejoignez-nous">
								<h6 class="mb-4">Nous suivre sur</h6>
								<?php
								   $req  ="SELECT * FROM `social_network` WHERE `etat` = '1' ORDER BY `ordre`";
								   $res  = executeRequete($req);
								   while($data2 = mysqli_fetch_array($res)) {
								?>
								<a href="<?php echo lienSocialNetwork($data2['id']); ?>" role="button" target="_blank"><span><img src="<?php echo photoSocialNetworkSite($data2['id']); ?>" class="img-fluid" style="width:43px;height:43px"></span></a>
								
								<?php } ?>
						</div>
	                </div>
	                <div class="col-lg-3 col-md-6 col-sm-12 cl2">
	                    <div class="info">
	                        <h5 class="title text-uppercase"> Informations </h5>
	                        <nav>
	                         	<ul>
	                                <li>
	                                    <a href="<?php echo lienContenu(2);  ?>"> A propos de Techno plus </a>
	                                </li>
	                                <li>
	                                    <a href="<?php echo lienContenu(3);  ?>"> Liste des chaînes</a>
	                                </li>
	                                <li>
	                                    <a href="<?php echo lienContenu(8);  ?>"> Aide</a>
	                                </li>
	                                <li>
	                                    <a href="<?php echo lienContact();  ?>"> Contactez-nous </a>
	                                </li>
	                            </ul>
	                        </nav>
	                    </div>
	                </div>
	                <div class="col-lg-3 col-md-6 col-sm-12 cl2">
	                    <div class="info">
	                        <h5 class="title text-uppercase"> Boutique</h5>
	                        <nav>
	                         	<ul>
	                         	    <?php
                	                   $type_cond_ft_old = (isset($afficher_abonnements) && $afficher_abonnements == '0') ? " AND `type` != 'A' " : "";
                	                   $req = 'SELECT * FROM `categories_blog` WHERE `etat` = "1" '.$type_cond_ft_old.' ORDER BY `ordre` ASC LIMIT 4';
                	                   $res = executeRequete($req);
                	                    while ($data = mysqli_fetch_array($res)) 
                	                    { 
                	               ?>
	                                <li>
	                                    <a href="<?php echo lienCategorieEquipements($data['link']);  ?>"> <?php echo afficheChamp1($data['titre']); ?> </a>
	                                </li>
	                                <?php } ?>
	                            </ul>
	                        </nav>
	                    </div>
	                </div>
	                <div class="col-lg-3 col-md-6 col-sm-12 cl3">
	                    <div class="info">
	                        <h5 class="title text-uppercase"> Service clients</h5>	
	                        <nav>
	                         	<ul>
	                                <?php $legacy_phone = site_phone(); ?>
	                                <?php if ($legacy_phone !== ''): ?>
	                                <li>
	                                    <a href="<?php echo htmlspecialchars(site_phone_href($legacy_phone)); ?>"><img src="dist/img/telephone.png"/> <p class="phone"><?php echo htmlspecialchars($legacy_phone); ?></p></a>
	                                </li>
	                                <?php endif; ?>
	                                <?php $legacy_email = site_email(); ?>
	                                <?php if ($legacy_email !== ''): ?>
	                                <li>
	                                    <a href="mailto:<?php echo htmlspecialchars($legacy_email); ?>"><img src="dist/img/email.png"/> <p class="mail"><?php echo htmlspecialchars($legacy_email); ?></p></a>
	                                </li>
	                                <?php endif; ?>
	                            </ul>
	                        </nav>
	                    </div>
	                </div>
            	</div>
			</div>
		</div>
		<div class="pied-page">
			<div class="container">
				<div class="row align-items-center">	
    				<div class="col-sm-6 text-left">				
    					<p style="font-size: 12px;"><?php echo $copyright; ?>  </p>
    				</div>
    				<div class="col-sm-6 text-right" style="display:flex; justify-content:flex-end; gap:10px; align-items:center;">
    				    <span style="font-size: 13px; font-weight: 600; color: #777; text-transform: uppercase;">
                            <i class="fa fa-lock" style="margin-right:4px; color: var(--shop-primary, #5a31f4);"></i> Paiement sécurisé
                        </span>
                        <span style="width: 1px; height: 18px; background: #ddd; margin: 0 5px;"></span>
    				    <?php
    				        $req_pay = "SELECT * FROM `moyens_paiement` WHERE `etat` = '1' AND `type` = '1' ORDER BY `id`";
    				        $res_pay = executeRequete($req_pay);
    				        if ($res_pay) {
    				            while ($pay = mysqli_fetch_array($res_pay)):
    				              if (!empty($pay['url'])):
    				          ?>
    				              <img src="media/paiement/<?php echo $pay['url']; ?>" alt="<?php echo htmlspecialchars($pay['moyen']); ?>" title="<?php echo htmlspecialchars($pay['moyen']); ?>" class="img-fluid" style="max-height:30px;">
    				          <?php 
    				              endif;
    				            endwhile; 
    				        }
    				    ?>
    				</div>
				</div>
			
			</div>
		</div>
		<a id="scrollUP" href="#top" style="position: fixed; z-index: 2147483647; display: block;"><i class="fa fa-angle-up"></i></a>
	</footer>
	<!--------------- Fin Footer ---------------->