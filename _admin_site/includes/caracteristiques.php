<!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- Row -->
 <?php	if (isset($_GET['action']) && $_GET['action'] == 'supp' ) {
		supprimerCaracteristiques($_GET['id']);
		  ?>
	<script language="javascript">
	<!--
		window.location = 'index.php?r=caracteristiques';
	-->
	</script>
	<?php } ?>
                <div class="row">
				<div class="col-12">
                        <div class="card">
                            <div class="card-body">
								<div class="row">
                                <div class="col-4">
                                    <h4>Caractéristiques</h4>
                                </div>
                                <div class="col-8 text-right">
                                    <a href="index.php?r=ncaracteristiques" class="btn btn-info">Nouvelle caractéristique</a>
                                </div>
                                <div class="col-8 text-right">
                                    
                                </div>
                                
                                </div>
                                <div class="table-responsive">
                                    <table class="table color-table info-table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Caractéristique</th>
                                                <th>Catégories concernées</th>
                                                <th>Créée par /Date</th>
                                                <th class="text-nowrap">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
								          $requete = 'SELECT * FROM `caracteristiques` ORDER BY `ordre` ASC ';
                                          $resultat = executeRequete($requete);
	                                      $num = mysqli_num_rows($resultat);
		                                  if ($num > 0 ) { 
			                               while ($data = mysqli_fetch_array($resultat))  {
								         ?>
                                            <tr>
                                                <td><?php echo afficheChamp($data['titre']); ?></td>
                                                <td><?php
                                                    $catsCarac = [];
                                                    $resCatsCarac = mysqli_query($connexion, "SELECT cb.titre FROM caracteristiques_categories cc JOIN categories_blog cb ON cb.id = cc.idcategorie WHERE cc.idcaracteristique = " . intval($data['id']) . " ORDER BY cb.ordre ASC, cb.titre ASC");
                                                    if ($resCatsCarac) { while ($rowCatsCarac = mysqli_fetch_assoc($resCatsCarac)) { $catsCarac[] = trim((string) $rowCatsCarac['titre']); } }
                                                    echo !empty($catsCarac) ? htmlspecialchars(implode(', ', $catsCarac), ENT_QUOTES, 'UTF-8') : '<span style="color:#dc2626;font-weight:600;">⚠️ Non assignée</span>';
                                                ?></td>
                                                <td><?php echo auteur_name($data['auteur']); ?><br/><?php echo timestampTDtodate($data['datecreation']); ?></td>
                                                <td class="text-nowrap">
                                                    <a href="index.php?r=mcaracteristiques&id=<?php echo afficheChamp($data['id']); ?>" data-toggle="tooltip" data-original-title="Modifier"> <i class="fa fa-pencil text-inverse m-r-10"></i> </a>
                                                    <a href="index.php?r=valeurcaracteristiques&id=<?php echo afficheChamp($data['id']); ?>&action=add" data-toggle="tooltip" data-original-title="Ajouter valeurs"> <i class="fa fa-list text-inverse m-r-10"></i></a>
                                                    <a href="javascript:void(0);" onclick="confirmGlobalDelete('index.php?r=caracteristiques&id=<?php echo afficheChamp($data['id']); ?>&action=supp')" data-toggle="tooltip" data-original-title="Supprimer"> <i class="fa fa-close text-danger"></i></a>
                                                </td>
                                            </tr>
                                         <?php } ?>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>