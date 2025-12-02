<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage - Liste des véhicules</title>

    <!-- Vue 3 + Axios -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div id="app" class="container py-5">
    <h1 class="text-center mb-5 text-primary fw-bold">Garage – Liste des véhicules</h1>

    <div class="mb-4 text-center">
        <a href="{{ route('vehicules.ajouter') }}" class="btn btn-success btn-lg">
            <i class="fas fa-plus"></i> Ajouter un véhicule
        </a>
    </div>

    <div class="text-center mb-3" v-if="vehicules.length === 0">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-3">Chargement des véhicules…</p>
    </div>

    <div class="card shadow" v-else>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Immatriculation</th>
                        <th>Marque</th>
                        <th>Modèle</th>
                        <th>Couleur</th>
                        <th>Année</th>
                        <th>Kilométrage</th>
                        <th>Carrosserie</th>
                        <th>Énergie</th>
                        <th>Boîte</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="v in vehicules" :key="v.id">
                        <td><strong>@{{ v.immatriculation }}</strong></td>
                        <td>@{{ v.marque }}</td>
                        <td>@{{ v.modele }}</td>
                        <td>@{{ v.couleur || '-' }}</td>
                        <td>@{{ v.annee }}</td>
                        <td>@{{ Number(v.kilometrage).toLocaleString() }} km</td>
                        <td>@{{ v.carrosserie }}</td>
                        <td>@{{ v.energie }}</td>
                        <td>@{{ v.boite }}</td>
                        <td>
                            <button @click="supprimer(v.id)" class="btn btn-sm btn-danger">
                                Supprimer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// On change les délimiteurs de Vue pour ne plus entrer en conflit avec Blade
const app = Vue.createApp({
    data() {
        return {
            vehicules: []
        }
    },
    methods: {
        charger() {
            axios.get('/api/vehicules')
                .then(res => {
                    // Laravel renvoie souvent { data: [...] }, parfois directement le tableau
                    this.vehicules = res.data.data || res.data;
                    console.log('Vehicules loaded:', this.vehicules);
                })
                .catch(err => {
                    console.error(err);
                    alert('Erreur API : ' + err.message);
                });
        },
        supprimer(id) {
            if (confirm('Voulez-vous vraiment supprimer ce véhicule ?')) {
                axios.delete('/api/vehicules/' + id)
                    .then(() => this.charger())
                    .catch(() => alert('Erreur lors de la suppression'));
            }
        }
    },
    mounted() {
        console.log('Vue app mounted');
        this.charger();
    }
});

app.mount('#app');

</script>

</body>
</html>