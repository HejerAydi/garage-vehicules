<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage - Ajouter un véhicule</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div id="app" class="container py-5">
    <h1 class="text-center mb-5 text-primary fw-bold">Garage – Ajouter un véhicule</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <form @submit.prevent="ajouter">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="immatriculation" class="form-label">Immatriculation *</label>
                                <input type="text" id="immatriculation" v-model="vehicule.immatriculation" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="marque" class="form-label">Marque *</label>
                                <input type="text" id="marque" v-model="vehicule.marque" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modele" class="form-label">Modèle *</label>
                                <input type="text" id="modele" v-model="vehicule.modele" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="couleur" class="form-label">Couleur</label>
                                <input type="text" id="couleur" v-model="vehicule.couleur" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="annee" class="form-label">Année *</label>
                                <input type="number" id="annee" v-model="vehicule.annee" class="form-control" required min="1900" :max="new Date().getFullYear() + 1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kilometrage" class="form-label">Kilométrage *</label>
                                <input type="number" id="kilometrage" v-model="vehicule.kilometrage" class="form-control" required min="0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="carrosserie" class="form-label">Carrosserie *</label>
                                <select id="carrosserie" v-model="vehicule.carrosserie" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    <option value="berline">Berline</option>
                                    <option value="SUV">SUV</option>
                                    <option value="break">Break</option>
                                    <option value="coupé">Coupé</option>
                                    <option value="monospace">Monospace</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="energie" class="form-label">Énergie *</label>
                                <select id="energie" v-model="vehicule.energie" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    <option value="essence">Essence</option>
                                    <option value="diesel">Diesel</option>
                                    <option value="électrique">Électrique</option>
                                    <option value="hybride">Hybride</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="boite" class="form-label">Boîte *</label>
                                <select id="boite" v-model="vehicule.boite" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    <option value="manuelle">Manuelle</option>
                                    <option value="automatique">Automatique</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('vehicules.liste') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success" :disabled="saving">
                                <span v-if="saving" class="spinner-border spinner-border-sm" role="status"></span>
                                Ajouter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const app = Vue.createApp({
    data() {
        return {
            vehicule: {
                immatriculation: '',
                marque: '',
                modele: '',
                couleur: '',
                annee: '',
                kilometrage: '',
                carrosserie: '',
                energie: '',
                boite: ''
            },
            saving: false
        }
    },
    methods: {
        ajouter() {
            this.saving = true;
            axios.post('/api/vehicules', this.vehicule)
                .then(() => {
                    alert('Véhicule ajouté avec succès !');
                    window.location.href = '{{ route("vehicules.liste") }}';
                })
                .catch(err => {
                    console.error(err);
                    alert('Erreur lors de l\'ajout : ' + (err.response?.data?.message || err.message));
                })
                .finally(() => this.saving = false);
        }
    }
});

app.mount('#app');
</script>

</body>
</html>
