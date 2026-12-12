    <script src="assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<!-- This is data table -->
    <script src="../assets/plugins/datatables/jquery.dataTables.min.js"></script>
    
    <script src="../assets/plugins/datatables/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="../assets/plugins/datatables/js/buttons.html5.min.js"></script>
    <script src="../assets/plugins/datatables/js/buttons.print.min.js"></script>
    
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="js/sidebarmenu.js"></script>
    <!--stickey kit -->
    <script src="../assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="../assets/plugins/sparkline/jquery.sparkline.min.js"></script>
    <!--ckeditor -->
     <script src="https://cdn.ckbox.io/ckbox/2.4.0/ckbox.js"></script>

        <script type="importmap">
            {
                "imports": {
                    "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.0/ckeditor5.js",
                    "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.0/",
                    "ckeditor5-premium-features": "https://cdn.ckeditor.com/ckeditor5-premium-features/42.0.0/ckeditor5-premium-features.js",
                    "ckeditor5-premium-features/": "https://cdn.ckeditor.com/ckeditor5-premium-features/42.0.0/"
                }
            }
        </script>
        <script type="module">
            // This sample still does not showcase all CKEditor 5 features (!)
            // Visit https://ckeditor.com/docs/ckeditor5/latest/features/index.html to browse all the features.
            import {
                ClassicEditor,
                Autoformat,
                Bold,
                Italic,
                Underline,
                BlockQuote,
                Base64UploadAdapter,
                CloudServices,
                CKBox,
                CKBoxImageEdit,
                Essentials,
                FindAndReplace,
                Font,
                Heading,
                Image,
                ImageCaption,
                ImageResize,
                ImageStyle,
                ImageToolbar,
                ImageUpload,
                PictureEditing,
                Indent,
                IndentBlock,
                Link,
                List,
                MediaEmbed,
                Mention,
                Paragraph,
                PasteFromOffice,
                SourceEditing,
                Table,
                TableColumnResize,
                TableToolbar,
                TextTransformation,
                HtmlEmbed,
                CodeBlock,
                RemoveFormat,
                Code,
                SpecialCharacters,
                HorizontalLine,
                PageBreak,
                TodoList,
                Strikethrough,
                Subscript,
                Superscript,
                Highlight,
                Alignment
            } from 'ckeditor5';

            import {
                ExportPdf,
                ExportWord
            } from 'ckeditor5-premium-features';

            const createEditor = ( selector ) => {
                const element = document.querySelector( selector );
                if ( !element ) {
                    return;
                }

                ClassicEditor.create( element, {
                    plugins: [
                        Autoformat,
                        BlockQuote,
                        Bold,
                        CloudServices,
                        CKBox,
                        Essentials,
                        FindAndReplace,
                        Font,
                        Heading,
                        Image,
                        ImageCaption,
                        ImageResize,
                        ImageStyle,
                        ImageToolbar,
                        ImageUpload,
                        Base64UploadAdapter,
                        Indent,
                        IndentBlock,
                        Italic,
                        Link,
                        List,
                        MediaEmbed,
                        Mention,
                        Paragraph,
                        PasteFromOffice,
                        PictureEditing,
                        SourceEditing,
                        Table,
                        TableColumnResize,
                        TableToolbar,
                        TextTransformation,
                        Underline,
                        HtmlEmbed,
                        CodeBlock,
                        RemoveFormat,
                        Code,
                        SpecialCharacters,
                        HorizontalLine,
                        PageBreak,
                        TodoList,
                        Strikethrough,
                        Subscript,
                        Superscript,
                        Highlight,
                        Alignment,
                        CKBoxImageEdit,
                        ExportPdf,
                        ExportWord
                    ],
                    toolbar: {
                        items: [
                            'undo', 'redo',
                            '|',
                            'sourceEditing',
                            '|',
                            'exportPDF','exportWord',
                            '|',
                            'findAndReplace', 'selectAll',
                            '|',
                            'heading',
                            '|',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor',
                            '-',
                            'bold', 'italic', 'underline',
                            {
                                label: 'Formatting',
                                icon: 'text',
                                items: [ 'strikethrough', 'subscript', 'superscript', 'code', '|', 'removeFormat' ]
                            },
                            '|',
                            'specialCharacters', 'horizontalLine', 'pageBreak',
                            '|',
                            'link', 'insertImage', 'ckbox', 'ckboxImageEdit', 'insertTable',
                            {
                                label: 'Insert',
                                icon: 'plus',
                                items: [ 'highlight', 'blockQuote', 'mediaEmbed', 'codeBlock', 'htmlEmbed' ]
                            },
                            'alignment',
                            '|',
                            'bulletedList', 'numberedList', 'todoList',
                            {
                                label: 'Indents',
                                icon: 'plus',
                                items: [ 'outdent', 'indent' ]
                            }
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    image: {
                        resizeOptions: [
                            {
                                name: 'resizeImage:original',
                                label: 'Default image width',
                                value: null
                            },
                            {
                                name: 'resizeImage:50',
                                label: '50% page width',
                                value: '50'
                            },
                            {
                                name: 'resizeImage:75',
                                label: '75% page width',
                                value: '75'
                            }
                        ],
                        toolbar: [
                            'imageTextAlternative',
                            'toggleImageCaption',
                            '|',
                            'imageStyle:inline',
                            'imageStyle:wrapText',
                            'imageStyle:breakText',
                            '|',
                            'resizeImage'
                        ],
                    },
                    link: {
                        addTargetToExternalLinks: true,
                        defaultProtocol: 'https://'
                    },
                    table: {
                        contentToolbar: [ 'tableColumn', 'tableRow', 'mergeTableCells' ],
                    },
                    ckbox: {
                        tokenUrl: 'https://api.ckbox.io/token/demo',
                        theme: 'lark'
                    }
                } )
                .then( ( editor ) => {
                    window.editor = editor;
                } )
                .catch( ( error ) => {
                    console.error( error.stack );
                } );
            };

            createEditor( '#editor1' );
            createEditor( '#editor2' );
            createEditor( '#editor3' );
            createEditor( '#editor4' );
            createEditor( '#editor5' );
            createEditor( '#editor6' );
            

        </script>

    <!--Custom JavaScript -->
    <script src="js/custom.min.js"></script>
    
    <script src="../assets/plugins/moment/moment.js"></script>
    <script src="../assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="../assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="../assets/plugins/bootstrap-datepicker/bootstrap-datepicker.fr.js"></script>
    <script src="../assets/plugins/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    
    <script>
        jQuery(document).ready(function() {
            // For select 2
            $(".select2").select2({
                placeholder:"-- Séléctionnez --"
            });
        });
    </script>
    
	
    <script>

        function getCaracteristique() {
            
            var opt = $("#mySelect2").val();
                
                $.ajax({
                  type: "POST",
                  url: "includes/get_caracteristique.php?id=<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?>",
                  data: 'id_carac=' + opt,
                  success: function(data){
                    var $select = $("#list-carac");
                    // Destroy Select2 before replacing HTML
                    if ($select.data('select2')) { $select.select2('destroy'); }
                    $select.html(data);
                    // Force native select to respect 'selected' attrs
                    $select.find('option[selected]').each(function() { this.selected = true; });
                    // Re-init Select2
                    $select.select2({ placeholder: '-- Séléctionnez --' });
                    $select.trigger('change');
                  }
                });
        }
        
        jQuery(document).ready(function() {
            var opt = $("#mySelect2").val();
            $.ajax({
                  type: "POST",
                  url: "includes/get_caracteristique.php?id=<?php echo isset($_GET['id']) ? intval($_GET['id']) : 0; ?>",
                  data: 'id_carac=' + opt,
                  success: function(data){
                    var $select = $("#list-carac");
                    // Destroy Select2 before replacing HTML
                    if ($select.data('select2')) { $select.select2('destroy'); }
                    $select.html(data);
                    // Force native select to respect 'selected' attrs from PHP
                    $select.find('option[selected]').each(function() { this.selected = true; });
                    // Re-init Select2
                    $select.select2({ placeholder: '-- Séléctionnez --' });
                    $select.trigger('change');
                    // Dispatch a custom event so modifier_produits.php knows the list is ready
                    document.dispatchEvent(new Event('carac-list-ready'));
                  }
                });
        });
    </script>
    <script>
    // Produit (ajout / modification) : la marque et les caractéristiques
    // proposées suivent la catégorie choisie (marques de la catégorie
    // parente ; caractéristiques affectées à la catégorie ou à ses parentes).
    jQuery(document).ready(function() {
        var $catP = jQuery('#select1[name="categorie"]');
        var $marqueP = jQuery('#select2[name="marque"]');
        if (!$catP.length || !$marqueP.length) { return; }

        function chargerMarquesProduit(idcategorie) {
            var prev = $marqueP.val();
            jQuery.ajax({
                url: 'ajax_marques_par_categorie.php', type: 'GET',
                data: { idcategorie: idcategorie }, dataType: 'json',
                success: function(resp) {
                    if (!resp || resp.status !== 'success') { return; }
                    var html = '<option value="0">-- Sélectionner --</option>';
                    jQuery.each(resp.marques, function(i, m) {
                        html += '<option value="' + m.id + '">' + jQuery('<span>').text(m.raison).html() + '</option>';
                    });
                    $marqueP.html(html);
                    if (prev && prev !== '0' && $marqueP.find('option[value="' + prev + '"]').length) { $marqueP.val(prev); }
                    var hint = document.getElementById('marqueProduitHint');
                    if (hint) {
                        var lien = '<a href="index.php?r=categoriesMarques&id=' + (resp.idcategorie_root || idcategorie) + '">Gérer les liaisons</a>';
                        if (idcategorie <= 0) { hint.textContent = ''; }
                        else if (resp.source === 'liaison') { hint.innerHTML = resp.nb + ' marque(s) de la catégorie parente. ' + lien; }
                        else if (resp.source === 'produits') { hint.innerHTML = 'Aucune liaison définie pour la catégorie parente : marques déjà utilisées dans ses produits. ' + lien; }
                        else { hint.textContent = 'Aucune marque rattachée à cette catégorie : toutes les marques actives sont proposées.'; }
                    }
                }
            });
        }

        function chargerCaracsProduit(idcategorie) {
            var $caracP = jQuery('#mySelect2');
            if (!$caracP.length) { return; }
            jQuery.ajax({
                url: 'ajax_caracteristiques_par_categorie.php', type: 'GET',
                data: { idcategorie: idcategorie }, dataType: 'json',
                success: function(resp) {
                    if (!resp || resp.status !== 'success') { return; }
                    var html = '';
                    jQuery.each(resp.caracteristiques, function(i, c) {
                        html += '<option value="' + c.id + '">' + jQuery('<span>').text(c.titre).html() + '</option>';
                    });
                    if ($caracP.data('select2')) { $caracP.select2('destroy'); }
                    $caracP.html(html);
                    $caracP.select2({ placeholder: '-- Sélectionnez --' });
                    var $list = jQuery('#list-carac');
                    if ($list.length) {
                        if ($list.data('select2')) { $list.select2('destroy'); }
                        $list.html('');
                        $list.select2({ placeholder: '-- Sélectionnez --' });
                    }
                    if (typeof getCaracteristique === 'function') { getCaracteristique(); }
                    var hintC = document.getElementById('caracCategorieHint');
                    if (hintC) {
                        hintC.textContent = idcategorie > 0
                            ? resp.nb + ' caractéristique(s) applicable(s) à cette catégorie (les siennes et celles de ses catégories parentes).'
                            : '';
                    }
                }
            });
        }

        $catP.on('change', function() {
            var idc = parseInt($catP.val(), 10) || 0;
            $marqueP.val('0');
            chargerMarquesProduit(idc);
            chargerCaracsProduit(idc);
        });
    });
    </script>
    <script>
    // Date Picker
    jQuery('.mydatepicker, #datepicker').datepicker({
    format: 'dd/mm/yyyy',
	language: 'fr'
   });
    </script>
    <!-- Magnific popup JavaScript -->
    <script src="../assets/plugins/Magnific-Popup-master/dist/jquery.magnific-popup.min.js"></script>
    <script src="../assets/plugins/Magnific-Popup-master/dist/jquery.magnific-popup-init.js"></script>
    <!-- ============================================================== -->
    <!-- Style switcher -->
    <!-- ============================================================== -->
    <script src="../assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
    
    <!-- wysuhtml5 Plugin JavaScript -->
    <script src="../assets/plugins/html5-editor/wysihtml5-0.3.0.js"></script>
    <script src="../assets/plugins/html5-editor/bootstrap-wysihtml5.js"></script>
    
    <script>
    $(document).ready(function() {

        $('.textarea_editor').wysihtml5();


    });
    </script>
			<script>
				$(document).ready(function() {
				    $('#tableG').DataTable();
				    $('#tableMessages').DataTable({"order": []});
					var cmdTable = $('#tableCmd').DataTable({
					    "lengthChange": true,
                    	"processing": true,
                    	"serverSide": true,
                        "searching": true,
                    	"serverMethod": 'post',
                        "order": [1, 'desc'],
                    	'ajax': {
                    	    url: 'arrays_commandes.php',
                            type: 'POST',
                            data: function(data) {
                                data.idclient = $('#idclient_filter').val();
                                data.etat = $('#filterEtatCmd').length ? $('#filterEtatCmd').val() : 0;
                            }
                    	},
                        "columns": [
                            { "data": "" },
                            { "data": "toggle" },
                            { "data": "id" },
                            { "data": "num" },
                            { "data": "client" },
                            { "data": "produits" },
                            { "data": "montant" },
                            { "data": "etat" },
                            { "data": "action" }
                        ],
					    "columnDefs": [
					        { "targets": 0, "orderable": false },
					        { "targets": 1, "orderable": false },
					        { "targets": 2, "visible": false },
					        { "targets": 5, "orderable": false }
					    ]
					});

					// Filtre par état + détail dépliable des articles + changement d'état rapide
					$('#filterEtatCmd').on('change', function() { cmdTable.draw(); });

					$(document).on('click', '.btn-expand-cmd', function() {
					    var tr = $(this).closest('tr');
					    var row = cmdTable.row(tr);
					    var icon = $(this).find('i');
					    if (row.child.isShown()) {
					        row.child.hide();
					        icon.removeClass('fa-chevron-down').addClass('fa-chevron-right');
					    } else {
					        row.child(row.data().details).show();
					        icon.removeClass('fa-chevron-right').addClass('fa-chevron-down');
					    }
					});

					window.changerEtatCommande = function(sel) {
					    var idCmd = $(sel).data('id');
					    var nouvelEtat = parseInt(sel.value, 10);
					    var ancienEtat = parseInt($(sel).data('current'), 10);
					    if (nouvelEtat === ancienEtat) { return; }
					    if (nouvelEtat === 4 && ancienEtat !== 4 && !confirm('Annuler cette commande ? Le stock des articles sera restauré.')) { sel.value = ancienEtat; return; }
					    if (ancienEtat === 4 && !confirm('Reprendre cette commande ? Le stock des articles sera à nouveau déduit.')) { sel.value = ancienEtat; return; }
					    sel.disabled = true;
					    $.ajax({
					        url: 'ajax_commande_etat.php',
					        type: 'POST',
					        dataType: 'json',
					        data: { id: idCmd, etat: nouvelEtat },
					        success: function(resp) {
					            sel.disabled = false;
					            if (resp && resp.ok) {
					                $(sel).data('current', nouvelEtat);
					                showToast('État mis à jour : ' + resp.label, 'success');
					                cmdTable.draw(false);
					            } else {
					                sel.value = ancienEtat;
					                showToast('Erreur : ' + (resp && resp.message ? resp.message : 'réponse inattendue'), 'error');
					            }
					        },
					        error: function() {
					            sel.disabled = false;
					            sel.value = ancienEtat;
					            showToast('Erreur serveur lors du changement d’état.', 'error');
					        }
					    });
					};

					$('#checkAllCmd').on('change', function () {
					    $('.sub_chk_cmd').prop('checked', $(this).is(':checked'));
					});

					$('.delete_all_cmd').on('click', function () {
					    var allVals = [];
					    $('.sub_chk_cmd:checked').each(function () {
					        allVals.push($(this).attr('data-id'));
					    });
					    if (allVals.length === 0) {
					        showToast('Veuillez sélectionner au moins une commande.', 'error');
					        return;
					    }
					    if (!confirm('\u00cates-vous s\u00fbr de vouloir supprimer les ' + allVals.length + ' commande(s) s\u00e9lectionn\u00e9e(s) ?\nCette action est irr\u00e9versible.')) {
					        return;
					    }
					    $.ajax({
					        type: 'POST',
					        url: 'index.php?r=commandes',
					        data: { action_cmd: 'supp_multiple', ids: allVals.join(',') },
					        success: function () {
					            window.location.reload();
					        },
					        error: function () {
					            showToast('Erreur lors de la suppression.', 'error');
					        }
					    });
					});

					window.executeDeleteCmd = function(id) {
					    $.ajax({
					        type: 'POST',
					        url: 'index.php?r=commandes',
					        data: { action_cmd: 'supp_multiple', ids: id },
					        success: function () {
					            window.location.reload();
					        },
					        error: function () {
					            showToast('Erreur lors de la suppression.', 'error');
					        }
					    });
					};
					window.confirmDeleteCmd = function(id) {
					    confirmGlobalDelete('javascript:executeDeleteCmd(' + id + ')');
					};

					$(document).ready(function() {
                
                        var strt = '<?php if(isset($_GET['start']) && $_GET['start'] != '') echo intval($_GET['start']); else echo '0';  ?>';
						
						var table = $('#tableProduit').DataTable({
                    		"lengthChange": true,
                    		"processing":true,
                    		"serverSide":true,	
                    		'serverMethod': 'post',
                    		'searching': false,	
                    		"order":[],
                            "displayStart": strt,
                    		'ajax': {
                    		    url:'arrays.php',
                                type: 'POST',
                    		    dataType: 'json',
                                'data': function(data){
                                    // Read values
                                    var titre = $('#searchByTitle').val();
                                    var categorie = $('#searchByCateg').val();
                                    var marque = $('#searchByMarque').val();
                                    
                                  
                                    // Append to data
                                    data.searchByTitle = titre;
                                    data.searchByCateg = categorie;
                                    data.searchByMarque = marque;
                                    if(strt){
                                
                                        document.getElementById('startValue').value = strt;
                                        
                                    }else{
                                  
                                        document.getElementById('startValue').value = data.start;
                                    }
                                }
                    		},
                            'columns': [
                                { "data": "" },
                                { "data": "produit" },
                                { "data": "prix_vente" },
                                { "data": "categorie" },
                                { "data": "marque" },
                                { "data": "type" },
                                { "data": "datecreation" },
                                { "data": "action" }
                            ]
                            
						});
                          $('#searchByTitle').keyup(function(){
                            table.draw();
                          });
                          $('#searchByTitle').onpaste = function(){
                            table.draw();
                          };

                          // Filtres catégorie / marque : menus déroulants en cascade.
                          // Choisir une catégorie recharge les marques qui lui sont liées
                          // (table categories_marques, sinon marques des produits), puis redessine le tableau.
                          var $categSel = $('#searchByCateg');
                          var $marqueSel = $('#searchByMarque');
                          if ($categSel.length && $marqueSel.length) {
                            function loadMarquesParCategorie(idcategorie) {
                                $.ajax({
                                    url: 'ajax_marques_par_categorie.php',
                                    type: 'GET',
                                    data: { idcategorie: idcategorie },
                                    dataType: 'json',
                                    success: function(resp) {
                                        if (!resp || resp.status !== 'success') { return; }
                                        var html = '<option value="">Toutes les marques</option>';
                                        $.each(resp.marques, function(i, m) {
                                            html += '<option value="' + m.id + '">' + $('<span>').text(m.raison).html() + '</option>';
                                        });
                                        $marqueSel.html(html);
                                        var hint = '';
                                        if (idcategorie > 0) {
                                            var lienLiaisons = ' <a href="index.php?r=categoriesMarques&id=' + (resp.idcategorie_root || idcategorie) + '">Gérer les liaisons</a>';
                                            if (resp.source === 'liaison') {
                                                hint = resp.nb + ' marque(s) liée(s) à cette catégorie.' + lienLiaisons;
                                            } else if (resp.source === 'produits') {
                                                hint = 'Aucune liaison définie pour cette catégorie : marques présentes dans ses produits.' + lienLiaisons;
                                            } else {
                                                hint = 'Aucune marque pour cette catégorie : affichage de toutes les marques.' + lienLiaisons;
                                            }
                                        }
                                        $('#marqueLiaisonHint').html(hint);
                                    },
                                    error: function() {
                                        // En cas d'erreur, on conserve les options actuelles du menu marque.
                                    }
                                });
                            }
                            $categSel.on('change', function(){
                                var idc = parseInt($(this).val(), 10) || 0;
                                $marqueSel.val('');
                                loadMarquesParCategorie(idc);
                                table.draw();
                            });
                            $marqueSel.on('change', function(){
                                table.draw();
                            });
                            $('#resetProduitFilters').on('click', function(){
                                $('#searchByTitle').val('');
                                $categSel.val('');
                                $marqueSel.val('');
                                loadMarquesParCategorie(0);
                                table.draw();
                            });
                          }
					});
					$('.delete_all').on('click', function(e) { 
                        var allVals = [];  
                        $(".sub_chk:checked").each(function() {  
                          allVals.push($(this).attr('data-id'));
                        });  
                        //alert(allVals.length); return false;  
                        if(allVals.length ==0)  
                        {  
                          showToast("Veuillez sélectionner au moins un produit.", "error");  
                        }  
                        else {  
                          //$("#loading").show(); 
                          WRN_PROFILE_DELETE = "Etes-vous sur de vouloir supprimer la sélection de produits ?";  
                          var check = confirm(WRN_PROFILE_DELETE);  
                          if(check == true){  
                            //for server side
                            
                            var join_selected_values = allVals.join(","); 
                            //alert(join_selected_values)
                            
                            $.ajax({   
                              
                              type: "POST",  
                              url: "includes/deleteIdProduits.php",  
                              cache:false,  
                              data: 'ids='+join_selected_values,  
                              success: function(response)  
                              {   
                                window.location.reload();
                              }   
                            });
                            /*      //for client side
                            $.each(allVals, function( index, value ) {
                              $('table tr').filter("[data-row-id='" + value + "']").remove();
                            });*/
                            
                          }  
                        }  
                    });
				});
			</script>
			<script type="text/javascript">
					$(document).ready(function(){
						selected();
						function selected(){
						var parents = document.getElementsByClassName("select-parent");
                        if (parents.length > 0) {
                            var x = parents[0].id;
			$('.select-parent > option[value= '+x+'] ').attr('selected',true);
                        }
					}
				});
			</script>

<!-- ============================================================
     ADMIN JS — Sidebar, Dropdowns, Dark Mode
     ============================================================ -->
<script>
(function() {
    'use strict';

    /* ─── DARK MODE ─────────────────────────────────────────── */
    var DARK_KEY = 'admin_dark_mode';

    function applyDark(dark) {
        if (dark) {
            document.documentElement.classList.add('dark');
            localStorage.setItem(DARK_KEY, '1');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem(DARK_KEY, '0');
        }
    }

    // Appliquer le thème sauvegardé dès le chargement
    var savedDark = localStorage.getItem(DARK_KEY);
    if (savedDark === '1') {
        document.documentElement.classList.add('dark');
    }

    window.toggleAdminDark = function() {
        document.documentElement.classList.add('admin-theme-transitioning');
        var isDark = document.documentElement.classList.contains('dark');
        applyDark(!isDark);
        setTimeout(function() {
            document.documentElement.classList.remove('admin-theme-transitioning');
        }, 300);
    };

    /* ─── SIDEBAR ────────────────────────────────────────────── */
    var sidebar   = document.getElementById('adminSidebar');
    var topbar    = document.getElementById('adminTopbar');
    var content   = document.getElementById('adminContent');
    var overlay   = document.getElementById('sidebarOverlay');
    var SIDEBAR_KEY = 'admin_sidebar_collapsed';

    // Desktop : état persisté
    var isCollapsed = localStorage.getItem(SIDEBAR_KEY) === '1';
    if (isCollapsed && window.innerWidth >= 1024) {
        sidebar  && sidebar.classList.add('collapsed');
        topbar   && topbar.classList.add('sidebar-collapsed');
        content  && content.classList.add('sidebar-collapsed');
    }

    window.toggleSidebar = function() {
        if (window.innerWidth < 1024) {
            // Mobile : off-canvas
            var isOpen = sidebar && sidebar.classList.contains('mobile-open');
            if (isOpen) {
                closeSidebar();
            } else {
                sidebar  && sidebar.classList.add('mobile-open');
                overlay  && overlay.classList.add('open');
            }
        } else {
            // Desktop : collapse
            var willCollapse = sidebar && !sidebar.classList.contains('collapsed');
            sidebar  && sidebar.classList.toggle('collapsed');
            topbar   && topbar.classList.toggle('sidebar-collapsed');
            content  && content.classList.toggle('sidebar-collapsed');
            localStorage.setItem(SIDEBAR_KEY, willCollapse ? '1' : '0');
        }
    };

    window.closeSidebar = function() {
        sidebar && sidebar.classList.remove('mobile-open');
        overlay && overlay.classList.remove('open');
    };

    // Resize : réajuster état sidebar
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            sidebar && sidebar.classList.remove('mobile-open');
            overlay && overlay.classList.remove('open');
        }
    });

    /* ─── SOUS-MENUS SIDEBAR ─────────────────────────────────── */
    window.toggleSubmenu = function(submenuId, btn) {
        var submenu = document.getElementById(submenuId);
        if (!submenu) return;
        var isOpen = submenu.classList.contains('open');

        // Fermer tous les autres sous-menus
        document.querySelectorAll('.admin-nav-submenu.open').forEach(function(el) {
            if (el.id !== submenuId) {
                el.classList.remove('open');
                var prevBtn = el.previousElementSibling;
                if (prevBtn) prevBtn.classList.remove('open');
            }
        });

        submenu.classList.toggle('open', !isOpen);
        if (btn) btn.classList.toggle('open', !isOpen);
    };

    /* ─── DROPDOWNS TOPBAR ───────────────────────────────────── */
    window.toggleDropdown = function(id) {
        var target = document.getElementById(id);
        if (!target) return;
        var isOpen = target.classList.contains('open');

        // Fermer tous les dropdowns
        document.querySelectorAll('.admin-dropdown.open').forEach(function(el) {
            el.classList.remove('open');
        });

        if (!isOpen) target.classList.add('open');
    };

    // Fermer les dropdowns au clic en dehors
    document.addEventListener('click', function(e) {
        var openDropdowns = document.querySelectorAll('.admin-dropdown.open');
        openDropdowns.forEach(function(dd) {
            if (!dd.parentElement.contains(e.target)) {
                dd.classList.remove('open');
            }
        });
    });

    /* ─── BADGES DYNAMIQUES : compteurs = éléments NON VUS ───────
       Cliquer la cloche mémorise les ids affichés (localStorage) :
       le compteur s'efface, un nouvel élément (nouvel id) le fait revenir. */
    var notifSeen = { demandes: [], commandes: [], messages: [] };
    try {
        var savedSeen = JSON.parse(localStorage.getItem('notifSeen') || '{}');
        if (savedSeen && typeof savedSeen === 'object') { notifSeen = savedSeen; }
    } catch (e) {}
    ['demandes', 'commandes', 'messages'].forEach(function(k) { if (!Array.isArray(notifSeen[k])) { notifSeen[k] = []; } });
    var lastBadgesData = null;

    function unseenCount(ids, seen) {
        if (!Array.isArray(ids)) { return 0; }
        return ids.filter(function(id) { return seen.indexOf(id) === -1; }).length;
    }
    function setNotifBadge(el, count) {
        if (!el) { return; }
        if (count > 0) { el.textContent = count; el.style.display = 'flex'; }
        else { el.style.display = 'none'; }
    }
    function escNotif(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }

    function updateBadges(data) {
        lastBadgesData = data;
        var nDem = Array.isArray(data.demande_ids) ? unseenCount(data.demande_ids, notifSeen.demandes) : (data.demandes || 0);
        var nCmd = Array.isArray(data.commande_ids) ? unseenCount(data.commande_ids, notifSeen.commandes) : (data.commandes || 0);
        var nMsg = Array.isArray(data.message_ids) ? unseenCount(data.message_ids, notifSeen.messages) : (data.messages || 0);
        setNotifBadge(document.getElementById('badge-demandes'), nDem);
        setNotifBadge(document.getElementById('badge-commandes'), nCmd);
        setNotifBadge(document.getElementById('badge-messages'), nMsg);
        var totalNotif = nDem + nCmd + nMsg;
        var ndot = document.getElementById('notifDot');
        if (ndot) {
            if (totalNotif > 0) { ndot.textContent = totalNotif; ndot.style.display = 'flex'; }
            else { ndot.textContent = ''; ndot.style.display = 'none'; }
        }
        // Aperçu notifications dropdown : demandes de produits puis commandes récentes
        var htmlNotif = '';
        if (data.recent_demandes && data.recent_demandes.length > 0) {
            htmlNotif += '<div style="padding:.6rem .9rem .15rem;font-size:.68rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#dc2626;">Demandes de produits</div>';
            data.recent_demandes.forEach(function(dem) {
                htmlNotif += '<a href="index.php?r=demandes_produits&filtre=nouvelles" class="admin-dropdown-item" style="text-decoration:none;">'
                    + '<div style="width:32px;height:32px;border-radius:8px;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fa fa-search" style="color:#dc2626;font-size:.8rem;"></i></div>'
                    + '<div style="flex:1;min-width:0;">'
                    + '<div style="font-size:0.8rem;font-weight:600;color:var(--color-text-primary);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escNotif(dem.produit) + '</div>'
                    + '<div style="font-size:0.75rem;color:var(--color-text-muted);">' + escNotif(dem.telephone || 'Sans téléphone') + ' · ' + escNotif(dem.date) + '</div>'
                    + '</div></a>';
            });
        }
        if (data.recent_commandes && data.recent_commandes.length > 0) {
            if (htmlNotif !== '') {
                htmlNotif += '<div style="padding:.5rem .9rem .15rem;font-size:.68rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--color-text-muted);border-top:1px solid var(--color-border);margin-top:.35rem;">Commandes récentes</div>';
            }
            data.recent_commandes.forEach(function(cmd) {
                htmlNotif += '<a href="index.php?r=dcommande&id=' + cmd.id + '" class="admin-dropdown-item" style="text-decoration:none;">'
                    + '<div style="width:32px;height:32px;border-radius:8px;background:rgba(90,49,244,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">'
                    + '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:16px;height:16px;color:#5A31F4;"><path d="M2.25 2.25a.75.75 0 0 0 0 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 0 0-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 0 0 0-1.5H5.378A2.25 2.25 0 0 1 7.5 15h11.218a.75.75 0 0 0 .674-.421 60.358 60.358 0 0 0 2.96-7.228.75.75 0 0 0-.525-.965A60.864 60.864 0 0 0 5.68 4.509l-.232-.867A1.875 1.875 0 0 0 3.636 2.25H2.25Z"/></svg>'
                    + '</div>'
                    + '<div style="flex:1;min-width:0;">'
                    + '<div style="font-size:0.8rem;font-weight:600;color:var(--color-text-primary);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">#' + cmd.id + ' — ' + escNotif(cmd.client || 'Client') + '</div>'
                    + '<div style="font-size:0.75rem;color:var(--color-text-muted);">' + escNotif(cmd.total) + ' TND · ' + escNotif(cmd.date) + '</div>'
                    + '</div></a>';
            });
        }
        if (htmlNotif !== '') {
            var notifList = document.getElementById('notifList');
            if (notifList) notifList.innerHTML = htmlNotif;
        }
    }

    function markNotifsSeen() {
        if (!lastBadgesData) { return; }
        [['demandes', 'demande_ids'], ['commandes', 'commande_ids'], ['messages', 'message_ids']].forEach(function(pair) {
            var ids = lastBadgesData[pair[1]];
            if (Array.isArray(ids)) {
                ids.forEach(function(id) {
                    if (notifSeen[pair[0]].indexOf(id) === -1) { notifSeen[pair[0]].push(id); }
                });
            }
        });
        try { localStorage.setItem('notifSeen', JSON.stringify(notifSeen)); } catch (e) {}
        updateBadges(lastBadgesData);
    }

    function loadBadges() {
        fetch('api/badges.php')
            .then(function(r) { return r.json(); })
            .then(updateBadges)
            .catch(function() { /* silencieux si l'API n'existe pas encore */ });
    }

    document.addEventListener('DOMContentLoaded', function() {
        var bell = document.getElementById('notifBtn');
        if (bell) { bell.addEventListener('click', markNotifsSeen); }
        loadBadges();
        // Actualiser toutes les 60 secondes
        setInterval(loadBadges, 60000);
    });

})();

// ============================================================
// TOASTIFY JS — Notifications globales
// ============================================================
</script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
    /**
     * Affiche une notification non blocante
     * @param {string} msg Le message à afficher
     * @param {string} type 'success', 'error', 'info', 'warning'
     */
    function showToast(msg, type = 'success') {
        let bgColor = '#10B981'; // success par défaut (vert)
        if (type === 'error') bgColor = '#EF4444'; // rouge
        else if (type === 'warning') bgColor = '#F59E0B'; // orange
        else if (type === 'info') bgColor = '#0EA5E9'; // bleu
        
        Toastify({
            text: msg,
            duration: 4000,
            close: true,
            gravity: "bottom", // "top" or "bottom"
            position: "right", // "left", "center" or "right"
            stopOnFocus: true, // Prevents dismissing of toast on hover
            style: {
                background: bgColor,
                color: "#ffffff",
                borderRadius: "8px",
                fontWeight: "500",
                boxShadow: "0 4px 12px rgba(0,0,0,0.15)",
                fontFamily: "'Inter', sans-serif"
            }
        }).showToast();
    }

    // Intercepteur de redirection PHP (fction_toast.php)
    document.addEventListener('DOMContentLoaded', function() {
        var pending = sessionStorage.getItem('pendingToast');
        if (pending) {
            try {
                var toastData = JSON.parse(pending);
                showToast(toastData.msg, toastData.type);
            } catch (e) {}
            sessionStorage.removeItem('pendingToast'); // On nettoie pour ne pas l'afficher 2 fois
        }
    });
</script>

<!-- ============================================================
     TIPPY JS — Tooltips UX
     ============================================================ -->
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
<link rel="stylesheet" href="https://unpkg.com/tippy.js@6/animations/scale-subtle.css" />
<link rel="stylesheet" href="https://unpkg.com/tippy.js@6/themes/light-border.css" />

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser Tippy.js sur tous les éléments possédant l'attribut data-tippy-content
        tippy('[data-tippy-content]', {
            animation: 'scale-subtle',
            theme: localStorage.getItem('admin_dark_mode') === '1' ? 'material' : 'light-border',
            placement: 'top',
            arrow: true
        });
    });
</script>
