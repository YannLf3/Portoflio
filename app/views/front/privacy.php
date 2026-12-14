<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<main id="main" tabindex="-1" class="w-full min-h-screen px-6 sm:px-12 pt-32 pb-24 flex justify-center">
    <div class="w-full max-w-3xl flex flex-col gap-16">

        <div class="flex flex-col items-start gap-4">
            <span class="text-xs font-mono tracking-widest text-accent uppercase">
                Légal
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-foreground leading-tight">
                Politique de <span class="italic font-light text-accent">confidentialité</span>
            </h1>
            <p class="text-xs font-mono text-muted-foreground">Dernière mise à jour : 24 octobre 2026</p>
        </div>

        <div class="flex flex-col gap-12 text-sm sm:text-base text-muted-foreground leading-relaxed">

            <section class="flex flex-col gap-4">
                <h2 class="text-lg font-medium text-foreground">1. Responsable du traitement</h2>
                <p>
                    Le responsable du traitement des données collectées sur ce site est <strong>Yann Le Flohic</strong>
                    (nom commercial YannLf3), Entrepreneur Individuel, dont les coordonnées figurent dans les
                    <a href="/mentions-legales" class="text-foreground underline underline-offset-4 hover:text-accent transition-colors">mentions
                        légales</a>.
                </p>
            </section>

            <section class="flex flex-col gap-4">
                <h2 class="text-lg font-medium text-foreground">2. Données collectées, finalités et bases légales</h2>
                <ul class="flex flex-col gap-3 list-disc pl-5">
                    <li>
                        <strong>Contact par formulaire, email ou téléphone :</strong> les informations que vous me transmettez
                        (identité, coordonnées, contenu du message) servent uniquement à répondre à votre demande et à
                        préparer un éventuel devis. Un message envoyé par le formulaire du site m'est transmis par email
                        et une copie (nom, adresse email, message) est enregistrée dans la base de données du site, afin
                        qu'aucun message ne soit perdu en cas de panne d'envoi. Cette copie est supprimée
                        automatiquement après 12 mois. Base légale : mesures précontractuelles et intérêt légitime à
                        répondre aux sollicitations.
                    </li>
                    <li>
                        <strong>Journaux techniques du serveur :</strong> l'hébergeur enregistre l'adresse IP, la date
                        et la page demandée afin d'assurer la sécurité et le bon fonctionnement du site. Base légale :
                        intérêt légitime (sécurité).
                    </li>
                    <li>
                        <strong>Protection de l'espace d'administration :</strong> en cas d'échec de connexion à
                        l'espace réservé, l'adresse IP est conservée 15 minutes pour limiter les tentatives
                        d'intrusion, puis supprimée automatiquement. Base légale : intérêt légitime (sécurité).
                    </li>
                    <li>
                        <strong>Limitation des envois (anti-spam) :</strong> pour empêcher les envois en masse par le
                        formulaire de contact et par l'outil de mesure d'audience, le site compte les requêtes de chaque
                        visiteur. Seule une empreinte chiffrée de l'adresse IP est conservée, jamais l'adresse elle-même,
                        et elle est supprimée automatiquement après 24 heures. Base légale : intérêt légitime
                        (sécurité).
                    </li>
                    <li id="mesure-audience">
                        <strong>Mesure d'audience (uniquement si vous l'acceptez) :</strong> page consultée, site
                        d'origine (domaine seulement), type d'appareil (mobile, tablette ou ordinateur), navigateur et
                        système d'exploitation (famille seulement, sans numéro de version), langue du navigateur, mode
                        d'affichage choisi (Développeur ou Photographe), heure de la visite, paramètres de campagne de
                        l'adresse d'arrivée (utm_source, utm_campaign), pays (uniquement si l'hébergeur le fournit),
                        profondeur de défilement (50 % et 90 % de la page), temps passé sur la page (arrondi à 5
                        secondes) et quelques actions (clic sur « Me contacter », sur un lien de contact, ouverture
                        d'un projet, envoi du formulaire). Aucune adresse
                        IP n'est conservée : un compteur de visiteurs uniques utilise une empreinte tronquée qui change
                        chaque jour et ne permet pas de vous suivre d'un jour à l'autre. L'outil est hébergé sur ce
                        site, sans service tiers. Le signal « Do Not Track » de votre navigateur est respecté.
                        Base légale : votre consentement, que vous pouvez retirer à tout moment via le lien
                        « Mesure d'audience » en bas de chaque page.
                    </li>
                </ul>
                <p>
                    Aucune donnée n'est vendue, cédée ou utilisée à des fins de prospection commerciale. Ce site ne
                    comporte aucun traceur publicitaire.
                </p>
            </section>

            <section class="flex flex-col gap-4">
                <h2 class="text-lg font-medium text-foreground">3. Durée de conservation</h2>
                <ul class="flex flex-col gap-3 list-disc pl-5">
                    <li>Échanges de contact sans suite : 3 ans maximum après le dernier échange.</li>
                    <li>Copie en base de données d'un message envoyé par le formulaire : 12 mois, puis suppression
                        automatique.
                    </li>
                    <li>Empreinte anti-spam : 24 heures.</li>
                    <li>Documents liés à une prestation (devis, factures) : 10 ans, conformément aux obligations
                        comptables.
                    </li>
                    <li>Journaux techniques de l'hébergeur : selon la politique de l'hébergeur, 12 mois au plus.</li>
                    <li>Données de mesure d'audience : 13 mois, puis suppression automatique.</li>
                </ul>
            </section>

            <section class="flex flex-col gap-4">
                <h2 class="text-lg font-medium text-foreground">4. Cookies et stockage local</h2>
                <p>
                    Ce site ne dépose aucun cookie de suivi. Il utilise uniquement des éléments nécessaires à son
                    fonctionnement, exemptés de consentement :
                </p>
                <ul class="flex flex-col gap-3 list-disc pl-5">
                    <li><strong>Cookie de session (PHPSESSID) :</strong> maintient la session technique et sécurise
                        l'espace d'administration. Il est supprimé à la fermeture du navigateur.
                    </li>
                    <li><strong>Stockage local du navigateur :</strong> mémorise votre choix de mode (Développeur ou
                        Photographe), l'affichage de l'animation d'introduction et votre choix concernant la mesure
                        d'audience (conservé 6 mois, puis redemandé). Ces informations restent sur votre appareil et ne
                        sont jamais transmises.
                    </li>
                </ul>
            </section>

            <section class="flex flex-col gap-4">
                <h2 class="text-lg font-medium text-foreground">5. Destinataires et hébergement</h2>
                <p>
                    Les données sont accessibles uniquement à Yann Le Flohic. Le site est hébergé par Hostinger
                    International Ltd. (Chypre, Union européenne), sous-traitant technique. Certaines photographies
                    peuvent être chargées depuis le service Unsplash : votre adresse IP est alors transmise à ce
                    service au moment de l'affichage de l'image.
                </p>
            </section>

            <section class="flex flex-col gap-4">
                <h2 class="text-lg font-medium text-foreground">6. Vos droits</h2>
                <p>
                    Conformément au RGPD, vous disposez d'un droit d'accès, de rectification, d'effacement,
                    d'opposition, de limitation et de portabilité de vos données. Pour les exercer, écrivez à
                    <a href="mailto:yann.lfhc@icloud.com"
                       class="text-foreground underline underline-offset-4 hover:text-accent transition-colors">yann.lfhc@icloud.com</a>.
                    Une réponse vous sera apportée dans un délai d'un mois.
                </p>
                <p>
                    Si vous estimez que vos droits ne sont pas respectés, vous pouvez introduire une réclamation auprès
                    de la CNIL (<a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener noreferrer"
                                   class="text-foreground underline underline-offset-4 hover:text-accent transition-colors">cnil.fr/fr/plaintes</a>).
                </p>
            </section>

        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
