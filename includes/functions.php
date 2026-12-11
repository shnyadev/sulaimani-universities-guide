<?php
// for the list page, includes basic information only

function getUniversityBasic($dbh) {
    $q = $dbh->prepare("SELECT id, name, type, image FROM universities ORDER BY name");
    $q->execute();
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
                m.study_language, m.description,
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
?>