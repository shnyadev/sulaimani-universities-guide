<?php
// for the list page, includes basic information only

function getUniversityBasic($dbh, $search = '', $type = '') {

    $sql = "SELECT id, name, type, image
            FROM universities
            WHERE 1 = 1";

    $params = [];

    if ($search !== '') {

        $sql .= " AND (
            universities.name LIKE ?

            OR EXISTS (
                SELECT 1 FROM colleges c
                WHERE c.university_id = universities.id
                AND c.name LIKE ?
            )

            OR EXISTS (
                SELECT 1 FROM colleges c
                JOIN majors m ON m.college_id = c.id
                WHERE c.university_id = universities.id
                AND m.name LIKE ?
            )
        )";

        $keyword = '%' . $search . '%';

        $params[] = $keyword;
        $params[] = $keyword;
        $params[] = $keyword;
    }

    if (in_array($type, ['public', 'private'], true)) {

        $sql .= " AND LOWER(universities.type) = ?";
        $params[] = $type;
    }

    $sql .= " ORDER BY name";

    $q = $dbh->prepare($sql);
    $q->execute($params);

    return $q->fetchAll();
}

// for the detail page, includes every information about the university
function getUniversity($dbh, $id) {
    $q = $dbh->prepare(
        "SELECT id, name, type, address, website, image, established_year, latitude, longitude
         FROM universities WHERE id = ?"
    );
    $q->execute([$id]);
    return $q->fetch();   
}

function getUniversityContacts($dbh, $universityId) {
    $q = $dbh->prepare(
        "SELECT type, value, label FROM university_contact
         WHERE university_id = ? ORDER BY type, label"
    );
    $q->execute([$universityId]);
    return $q->fetchAll();
}

function getColleges($dbh, $universityId) {
    $q = $dbh->prepare(
        "SELECT id, name FROM colleges
         WHERE university_id = ? ORDER BY name"
    );
    $q->execute([$universityId]);
    return $q->fetchAll();
}

// detail view: one college plus its university's name
function getCollege($dbh, $id) {
    $q = $dbh->prepare(
        "SELECT c.id, c.name, c.university_id, u.name AS university_name
         FROM colleges c
         JOIN universities u ON u.id = c.university_id
         WHERE c.id = ?"
    );
    $q->execute([$id]);
    return $q->fetch();   // false if not found
}

// list view: just enough for the college page
function getMajorsByCollege($dbh, $collegeId) {
    $q = $dbh->prepare(
        "SELECT id, name, degree_level
         FROM majors
         WHERE college_id = ?
         ORDER BY name"
    );
    $q->execute([$collegeId]);
    return $q->fetchAll();
}

// detail view: everything about one major, plus its college and university names
function getMajor($dbh, $id) {
    $q = $dbh->prepare(
        "SELECT m.id, m.name, m.degree_level, m.duration_years,
                m.study_language, m.Description AS description,
                c.id AS college_id, c.name AS college_name,
                u.id AS university_id, u.name AS university_name
         FROM majors m
         JOIN colleges c ON c.id = m.college_id
         JOIN universities u ON u.id = c.university_id
         WHERE m.id = ?"
    );
    $q->execute([$id]);
    return $q->fetch();   // false if not found
}
// includes the stored password hash because signin.php needs it to verify the password
function getUserByEmail($dbh, $email) {
    $q = $dbh->prepare(
        "SELECT id, name, email, password, role FROM users WHERE email = ?"
    );
    $q->execute([$email]);
    return $q->fetch();   // false if not found
}

// returns the new user's id; the password is hashed here, never stored as plain text.
// role is not set here: the table's default makes every new account a normal 'user'
function createUser($dbh, $name, $email, $password) {
    $q = $dbh->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );
    $q->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    return (int)$dbh->lastInsertId();
}
// Retrieve all study programs with optional filters
function getAllMajors($dbh, $search = '', $universityId = 0, $collegeId = 0, $degree = '') {

    $sql = "SELECT
                m.id,
                m.name,
                m.degree_level,
                m.duration_years,
                m.study_language,
                c.id AS college_id,
                c.name AS college_name,
                u.id AS university_id,
                u.name AS university_name
            FROM majors m
            JOIN colleges c ON c.id = m.college_id
            JOIN universities u ON u.id = c.university_id
            WHERE 1 = 1";

    $params = [];

    if ($search !== '') {
        $sql .= " AND (
            m.name LIKE ?
            OR c.name LIKE ?
            OR u.name LIKE ?
        )";

        $keyword = '%' . $search . '%';

        $params[] = $keyword;
        $params[] = $keyword;
        $params[] = $keyword;
    }

    if ($universityId > 0) {
        $sql .= " AND u.id = ?";
        $params[] = $universityId;
    }

    if ($collegeId > 0) {
        $sql .= " AND c.id = ?";
        $params[] = $collegeId;
    }

    if ($degree !== '') {
        $sql .= " AND m.degree_level = ?";
        $params[] = $degree;
    }

    $sql .= " ORDER BY m.name, u.name";

    $q = $dbh->prepare($sql);
    $q->execute($params);

    return $q->fetchAll();
}
// Retrieve colleges for the filter menu
function getMajorFilterColleges($dbh) {

    $q = $dbh->query(
        "SELECT c.id, c.name, c.university_id,
                u.name AS university_name
         FROM colleges c
         JOIN universities u ON u.id = c.university_id
         ORDER BY c.name, u.name"
    );

    return $q->fetchAll();
}

// Retrieve available degree levels
function getDegreeLevels($dbh) {

    $q = $dbh->query(
        "SELECT DISTINCT degree_level
         FROM majors
         WHERE degree_level IS NOT NULL
         AND degree_level <> ''
         ORDER BY degree_level"
    );

    return $q->fetchAll(PDO::FETCH_COLUMN);
}
?>
