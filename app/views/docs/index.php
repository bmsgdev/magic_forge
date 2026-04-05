<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- Barre latérale de navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top mb-4" style="top: 100px;">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush rounded-3" id="doc-nav">
                        <a href="#intro" class="list-group-item list-group-item-action py-3 fw-bold active"><i class="bi bi-info-circle me-2"></i>Introduction</a>
                        <a href="#config" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-gear me-2"></i>Configuration</a>
                        <a href="#database" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-database me-2"></i>Base de données (CRUD)</a>
                        <a href="#helpers" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-tools me-2"></i>Fonctions Helpers</a>
                        <a href="#ui" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-window me-2"></i>Composants UI</a>
                        <a href="#upload" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-cloud-upload me-2"></i>Upload & Fichiers</a>
                        <a href="#auth" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-shield-lock me-2"></i>Authentification</a>
                        <a href="#forge" class="list-group-item list-group-item-action py-3 fw-bold"><i class="bi bi-magic me-2"></i>Le Magic Forge</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-9">
            <!-- Barre de recherche -->
            <div class="card border-0 shadow-sm mb-5 bg-primary text-white p-4">
                <h1 class="fw-bold mb-3">Documentation Framework MVC</h1>
                <p class="mb-4 opacity-75">Recherchez une fonction, un composant ou une option de configuration.</p>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text border-0 bg-white"><i class="bi bi-search text-primary"></i></span>
                    <input type="text" id="docSearch" class="form-control border-0" placeholder="Ex: renderTable, findAll, uploadFile...">
                </div>
            </div>

            <div id="docContent">
                <!-- Introduction -->
                <section id="intro" class="doc-section mb-5">
                    <h2 class="display-6 fw-bold mb-4">Introduction</h2>
                    <p class="lead">Ce framework MVC est optimisé pour le développement rapide en conditions d'examen. Il est 100% offline, francisé au niveau visuel, et offre une bibliothèque complète de helpers en anglais pour la productivité.</p>
                    <div class="row g-4 mt-2">
                        <div class="col-md-4">
                            <div class="card border-0 bg-white p-4 shadow-sm h-100">
                                <i class="bi bi-folder-symlink h3 text-primary"></i>
                                <h6 class="fw-bold">Architecture Nettoyée</h6>
                                <p class="small text-muted mb-0">Séparation Modèle, Vue, Contrôleur pour une maintenance facilitée.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-white p-4 shadow-sm h-100">
                                <i class="bi bi-lightning h3 text-warning"></i>
                                <h6 class="fw-bold">Super Helpers</h6>
                                <p class="small text-muted mb-0">Toutes les fonctions CRUD et UI sont déjà prêtes à l'emploi.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-white p-4 shadow-sm h-100">
                                <i class="bi bi-wifi-off h3 text-success"></i>
                                <h6 class="fw-bold">Mode Offline</h6>
                                <p class="small text-muted mb-0">Assets (BS5, Icons) stockés localement.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Configuration -->
                <section id="config" class="doc-section mb-5 border-top pt-5">
                    <h2 class="fw-bold mb-4">Configuration (<code>config/config.php</code>)</h2>
                    <div class="card border-0 shadow-sm p-4">
                        <pre class="bg-dark text-light p-3 rounded-3 overflow-x-auto"><code>// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'ma_base_de_donnees');
define('DB_USER', 'root');
define('DB_PASS', '');

// Options App
define('APP_NAME', 'Mon App MVC');
define('BASE_URL', 'http://localhost:8000');
define('AUTH_REQUIRED', true);  // Login obligatoire partout
define('SHOW_DOCS', true);      // Afficher la doc dans le menu
define('ENABLE_WEB_FORGE', true); // Interface d'admin Forge</code></pre>
                    </div>
                </section>

                <!-- Base de Données (CRUD) -->
                <section id="database" class="doc-section mb-5 border-top pt-5">
                    <h2 class="fw-bold mb-4">Base de Données & CRUD</h2>
                    
                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Lecture : <code>findAll($table, $orderBy)</code></h6>
                        <pre class="bg-dark text-info p-3 rounded-3 mt-2"><code>$produits = findAll('produits', 'prix DESC');</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Récupérer un ID : <code>findById($table, $id)</code></h6>
                        <pre class="bg-dark text-info p-3 rounded-3 mt-2"><code>$user = findById('users', 5);</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Filtre simple : <code>findWhere($table, $col, $val)</code></h6>
                        <pre class="bg-dark text-info p-3 rounded-3 mt-2"><code>$actifs = findWhere('users', 'actif', 1);</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Création : <code>create($table, $data)</code></h6>
                        <pre class="bg-dark text-info p-3 rounded-3 mt-2"><code>create('categories', ['nom' => 'Electroménager']);</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Mise à jour : <code>update($table, $id, $data)</code></h6>
                        <pre class="bg-dark text-info p-3 rounded-3 mt-2"><code>update('users', $id, ['nom' => 'Nouveau Nom']);</code></pre>
                    </div>
                </section>

                <!-- Helpers -->
                <section id="helpers" class="doc-section mb-5 border-top pt-5">
                    <h2 class="fw-bold mb-4">Fonctions Helpers (<code>functions.php</code>)</h2>
                    
                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Saisie sécurisée : <code>input($key, $default)</code></h6>
                        <p class="small text-muted">Nettoie et récupère une donnée de $_POST ou $_GET.</p>
                        <pre class="bg-dark text-white p-3 rounded-3 mt-2"><code>$nom = input('nom');</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Formatage Prix : <code>formatPrice($amount)</code></h6>
                        <pre class="bg-dark text-white p-3 rounded-3 mt-2"><code>echo formatPrice(1250); // 1 250,00 €</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Slug URL : <code>slugify($text)</code></h6>
                        <pre class="bg-dark text-white p-3 rounded-3 mt-2"><code>echo slugify('Mon bel Article'); // mon-bel-article</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Pagination : <code>paginate($items, $perPage, $currentPage)</code></h6>
                        <pre class="bg-dark text-white p-3 rounded-3 mt-2"><code>$paged = paginate($produits, 10, input('page', 1));</code></pre>
                    </div>
                </section>

                <!-- UI Components -->
                <section id="ui" class="doc-section mb-5 border-top pt-5">
                    <h2 class="fw-bold mb-4">Composants UI (<code>ui_helper.php</code>)</h2>
                    
                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Tableau Magique : <code>renderTable($data, $cols, $actions, $entity)</code></h6>
                        <p class="small text-muted">Affiche automatiquement les images, les prix et les boutons d'action.</p>
                        <pre class="bg-dark text-warning p-3 rounded-3 mt-2"><code>$cols = ['photo' => 'Produit', 'nom' => 'Nom', 'prix' => 'Tarif'];
renderTable($produits, $cols, true, 'produit');</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Champ Saisie : <code>renderInput($name, $label, $type, $val, $req)</code></h6>
                        <pre class="bg-dark text-warning p-3 rounded-3 mt-2"><code>renderInput('email', 'Adresse Email', 'email', '', true);</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Liste Déroulante (Relation) : <code>renderSelect($name, $label, $options, $kVal, $kLbl)</code></h6>
                        <pre class="bg-dark text-warning p-3 rounded-3 mt-2"><code>renderSelect('cat_id', 'Catégorie', $categories, 'id', 'nom');</code></pre>
                    </div>

                    <div class="card border-0 shadow-sm p-4 mb-3 searchable-card">
                        <h6 class="fw-bold">Carte de Statistique : <code>renderStatCard($title, $val, $icon, $color)</code></h6>
                        <pre class="bg-dark text-warning p-3 rounded-3 mt-2"><code>renderStatCard('Ventes', 450, 'cart-check', 'success');</code></pre>
                    </div>
                </section>

                <!-- Upload -->
                <section id="upload" class="doc-section mb-5 border-top pt-5">
                    <h2 class="fw-bold mb-4">Upload & Fichiers</h2>
                    <div class="card border-0 shadow-sm p-4 searchable-card">
                        <h6 class="fw-bold">Upload de fichier : <code>uploadFile($file, $folder)</code></h6>
                        <pre class="bg-dark text-white p-3 rounded-3 mt-2"><code>if($name = uploadFile($_FILES['photo'], 'users')) {
    $data['photo'] = $name;
}</code></pre>
                    </div>
                </section>

                <!-- Auth -->
                <section id="auth" class="doc-section mb-5 border-top pt-5">
                    <h2 class="fw-bold mb-4">Authentification</h2>
                    <div class="card border-0 shadow-sm p-4 bg-light searchable-card">
                        <h6 class="fw-bold">Protéger un contrôleur : <code>isLoggedIn()</code></h6>
                        <pre class="bg-dark text-danger p-3 rounded-3 mt-2"><code>if(!isLoggedIn()) redirect(BASE_URL . '/auth/login');</code></pre>
                        <p class="mt-3 mb-0 small">Note : La classe <code>Controller.php</code> inclut une méthode <code>checkAuth()</code> qui utilise déjà ce système.</p>
                    </div>
                </section>

                <!-- Forge -->
                <section id="forge" class="doc-section border-top pt-5">
                    <h2 class="fw-bold mb-4 text-primary">Le Magic Forge</h2>
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>Accédez à l'interface d'administration via l'onglet <strong>Administration</strong> du menu.
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-primary h-100 searchable-card">
                                <div class="card-body">
                                    <h5 class="fw-bold"><i class="bi bi-table me-2"></i>Gestion de Tables</h5>
                                    <p class="text-muted small">Parcourez, videz ou supprimez n'importe quelle table de votre base de données.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-primary h-100 searchable-card">
                                <div class="card-body">
                                    <h5 class="fw-bold"><i class="bi bi-code-square me-2"></i>Générateur de CRUD</h5>
                                    <p class="text-muted small">Générez Table + Contrôleur + Vues automatiquement en définissant vos champs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('docSearch');
    const cards = document.querySelectorAll('.searchable-card');
    const sections = document.querySelectorAll('.doc-section');
    const navLinks = document.querySelectorAll('#doc-nav .list-group-item');

    searchInput.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase().trim();

        if (term === '') {
            cards.forEach(c => c.style.display = 'block');
            sections.forEach(s => s.style.display = 'block');
            return;
        }

        sections.forEach(section => {
            let sectionHasMatch = false;
            const sectionTitle = section.querySelector('h2').textContent.toLowerCase();
            
            // Check if section title matches
            if (sectionTitle.includes(term)) sectionHasMatch = true;

            const sectionCards = section.querySelectorAll('.searchable-card');
            sectionCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(term)) {
                    card.style.display = 'block';
                    sectionHasMatch = true;
                } else {
                    card.style.display = 'none';
                }
            });

            section.style.display = sectionHasMatch ? 'block' : 'none';
        });
    });

    // Handle active state on scroll
    window.addEventListener('scroll', function() {
        let scrollPos = window.scrollY + 150;
        sections.forEach(section => {
            if (section.style.display !== 'none' && scrollPos >= section.offsetTop && scrollPos < (section.offsetTop + section.offsetHeight)) {
                const id = section.getAttribute('id');
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + id) {
                        link.classList.add('active');
                    }
                });
            }
        });
    });
});
</script>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
