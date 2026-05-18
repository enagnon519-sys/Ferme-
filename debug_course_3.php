<?php
// Script de débogage pour le cours ID 3
echo "<h1>🔍 DÉBOGAGE DU COURS ID 3</h1>";

// Données des cours (copiées depuis courses.php)
$courses = [
    [
        'id' => 1,
        'titre' => 'Élevage de poules biologiques',
        'description' => 'Formation complète sur l\'élevage de poules en agriculture biologique, de l\'alimentation à la production d\'œufs.',
        'categorie' => 'animal',
        'type' => 'video',
        'prix' => 15000,
        'duree' => '4 heures',
        'niveau' => 'débutant',
        'statut' => 'publié',
        'vues' => 245,
        'achats' => 89,
        'note_moyenne' => 4.8,
        'nombre_avis' => 23,
        'created_at' => '2024-01-15 10:30:00',
        'instructeur' => 'Dr. Jean Koffi',
        'image_couverture' => 'https://picsum.photos/seed/poules-bio/400/300.jpg',
        'modules' => [
            'Introduction à l\'élevage biologique',
            'Alimentation et nutrition',
            'Logement et environnement',
            'Santé et prévention',
            'Production et commercialisation'
        ],
        'objectifs' => [
            'Maîtriser les techniques d\'élevage biologique',
            'Optimiser la production d\'œufs',
            'Assurer la santé du troupeau',
            'Comprendre les normes de certification'
        ]
    ],
    [
        'id' => 2,
        'titre' => 'Culture de tomates BIO',
        'description' => 'Apprenez les techniques modernes de culture de tomates en agriculture biologique, du semis à la récolte.',
        'categorie' => 'vegetal',
        'type' => 'pdf',
        'prix' => 12000,
        'duree' => '50 pages',
        'niveau' => 'intermédiaire',
        'statut' => 'publié',
        'vues' => 189,
        'achats' => 67,
        'note_moyenne' => 4.6,
        'nombre_avis' => 18,
        'created_at' => '2024-01-20 14:15:00',
        'instructeur' => 'Marie Sossou',
        'image_couverture' => 'https://picsum.photos/seed/tomates-bio/400/300.jpg',
        'modules' => [
            'Préparation du sol',
            'Choix des variétés',
            'Plantation et entretien',
            'Lutte biologique contre les ravageurs',
            'Récolte et conservation'
        ],
        'objectifs' => [
            'Produire des tomates de qualité supérieure',
            'Maîtriser les techniques de culture BIO',
            'Optimiser le rendement',
            'Prévenir les maladies courantes'
        ]
    ],
    [
        'id' => 3,
        'titre' => 'Santé animale et prévention',
        'description' => 'Cours vidéo sur la santé des animaux d\'élevage, la prévention des maladies et les traitements naturels.',
        'categorie' => 'animal',
        'type' => 'video',
        'prix' => 18000,
        'duree' => '6 heures',
        'niveau' => 'avancé',
        'statut' => 'publié',
        'vues' => 156,
        'achats' => 45,
        'note_moyenne' => 4.9,
        'nombre_avis' => 12,
        'created_at' => '2024-01-25 09:45:00',
        'instructeur' => 'Dr. Paul Aho',
        'image_couverture' => 'https://picsum.photos/seed/sante-animale/400/300.jpg',
        'modules' => [
            'Introduction à la santé animale',
            'Anatomie et physiologie',
            'Maladies courantes et symptômes',
            'Méthodes de prévention',
            'Traitements naturels et alternatifs'
        ],
        'objectifs' => [
            'Identifier rapidement les symptômes',
            'Mettre en place des mesures préventives',
            'Utiliser des traitements naturels',
            'Assurer le bien-être animal'
        ]
    ]
];

echo "<h2>📋 Liste des cours disponibles:</h2>";
foreach ($courses as $index => $course) {
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>Index:</strong> $index | ";
    echo "<strong>ID:</strong> {$course['id']} | ";
    echo "<strong>Titre:</strong> {$course['titre']} | ";
    echo "<strong>Prix:</strong> {$course['prix']} FCFA";
    echo "</div>";
}

echo "<h2>🔍 Test de recherche du cours ID 3:</h2>";

// Simulation de la recherche comme dans course-details.php
$course_id = 3;
$course = null;

echo "<p><strong>ID recherché:</strong> $course_id</p>";

foreach ($courses as $c) {
    echo "<p>Test avec cours ID: {$c['id']} - Titre: {$c['titre']}</p>";
    if ($c['id'] == $course_id) {
        $course = $c;
        echo "<p style='color: green; font-weight: bold;'>✅ COURS TROUVÉ!</p>";
        break;
    }
}

if ($course) {
    echo "<h3 style='color: green;'>✅ Détails du cours trouvé:</h3>";
    echo "<pre>";
    print_r($course);
    echo "</pre>";
    
    echo "<h3>🔗 Liens générés pour ce cours:</h3>";
    echo "<p><strong>Lien 'Payer la formation':</strong> ";
    echo "<code>index.php?page=payment&course_id={$course['id']}</code></p>";
    
    echo "<p><strong>Lien 'Voir':</strong> ";
    echo "<code>index.php?page=course-details&id={$course['id']}</code></p>";
    
    echo "<h3>🧪 Test des liens:</h3>";
    echo "<p><a href='index.php?page=payment&course_id={$course['id']}' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📄 Tester Payer la formation</a></p>";
    echo "<p><a href='index.php?page=course-details&id={$course['id']}' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>👁️ Tester Voir</a></p>";
    
} else {
    echo "<h3 style='color: red;'>❌ Aucun cours trouvé pour l'ID $course_id</h3>";
}

echo "<h2>🔍 Test avec tous les IDs:</h2>";
foreach ([1, 2, 3] as $test_id) {
    echo "<h3>Test ID $test_id:</h3>";
    $found = false;
    foreach ($courses as $c) {
        if ($c['id'] == $test_id) {
            echo "<p style='color: green;'>✅ Trouvé: {$c['titre']}</p>";
            echo "<p>Lien: <code>index.php?page=course-details&id=$test_id</code></p>";
            $found = true;
            break;
        }
    }
    if (!$found) {
        echo "<p style='color: red;'>❌ Non trouvé</p>";
    }
}

echo "<h2>🔍 Vérification du router:</h2>";
echo "<p>La page 'course-details' doit être définie dans index.php</p>";
echo "<p>Vérifiez que cette ligne existe:</p>";
echo "<pre>'course-details' => 'course-details.php',</pre>";

echo "<p><a href='index.php?page=courses' style='background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔙 Retour aux cours</a></p>";
?>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    h1 { color: #84cc16; }
    h2 { color: #65a30d; border-bottom: 2px solid #84cc16; padding-bottom: 5px; }
    h3 { color: #333; }
    pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; }
    code { background: #e9ecef; padding: 2px 5px; border-radius: 3px; }
</style>
