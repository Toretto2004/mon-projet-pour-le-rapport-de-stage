<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Formulaire d'inscription ESTAD University - Rejoignez notre établissement d'excellence">
    <title>ESTAD - Formulaire d'inscription</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/formulaire.css">
</head>

<body>
    <?php
    // Inclure le fichier de connexion
    include_once 'db_connection.php';

    class DataFetcher {
        private $db;

        public function __construct($db) {
            $this->db = $db;
        }

        public function fetchSpecialites() {
            $query = "SELECT s.id, s.libelle, s.filiere_id FROM specialites s";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function fetchTypesFormation() {
            $query = "SELECT id, libelle FROM typesformation";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function fetchFilieres() {
            $query = "SELECT id, libelle, ftf.type_formation_id FROM filieres f 
                        left join FilieresParTypesFormation ftf on ftf.filiere_id = f.id;";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // Créer une instance de la classe Database
    $database = new Database();
    $db = $database->getConnection();
    $dataFetcher = new DataFetcher($db);

    // Récupérer les données
    $typesFormation = $dataFetcher->fetchTypesFormation();
    $specialites = $dataFetcher->fetchSpecialites();
    $filieres = $dataFetcher->fetchFilieres();
    ?>

    <header>
        <a href="index.php" class="logo">
            <img src="assets/images/chapeau.png" alt="Logo ESTAD">
            <span>ESTAD <small>École Supérieure des Techniques Avancées pour le Développement</small></span>
        </a>
    </header>

    <main>
        <h1><i class="fas fa-user-graduate"></i> Formulaire d'inscription</h1>
        <p>Remplissez soigneusement le formulaire pour rejoindre notre établissement</p>
        
        <div class="progress-bar" id="formProgress"></div>

        <form id="registrationForm" action="save_student.php" method="post" novalidate>
            <div class="form-control">
                <p class="required">Nom complet</p>
                <div class="form-grid">
                    <div>
                <input type="text" name="prenom" id="prenom" placeholder="Prénom" required>
                        <small class="error-message" id="prenomError"></small>
                    </div>
                    <div>
                        <input type="text" name="deuxieme_prenom" placeholder="Deuxième prénom">
                    </div>
                    <div>
                <input type="text" name="nom_de_famille" id="nom" placeholder="Nom de famille" required>
                        <small class="error-message" id="nomError"></small>
                    </div>
                </div>
            </div>

            <div class="form-control">
                <p class="required">Informations personnelles</p>
                <div class="form-grid">
                    <div>
                <select id="sexe" name="sexe" required>
                            <option value="" disabled selected>Sélectionnez votre sexe</option>
                    <option value="Masculin">Masculin</option>
                            <option value="Feminin">Féminin</option>
                </select>
                        <small class="error-message" id="sexeError"></small>
                    </div>
                    <div>
                        <input type="date" id="date" name="date_de_naissance" required>
                        <small class="error-message" id="dateError"></small>
                    </div>
                    <div>
                        <input type="text" id="Nationalite" name="nationalite" placeholder="Nationalité" required>
                        <small class="error-message" id="nationaliteError"></small>
                    </div>
                </div>
            </div>

            <div class="form-control">
                <p class="required">Adresse</p>
                <div class="form-grid">
                    <div>
                        <input type="text" id="Quartier" name="quartier" placeholder="Quartier" required>
                        <small class="error-message" id="quartierError"></small>
                    </div>
                    <div>
                        <input type="text" id="ville" name="ville" placeholder="Ville" required>
                        <small class="error-message" id="villeError"></small>
                    </div>
                    <div>
                        <input type="text" name="departement" placeholder="Département">
                    </div>
                    <div>
                        <input type="text" name="code_postal" placeholder="Code postal">
                    </div>
                </div>
            </div>

            <div class="form-control">
                <p class="required">Contact</p>
                <div class="form-grid">
                    <div>
                        <input type="email" id="email" name="email" placeholder="Email" required>
                        <small class="error-message" id="emailError"></small>
                    </div>
                    <div>
                        <input type="tel" id="numero_telephone" name="telephone" placeholder="Numéro de téléphone" required>
                        <small class="error-message" id="telephoneError"></small>
            </div>
            </div>
            </div>

            <div class="form-control">
                <p class="required">Formation souhaitée</p>
                <div class="form-grid">
                    <div>
                <select name="type_formation" id="type_formation" required>
                            <option value="" disabled selected>Type de formation</option>
                    <?php foreach ($typesFormation as $type) : ?>
                        <option value="<?= htmlspecialchars($type['id']) ?>"><?= htmlspecialchars($type['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
                        <small class="error-message" id="formationError"></small>
            </div>
                    <div id="niveau-container" class="hidden">
                        <select name="niveau" id="niveau">
                            <option value="" disabled selected>Niveau d'études</option>
                            <option value="BTS1">Niveau 1 (BTS)</option>
                            <option value="BTS2">Niveau 2 (BTS)</option>
                            <option value="L3">Niveau 3 (Licence)</option>
                            <option value="M1">Niveau 4 (Master)</option>
                            <option value="M2">Niveau 5 (Master)</option>
                            <option value="D1">Niveau 6 (Doctorat)</option>
                            <option value="D2">Niveau 7 (Doctorat)</option>
                            <option value="D3">Niveau 8 (Doctorat)</option>
                </select>
                        <small class="error-message" id="niveauError"></small>
            </div>
                    <div id="filiere-container" class="hidden">
                        <select name="filiere" id="filiere">
                            <option value="" disabled selected>Filière</option>
                </select>
                        <small class="error-message" id="filiereError"></small>
            </div>
                    <div id="specialite-container" class="hidden">
                        <select name="specialite" id="specialite">
                            <option value="" disabled selected>Spécialité</option>
                </select>
                        <small class="error-message" id="specialiteError"></small>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button type="button" onclick="printForm()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button type="submit">
                    <i class="fas fa-paper-plane"></i> Soumettre l'inscription
                </button>
            </div>
        </form>
    </main>

    <footer>
        <a href="index.php" class="logo">
            <img src="assets/images/chapeau.png" alt="Logo ESTAD">
            <span>ESTAD <small>École Supérieure des Techniques Avancées pour le Développement</small></span>
        </a>
    </footer>

    <script>
        // Fonction pour mettre à jour la barre de progression
        function updateProgress() {
            const form = document.getElementById('registrationForm');
            const inputs = form.querySelectorAll('input[required], select[required]');
            const filledInputs = Array.from(inputs).filter(input => input.value.trim() !== '');
            const progress = (filledInputs.length / inputs.length) * 100;
            document.getElementById('formProgress').style.setProperty('--progress', `${progress}%`);
        }

        // Validation en temps réel
        document.getElementById('registrationForm').addEventListener('input', function(e) {
            updateProgress();
            
            // Validation spécifique pour chaque champ
            if (e.target.id === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const errorElement = document.getElementById('emailError');
                if (!emailRegex.test(e.target.value)) {
                    errorElement.textContent = 'Veuillez entrer une adresse email valide';
                } else {
                    errorElement.textContent = '';
                }
            }

            if (e.target.id === 'numero_telephone') {
                const phoneRegex = /^[0-9+\s-]{8,}$/;
                const errorElement = document.getElementById('telephoneError');
                if (!phoneRegex.test(e.target.value)) {
                    errorElement.textContent = 'Veuillez entrer un numéro de téléphone valide';
                } else {
                    errorElement.textContent = '';
                }
            }
        });

        // Gestion des formations
        document.addEventListener('DOMContentLoaded', function() {
            const specialites = <?php echo json_encode($specialites, JSON_HEX_TAG); ?>;
            const filieres = <?php echo json_encode($filieres, JSON_HEX_TAG); ?>;

            const typeFormationSelect = document.getElementById('type_formation');
            const filiereSelect = document.getElementById('filiere');
            const specialiteSelect = document.getElementById('specialite');
            const niveauContainer = document.getElementById('niveau-container');
            const filiereContainer = document.getElementById('filiere-container');
            const specialiteContainer = document.getElementById('specialite-container');

            typeFormationSelect.addEventListener('change', function() {
                const selectedType = this.options[this.selectedIndex].text;
                const isInitialOrContinuous = selectedType === 'Formations Initiales' || selectedType === 'Formations Continues';
                
                niveauContainer.classList.toggle('hidden', !isInitialOrContinuous);
                if (isInitialOrContinuous) {
                    document.getElementById('niveau').setAttribute('required', 'required');
                } else {
                    document.getElementById('niveau').removeAttribute('required');
                }

                updateFiliereOptions();
            });

            function updateFiliereOptions() {
                const selectedTypeId = typeFormationSelect.value;
                const filteredFilieres = filieres.filter(f => f.type_formation_id == selectedTypeId);

                filiereSelect.innerHTML = '<option value="" disabled selected>Choisissez une filière</option>';
                filteredFilieres.forEach(filiere => {
                    const option = document.createElement('option');
                    option.value = filiere.id;
                    option.textContent = filiere.libelle;
                    filiereSelect.appendChild(option);
                });

                filiereContainer.classList.toggle('hidden', filteredFilieres.length === 0);
                if (filteredFilieres.length > 0) {
                    filiereSelect.setAttribute('required', 'required');
                } else {
                    filiereSelect.removeAttribute('required');
                }

                specialiteContainer.classList.add('hidden');
                specialiteSelect.removeAttribute('required');
            }

            filiereSelect.addEventListener('change', function() {
                const selectedFiliereId = this.value;
                const filteredSpecialites = specialites.filter(s => s.filiere_id == selectedFiliereId);

                specialiteSelect.innerHTML = '<option value="" disabled selected>Choisissez une spécialité</option>';
                filteredSpecialites.forEach(specialite => {
                    const option = document.createElement('option');
                    option.value = specialite.id;
                    option.textContent = specialite.libelle;
                    specialiteSelect.appendChild(option);
                });

                specialiteContainer.classList.toggle('hidden', filteredSpecialites.length === 0);
                if (filteredSpecialites.length > 0) {
                    specialiteSelect.setAttribute('required', 'required');
                } else {
                    specialiteSelect.removeAttribute('required');
                }
            });
        });

        // Fonction d'impression
        function printForm() {
            window.print();
        }

        // Animation des champs de formulaire
        document.querySelectorAll('input, select').forEach(element => {
            element.addEventListener('focus', function() {
                this.closest('.form-control').style.transform = 'scale(1.01)';
            });

            element.addEventListener('blur', function() {
                this.closest('.form-control').style.transform = 'scale(1)';
            });
});
    </script>
</body>

</html>
