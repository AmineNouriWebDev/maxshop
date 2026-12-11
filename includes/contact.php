<div class="container-fluid p-0">
    <div class="row g-4">
        <!-- Contact Form Column -->
        <div class="col-lg-7">
            <div class="cx-surface cx-border p-4 p-md-5 rounded-3xl shadow-sm h-100">
                <h2 class="h4 fw-bold mb-4" style="color:var(--shop-primary);">Envoyez-nous un message</h2>
                <p class="text-secondary mb-4">Une question ou une suggestion ? Notre équipe vous répondra dans les plus brefs délais.</p>

                <form method="post" action="" data-toggle="validator" role="form" class="contact-form" enctype="multipart/form-data">
                    <?php
                    $succes = ""; 
                    if(isset($_POST['action']) && $_POST['action']=="send"){
                        
                        // Cloudflare Turnstile Validation
                        $turnstile_response = $_POST['cf-turnstile-response'] ?? '';
                        
                        // Verification CURL
                        $verify_url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
                        $data = [
                            'secret' => $cloudflare_secret_key,
                            'response' => $turnstile_response,
                            'remoteip' => $_SERVER['REMOTE_ADDR']
                        ];
                        
                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $verify_url);
                        curl_setopt($curl, CURLOPT_POST, true);
                        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        
                        // Ignorer la vérification SSL en local pour éviter les erreurs cURL locales
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                        
                        $result = curl_exec($curl);
                        $curl_err = curl_error($curl);
                        curl_close($curl);
                        
                        $response_keys = json_decode($result, true);
                        
                        // Si le json_decode a échoué ou que "success" n'est pas "true"
                        if(empty($response_keys) || empty($response_keys['success'])) {
                            echo '<div class="alert alert-danger rounded-xl mb-4">La vérification anti-spam a échoué. Détail de l\'erreur : ' . htmlspecialchars($result) . ' | cURL Error: ' . htmlspecialchars($curl_err) . '</div>';
                        } else {
                            $nom=sanitize($_POST['name']);
                            $email=sanitize($_POST['email']);
                            $sujet=sanitize($_POST['sujet']);
                            $message=sanitize($_POST['message']);
                            $date_creation=time();

                            $requete1 = 'INSERT INTO `messages` (`nom`, `email`, `sujet`,`contenu`, `date`) VALUES ("'.$nom.'", "'.$email.'", "'.$sujet.'", "'.$message.'","'. $date_creation .'")';
                            executeRequete($requete1);

                            // Génération de l'email pour le client (Template ID 1)
                            $sujetmail = sujetEmail(1);
                            $messagemail = str_replace("%%NOMCLT%%", $nom, messageEmail(1));

                            // Payload n8n
                            $n8n_payload = array(
                                'event' => 'contact_form',
                                'customer_name' => $nom,
                                'customer_email' => $email,
                                'email_subject' => $sujetmail,
                                'email_html' => $messagemail,
                                'contact_subject' => $sujet,
                                'contact_message' => $message
                            );
                            
                            envoiEmail_n8n($n8n_payload);
                            
                            $succes="Votre message a été bien envoyé.";
                        }
                    }
                    if($succes != ""){						
                        echo '<div class="alert alert-success rounded-xl mb-4">'.$succes.'</div>';
                    }
                    ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold mb-2 text-secondary">Nom & Prénom</label>
                            <input class="cx-input" type="text" name="name" placeholder="Ex: Jean Dupont" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-2 text-secondary">Adresse Email</label>
                            <input class="cx-input" type="email" name="email" placeholder="email@exemple.com" required>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="small fw-bold mb-2 text-secondary">Sujet</label>
                            <input class="cx-input" type="text" name="sujet" placeholder="De quoi s'agit-il ?" required>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="small fw-bold mb-2 text-secondary">Message</label>
                            <textarea class="cx-input" rows="6" name="message" placeholder="Votre message ici..." required style="resize: none;"></textarea>
                        </div>
                        <div class="col-12 mt-3">
                            <!-- Cloudflare Turnstile Widget -->
                            <?php if (!empty($cloudflare_site_key)): ?>
                                <div class="cf-turnstile mb-3" data-sitekey="<?php echo $cloudflare_site_key; ?>"></div>
                            <?php else: ?>
                                <div class="alert alert-warning small py-2 mb-3">La clé Cloudflare n'est pas configurée dans l'administration.</div>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="cx-btn w-100 py-3 shadow-lg">
                                <i class="fa fa-paper-plane"></i> Envoyer le message
                            </button>
                        </div>
                        <input type="hidden" name="action" value="send">
                    </div>
                </form>
            </div>
        </div>

        <!-- Info & Map Column -->
        <div class="col-lg-5">
            <div class="d-flex flex-column gap-4 h-100">
                <!-- Contact Info Card -->
                <div class="cx-surface cx-border p-4 p-md-5 rounded-3xl shadow-sm">
                    <h2 class="h4 fw-bold mb-4" style="color:var(--shop-primary);">Nos Coordonnées</h2>

                    <?php $phones = site_phone_numbers(); ?>
                    <?php if (!empty($phones)): ?>
                    <div class="d-flex align-items-start gap-4 mb-4 pb-3 border-bottom border-light" style="border-color: var(--shop-border)!important;">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center bg-primary-subtle rounded-3" style="width: 50px; height: 50px; background: color-mix(in srgb, var(--shop-primary) 10%, transparent);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--shop-primary);"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <div>
                            <?php foreach ($phones as $index => $phone): ?>
                                <p class="small text-secondary mb-0"><?php echo htmlspecialchars($phone['label']); ?></p>
                                <a href="<?php echo htmlspecialchars(site_phone_href($phone['value'])); ?>" class="fw-bold text-decoration-none text-primary fs-5 d-block<?php echo $index > 0 ? ' mt-2' : ''; ?>"><?php echo htmlspecialchars($phone['value']); ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $contact_whatsapp = site_whatsapp(); ?>
                    <?php if ($contact_whatsapp !== ''): ?>
                    <div class="d-flex align-items-center gap-4 mb-4 pb-3 border-bottom border-light" style="border-color: var(--shop-border)!important;">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center bg-success-subtle rounded-3" style="width: 50px; height: 50px; background: color-mix(in srgb, #25D366 10%, transparent);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-10.6 8.38 8.38 0 0 1 3.8.9L21 4.5z"/></svg>
                        </div>
                        <div>
                            <p class="small text-secondary mb-0">WhatsApp</p>
                            <a href="<?php echo htmlspecialchars(site_whatsapp_link('Bonjour, je vous contacte depuis votre site.')); ?>" target="_blank" rel="noopener" class="fw-bold text-decoration-none text-success fs-5"><?php echo htmlspecialchars($contact_whatsapp); ?></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $contact_email = site_email(); ?>
                    <?php if ($contact_email !== ''): ?>
                    <div class="d-flex align-items-center gap-4 mb-4 pb-3 border-bottom border-light" style="border-color: var(--shop-border)!important;">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center bg-primary-subtle rounded-3" style="width: 50px; height: 50px; background: color-mix(in srgb, var(--shop-primary) 10%, transparent);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--shop-primary);"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <div>
                            <p class="small text-secondary mb-0">Email</p>
                            <a href="mailto:<?php echo htmlspecialchars($contact_email); ?>" class="fw-bold text-decoration-none text-primary fs-5"><?php echo htmlspecialchars($contact_email); ?></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $contact_address = site_full_address(); $contact_map_link = site_map_link(); ?>
                    <?php if ($contact_address !== ''): ?>
                    <div class="d-flex align-items-center gap-4 mb-0">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center bg-primary-subtle rounded-3" style="width: 50px; height: 50px; background: color-mix(in srgb, var(--shop-primary) 10%, transparent);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--shop-primary);"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </div>
                        <div>
                            <p class="small text-secondary mb-0">Adresse</p>
                            <?php if ($contact_map_link !== ''): ?>
                                <a href="<?php echo htmlspecialchars($contact_map_link); ?>" target="_blank" rel="noopener" class="fw-bold text-decoration-none text-primary fs-6" title="Voir l'itinéraire"><?php echo htmlspecialchars($contact_address); ?></a>
                                <a href="<?php echo htmlspecialchars($contact_map_link); ?>" target="_blank" rel="noopener" class="small text-decoration-none d-block mt-1" style="color:var(--shop-primary);">Voir l'itinéraire →</a>
                            <?php else: ?>
                                <span class="fw-bold text-primary fs-6"><?php echo htmlspecialchars($contact_address); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Map Card -->
                <?php $map_embed = site_map_embed(); ?>
                <div class="cx-surface cx-border p-2 rounded-3xl shadow-sm flex-grow-1 overflow-hidden position-relative" style="min-height: 400px;">
                    <?php if ($map_embed !== ''): ?>
                        <div class="w-100 h-100 rounded-2xl overflow-hidden shadow-inner">
                            <?php echo $map_embed; ?>
                        </div>
                        <?php if (site_map_link() !== ''): ?>
                            <a href="<?php echo htmlspecialchars(site_map_link()); ?>" target="_blank" rel="noopener"
                               class="position-absolute small fw-bold text-decoration-none shadow-sm"
                               style="bottom:1rem; right:1rem; background:var(--shop-surface); color:var(--shop-primary); padding:.5rem .875rem; border-radius:999px; border:1px solid var(--shop-border);">
                                Itinéraire Google Maps
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-4 rounded-2xl" style="background: color-mix(in srgb, var(--shop-primary) 6%, var(--shop-surface)); min-height: 400px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--shop-primary); margin-bottom:1rem;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <p class="text-secondary mb-3">La carte sera affichée dès que l'adresse du magasin sera renseignée.</p>
                            <?php if (site_whatsapp_link() !== ''): ?>
                                <a href="<?php echo htmlspecialchars(site_whatsapp_link('Bonjour, pouvez-vous me communiquer votre adresse ?')); ?>" target="_blank" rel="noopener" class="cx-btn px-4 py-2">Demander l'adresse sur WhatsApp</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>