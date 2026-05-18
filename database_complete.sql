-- Base de données complète pour la Ferme ENAGNON
-- Créée le 04/05/2026 - Version complète avec table étudiants et e-learning

CREATE DATABASE IF NOT EXISTS ferme_enagnon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ferme_enagnon;

-- =============================================
-- TABLES EXISTANTES (préservées si existantes)
-- =============================================

-- Table administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table formations
CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    contenu TEXT,
    duree VARCHAR(50),
    prix DECIMAL(10,2),
    image VARCHAR(255),
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table inscriptions aux formations
CREATE TABLE IF NOT EXISTS inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    message TEXT,
    statut ENUM('nouveau', 'confirmé', 'annulé') DEFAULT 'nouveau',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE
);

-- Table partenariats
CREATE TABLE IF NOT EXISTS partenariats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_entreprise VARCHAR(200) NOT NULL,
    nom_contact VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    type_partenariat ENUM('investissement', 'distribution', 'commercial', 'autre') NOT NULL,
    description TEXT,
    statut ENUM('nouveau', 'en_cours', 'accepté', 'refusé') DEFAULT 'nouveau',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table messages contact
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    sujet VARCHAR(200),
    message TEXT NOT NULL,
    statut ENUM('non_lu', 'lu', 'traité') DEFAULT 'non_lu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table galerie
CREATE TABLE IF NOT EXISTS galerie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200),
    description TEXT,
    image VARCHAR(255) NOT NULL,
    categorie ENUM('ferme', 'animaux', 'formations', 'pdg', 'installations') NOT NULL,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table produits/élevages
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    categorie ENUM('porcs', 'aulacodes', 'volailles', 'agricole') NOT NULL,
    description TEXT,
    prix DECIMAL(10,2),
    image VARCHAR(255),
    caracteristiques TEXT,
    statut ENUM('disponible', 'indisponible') DEFAULT 'disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table newsletter
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table témoignages
CREATE TABLE IF NOT EXISTS temoignages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    fonction VARCHAR(100),
    message TEXT NOT NULL,
    note INT DEFAULT 5,
    image VARCHAR(255),
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table statistiques
CREATE TABLE IF NOT EXISTS statistiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_stat VARCHAR(50) NOT NULL,
    valeur INT NOT NULL,
    date_stat DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- NOUVELLES TABLES POUR E-LEARNING ET ÉTUDIANTS
-- =============================================

-- Table étudiants (manquante)
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    bio TEXT,
    avatar VARCHAR(255),
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table cours e-learning
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(50) NOT NULL,
    level ENUM('Débutant', 'Intermédiaire', 'Avancé') DEFAULT 'Débutant',
    duration VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    instructor VARCHAR(100),
    rating DECIMAL(3,2) DEFAULT 0.0,
    students_count INT DEFAULT 0,
    lessons_count INT DEFAULT 0,
    certificate_available BOOLEAN DEFAULT TRUE,
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table inscriptions aux cours (enrollments)
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completion_date TIMESTAMP NULL,
    progress_percentage DECIMAL(5,2) DEFAULT 0.0,
    status ENUM('active', 'completed', 'dropped') DEFAULT 'active',
    certificate_issued BOOLEAN DEFAULT FALSE,
    certificate_url VARCHAR(255),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
);

-- Table leçons de cours
CREATE TABLE IF NOT EXISTS lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    content TEXT,
    video_url VARCHAR(255),
    duration_minutes INT DEFAULT 0,
    order_index INT NOT NULL,
    is_free BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Table progression étudiant par leçon
CREATE TABLE IF NOT EXISTS lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    completion_time TIMESTAMP NULL,
    time_spent_minutes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (student_id, lesson_id)
);

-- Table certificats
CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    certificate_number VARCHAR(100) UNIQUE NOT NULL,
    issue_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    pdf_url VARCHAR(255),
    status ENUM('active', 'revoked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Table paiements
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('carte', 'mobile_money', 'virement', 'espece') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Table quiz/tests
CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    time_limit_minutes INT DEFAULT 0,
    passing_score DECIMAL(5,2) DEFAULT 70.0,
    max_attempts INT DEFAULT 3,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Table questions de quiz
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('multiple_choice', 'true_false', 'text') DEFAULT 'multiple_choice',
    order_index INT NOT NULL,
    points DECIMAL(5,2) DEFAULT 1.0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- Table options de questions
CREATE TABLE IF NOT EXISTS question_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text VARCHAR(500) NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    order_index INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE
);

-- Table résultats de quiz
CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    max_score DECIMAL(5,2) NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    passed BOOLEAN DEFAULT FALSE,
    time_taken_minutes INT DEFAULT 0,
    attempt_number INT DEFAULT 1,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- =============================================
-- DONNÉES INITIALES
-- =============================================

-- Administrateur par défaut (mot de passe: admin123)
INSERT IGNORE INTO admins (nom, email, password, role) VALUES 
('Administrateur ENAGNON', 'admin@enagnon.bj', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Étudiant de test (mot de passe: engnon2024)
INSERT IGNORE INTO students (full_name, email, password, status) VALUES 
('Étudiant Test', 'etudiant@ferme-engnon.bj', '$2y$10$ABC123ExampleHashedPassword', 'active');

-- Formations initiales
INSERT IGNORE INTO formations (titre, description, contenu, duree, prix, statut) VALUES 
('Formation en Élevage Porcin Moderne', 'Apprenez les techniques modernes d élevage de porcs', 'Formation complète sur l élevage porcin moderne avec les dernières techniques', '3 semaines', 50000, 'actif'),
('Formation en Élevage d Aulacodes', 'Maîtrisez l élevage des aulacodes (grands rongeurs)', 'Formation pratique sur l élevage des aulacodes pour la production de viande', '2 semaines', 35000, 'actif'),
('Formation Avicole Spécialisée', 'Élevage moderne de volailles', 'Formation complète sur l élevage de poulets de chair et pondeuses', '4 semaines', 60000, 'actif'),
('Agriculture Moderne et Durable', 'Techniques agricoles innovantes', 'Formation sur les techniques agricoles modernes et durables', '3 semaines', 45000, 'actif');

-- Cours e-learning initiaux
INSERT IGNORE INTO courses (title, description, category, level, duration, price, instructor, rating, students_count, lessons_count, certificate_available, featured, status) VALUES 
('Élevage de poules BIO', 'Formation complète sur l élevage biologique moderne des poules, de l alimentation à la production.', 'Élevage', 'Débutant', '12h', 25000, 'Dr. Marie Koffi', 4.8, 234, 24, TRUE, TRUE, 'active'),
('Culture de tomates hydroponique', 'Apprenez les techniques modernes de culture hydroponique pour une production maximale.', 'Agriculture', 'Intermédiaire', '8h', 18000, 'Prof. Paul Assaba', 4.9, 189, 16, TRUE, TRUE, 'active'),
('Santé et bien-être animal', 'Maîtrisez les techniques vétérinaires essentielles pour le bien-être de vos animaux.', 'Santé', 'Avancé', '15h', 35000, 'Dr. Jean Boko', 4.7, 156, 30, TRUE, FALSE, 'active'),
('Gestion financière agricole', 'Optimisez la rentabilité de votre ferme avec une gestion financière efficace.', 'Gestion', 'Intermédiaire', '10h', 22000, 'Mme. Amina Traoré', 4.6, 98, 20, TRUE, FALSE, 'active'),
('Irrigation intelligente', 'Systèmes d irrigation modernes pour une agriculture durable et productive.', 'Technologie', 'Intermédiaire', '14h', 28000, 'Ing. Marc Kodjo', 4.8, 145, 28, TRUE, TRUE, 'active'),
('Commercialisation des produits agricoles', 'Développez votre marché et optimisez la vente de vos produits agricoles.', 'Marketing', 'Débutant', '6h', 15000, 'M. Yves Sossou', 4.5, 267, 12, FALSE, FALSE, 'active');

-- Leçons pour le cours "Élevage de poules BIO"
INSERT IGNORE INTO lessons (course_id, title, description, duration_minutes, order_index, status) VALUES 
(1, 'Introduction à l élevage biologique', 'Présentation des principes de l élevage biologique moderne', 30, 1, 'active'),
(1, 'Alimentation BIO', 'Techniques d alimentation naturelle pour poules', 45, 2, 'active'),
(1, 'Logement et environnement', 'Conception de poulaillers écologiques', 40, 3, 'active'),
(1, 'Santé et prévention', 'Méthodes naturelles de prévention des maladies', 35, 4, 'active'),
(1, 'Production et commercialisation', 'Optimisation de la production et circuits de vente', 30, 5, 'active');

-- Produits initiaux
INSERT IGNORE INTO produits (nom, categorie, description, prix, caracteristiques, statut) VALUES 
('Porcs de race améliorée', 'porcs', 'Porcs de haute qualité pour reproduction et engraissement', 15000, 'Race Large White, croissance rapide, bonne conversion alimentaire', 'disponible'),
('Aulacodes sélectionnés', 'aulacodes', 'Aulacodes de grande taille pour production de viande', 8000, 'Poids adulte 2-3kg, reproduction rapide', 'disponible'),
('Poulets de chair ISA', 'volailles', 'Poulets de chair à croissance rapide', 2500, 'Prêt en 45 jours, poids 2.5kg', 'disponible'),
('Poules pondeuses Lohmann', 'volailles', 'Pondeuses à haute production', 3500, '300 œufs/an, qualité supérieure', 'disponible'),
('Maïs hybride improved', 'agricole', 'Semences de maïs à haut rendement', 1500, 'Rendement 8-10 tonnes/ha, résistant aux maladies', 'disponible');

-- Témoignages initiaux
INSERT IGNORE INTO temoignages (nom, fonction, message, note, statut) VALUES 
('Koffi Akpovi', 'Éleveur', 'La formation en élevage porcin a transformé mon activité. Je recommande vivement !', 5, 'actif'),
('Adjoua Maria', 'Agricultrice', 'Les techniques agricoles modernes apprises à ENAGNON m ont permis d augmenter mes rendements de 60%', 5, 'actif'),
('Sylvain Gbaguidi', 'Entrepreneur', 'Excellent partenariat avec ENAGNON. Professionnalisme et qualité garantis', 5, 'actif');

-- Statistiques initiales
INSERT IGNORE INTO statistiques (type_stat, valeur, date_stat) VALUES 
('visites', 1250, '2026-05-03'),
('formations', 45, '2026-05-03'),
('partenariats', 12, '2026-05-03'),
('produits_vendus', 289, '2026-05-03');

-- Inscription de l'étudiant de test aux cours
INSERT IGNORE INTO enrollments (student_id, course_id, progress_percentage, status) VALUES 
(1, 1, 75.0, 'active'),
(1, 2, 100.0, 'completed'),
(1, 3, 30.0, 'active');

-- Certificat pour le cours terminé
INSERT IGNORE INTO certificates (student_id, course_id, certificate_number) VALUES 
(1, 2, 'CERT-2026-0001');

-- =============================================
-- INDEX POUR OPTIMISATION
-- =============================================

-- Index pour les tables existantes
CREATE INDEX IF NOT EXISTS idx_formations_statut ON formations(statut);
CREATE INDEX IF NOT EXISTS idx_inscriptions_statut ON inscriptions(statut);
CREATE INDEX IF NOT EXISTS idx_partenariats_statut ON partenariats(statut);
CREATE INDEX IF NOT EXISTS idx_messages_statut ON messages(statut);
CREATE INDEX IF NOT EXISTS idx_galerie_categorie ON galerie(categorie);
CREATE INDEX IF NOT EXISTS idx_produits_categorie ON produits(categorie);
CREATE INDEX IF NOT EXISTS idx_produits_statut ON produits(statut);
CREATE INDEX IF NOT EXISTS idx_temoignages_statut ON temoignages(statut);
CREATE INDEX IF NOT EXISTS idx_statistiques_date ON statistiques(date_stat);

-- Index pour les nouvelles tables
CREATE INDEX IF NOT EXISTS idx_students_email ON students(email);
CREATE INDEX IF NOT EXISTS idx_students_status ON students(status);
CREATE INDEX IF NOT EXISTS idx_courses_category ON courses(category);
CREATE INDEX IF NOT EXISTS idx_courses_status ON courses(status);
CREATE INDEX IF NOT EXISTS idx_courses_featured ON courses(featured);
CREATE INDEX IF NOT EXISTS idx_enrollments_student ON enrollments(student_id);
CREATE INDEX IF NOT EXISTS idx_enrollments_course ON enrollments(course_id);
CREATE INDEX IF NOT EXISTS idx_enrollments_status ON enrollments(status);
CREATE INDEX IF NOT EXISTS idx_lessons_course ON lessons(course_id);
CREATE INDEX IF NOT EXISTS idx_lessons_order ON lessons(course_id, order_index);
CREATE INDEX IF NOT EXISTS idx_lesson_progress_student ON lesson_progress(student_id);
CREATE INDEX IF NOT EXISTS idx_certificates_student ON certificates(student_id);
CREATE INDEX IF NOT EXISTS idx_certificates_course ON certificates(course_id);
CREATE INDEX IF NOT EXISTS idx_payments_student ON payments(student_id);
CREATE INDEX IF NOT EXISTS idx_payments_status ON payments(payment_status);
CREATE INDEX IF NOT EXISTS idx_quizzes_course ON quizzes(course_id);
CREATE INDEX IF NOT EXISTS idx_quiz_results_student ON quiz_results(student_id);
CREATE INDEX IF NOT EXISTS idx_quiz_results_quiz ON quiz_results(quiz_id);

-- =============================================
-- VUES UTILITAIRES
-- =============================================

-- Vue pour les statistiques des étudiants
CREATE OR REPLACE VIEW student_stats AS
SELECT 
    s.id,
    s.full_name,
    s.email,
    COUNT(DISTINCT e.course_id) as enrolled_courses,
    COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.course_id END) as completed_courses,
    COUNT(DISTINCT CASE WHEN c.certificate_issued = 1 THEN c.course_id END) as certificates_count,
    AVG(e.progress_percentage) as average_progress
FROM students s
LEFT JOIN enrollments e ON s.id = e.student_id
LEFT JOIN certificates c ON s.id = c.student_id
WHERE s.status = 'active'
GROUP BY s.id, s.full_name, s.email;

-- Vue pour les statistiques des cours
CREATE OR REPLACE VIEW course_stats AS
SELECT 
    c.id,
    c.title,
    c.category,
    c.price,
    COUNT(DISTINCT e.student_id) as enrolled_students,
    COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.student_id END) as completed_students,
    AVG(e.progress_percentage) as average_progress,
    COUNT(DISTINCT c.id) as certificates_issued
FROM courses c
LEFT JOIN enrollments e ON c.id = e.course_id
LEFT JOIN certificates cert ON c.id = cert.course_id
WHERE c.status = 'active'
GROUP BY c.id, c.title, c.category, c.price;

-- =============================================
-- PROCÉDURES STOCKÉES
-- =============================================

DELIMITER //

-- Procédure pour mettre à jour la progression d'un étudiant
CREATE PROCEDURE IF NOT EXISTS update_student_progress(
    IN p_student_id INT,
    IN p_course_id INT
)
BEGIN
    DECLARE total_lessons INT DEFAULT 0;
    DECLARE completed_lessons INT DEFAULT 0;
    DECLARE progress_percentage DECIMAL(5,2) DEFAULT 0;
    
    -- Compter le nombre total de leçons pour le cours
    SELECT COUNT(*) INTO total_lessons 
    FROM lessons 
    WHERE course_id = p_course_id AND status = 'active';
    
    -- Compter le nombre de leçons complétées par l'étudiant
    SELECT COUNT(*) INTO completed_lessons 
    FROM lesson_progress lp
    JOIN lessons l ON lp.lesson_id = l.id
    WHERE lp.student_id = p_student_id 
    AND l.course_id = p_course_id 
    AND lp.completed = TRUE;
    
    -- Calculer le pourcentage de progression
    IF total_lessons > 0 THEN
        SET progress_percentage = (completed_lessons / total_lessons) * 100;
    END IF;
    
    -- Mettre à jour la progression dans la table enrollments
    UPDATE enrollments 
    SET progress_percentage = progress_percentage,
        completion_date = CASE WHEN progress_percentage = 100 THEN NOW() ELSE completion_date END
    WHERE student_id = p_student_id AND course_id = p_course_id;
    
    -- Si progression = 100%, créer un certificat
    IF progress_percentage = 100 THEN
        INSERT IGNORE INTO certificates (student_id, course_id, certificate_number)
        VALUES (p_student_id, p_course_id, CONCAT('CERT-', YEAR(NOW()), '-', LPAD(p_student_id, 4, '0', '0'), '-', LPAD(p_course_id, 3, '0', '0')));
        
        UPDATE enrollments 
        SET certificate_issued = TRUE 
        WHERE student_id = p_student_id AND course_id = p_course_id;
    END IF;
END//

DELIMITER ;

-- =============================================
-- DÉCLLENCHEURS (TRIGGERS)
-- =============================================

DELIMITER //

-- Trigger pour mettre à jour le nombre d'étudiants lors d'une inscription
CREATE TRIGGER IF NOT EXISTS update_course_students_count
AFTER INSERT ON enrollments
FOR EACH ROW
BEGIN
    UPDATE courses 
    SET students_count = (
        SELECT COUNT(*) 
        FROM enrollments 
        WHERE course_id = NEW.course_id AND status = 'active'
    )
    WHERE id = NEW.course_id;
END//

-- Trigger pour mettre à jour la progression lors de la complétion d'une leçon
CREATE TRIGGER IF NOT EXISTS update_lesson_progress_trigger
AFTER UPDATE ON lesson_progress
FOR EACH ROW
BEGIN
    IF NEW.completed = TRUE AND (OLD.completed IS NULL OR OLD.completed = FALSE) THEN
        CALL update_student_progress(NEW.student_id, (
            SELECT course_id 
            FROM lessons 
            WHERE id = NEW.lesson_id
        ));
    END IF;
END//

DELIMITER ;

-- =============================================
-- FIN DU SCRIPT
-- =============================================

-- Message de confirmation
SELECT 'Script SQL exécuté avec succès!' as message,
       COUNT(*) as total_tables_created
FROM information_schema.tables 
WHERE table_schema = 'ferme_enagnon';
