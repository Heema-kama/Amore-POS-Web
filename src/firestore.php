<?php

use Google\Cloud\Firestore\FirestoreClient;

function getFirestore() {
    static $firestore = null;
    if ($firestore === null) {
        $serviceAccountPath = realpath(__DIR__ . '/../secrets/serviceaccount.json');

        if ($serviceAccountPath === false || !is_file($serviceAccountPath)) {
            throw new Exception("File serviceaccount.json tidak ditemukan. Path: " . __DIR__ . '/../secrets/serviceaccount.json');
        }

        $kunci = json_decode((string)file_get_contents($serviceAccountPath), true);
        if (!is_array($kunci) || empty($kunci['private_key']) || empty($kunci['client_email'])) {
            throw new Exception("File serviceaccount.json tidak valid atau terpotong. Unduh ulang dari Firebase Console > Project settings > Service accounts.");
        }

        $projectId = trim($_ENV['FIREBASE_PROJECT_ID'] ?? '');
        if ($projectId === '' || $projectId === 'NAMA_PROJECT_ID_KAMU') {
            $projectId = $kunci['project_id'] ?? '';
        }

        if (function_exists('putenv')) {
            putenv("GOOGLE_APPLICATION_CREDENTIALS=" . $serviceAccountPath);
        }

        $firestore = new FirestoreClient([
            'projectId' => $projectId,
            'credentials' => $kunci
        ]);
    }
    return $firestore;
}
?>