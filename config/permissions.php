<?php

/*
|--------------------------------------------------------------------------
| Authorization catalog
|--------------------------------------------------------------------------
|
| Keep these values aligned with the canonical `users.level` values used by
| the seeders. This catalog is the shared source for user administration,
| module middleware, Gates, and Policy role checks.
|
*/

return [
    'levels' => [
        'Admin',
        'Sarpras',
        'Rektor',
        'Kaprodi',
        'Kalab',
        'Keuangan',
        'PJ Pengadaan',
        'Tim Pemeliharaan',
        'Aslab',
        'Dosen',
        'Karyawan',
        'Mahasiswa',
        'Administrasi',
    ],

    // Module permissions enforced by CheckUserLevel through the access-module Gate.
    'roles' => [
        'Admin' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance', 'users', 'requests', 'reports', 'qrCode'],
        'Sarpras' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance', 'users', 'requests', 'reports', 'qrCode'],
        'Rektor' => ['dashboard', 'requests', 'maintenance', 'reports', 'borrowing'],
        'Kaprodi' => ['dashboard', 'requests', 'maintenance', 'reports', 'borrowing'],
        'Kalab' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance', 'reports', 'requests'],
        'Keuangan' => ['dashboard', 'requests', 'reports'],
        'PJ Pengadaan' => ['dashboard', 'requests', 'assets-inv', 'reports'],
        'Tim Pemeliharaan' => ['dashboard', 'maintenance', 'reports'],
        'Aslab' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Dosen' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Karyawan' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Mahasiswa' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Administrasi' => ['dashboard'],
    ],

    // Role grants for model actions that are shared by Policies.
    'abilities' => [
        'assets' => [
            'viewAny' => ['Admin', 'Sarpras', 'Kalab', 'Kaprodi', 'Aslab', 'Keuangan', 'Karyawan', 'Mahasiswa', 'Rektor', 'PJ Pengadaan', 'Tim Pemeliharaan', 'Administrasi', 'Dosen'],
            'scanAll' => ['Admin', 'Sarpras', 'Rektor', 'PJ Pengadaan', 'Keuangan'],
            'scanUnit' => ['Kalab', 'Kaprodi', 'Aslab', 'Dosen', 'Karyawan', 'Mahasiswa', 'Tim Pemeliharaan'],
            'create' => ['Admin', 'Sarpras', 'Kalab', 'Kaprodi', 'Aslab'],
            'manageAll' => ['Admin', 'Sarpras'],
            'manageUnit' => ['Kalab', 'Kaprodi', 'Aslab'],
        ],
        'intangibleAssets' => [
            'manageAll' => ['Admin', 'Sarpras'],
            'viewUnit' => ['Kalab', 'Aslab'],
        ],
        'borrowings' => [
            'manageAll' => ['Admin', 'Sarpras', 'Rektor'],
            'review' => ['Admin', 'Sarpras'],
            'approve' => ['Admin', 'Rektor'],
            'viewUnit' => ['Kalab', 'Aslab'],
            'approveCrossUnit' => ['Admin', 'Kalab', 'Aslab'],
            'operateUnit' => ['Kalab', 'Aslab'],
            'academicSanction' => ['Admin', 'Kaprodi'],
        ],
        'maintenances' => [
            'viewAny' => ['Sarpras', 'Admin', 'Kalab', 'Kaprodi', 'Aslab', 'Tim Pemeliharaan', 'Rektor', 'Karyawan', 'Mahasiswa', 'Dosen', 'PJ Pengadaan', 'Keuangan'],
            'viewAll' => ['Sarpras', 'Admin', 'Tim Pemeliharaan'],
            'viewUnit' => ['Kalab', 'Kaprodi'],
            'create' => ['Sarpras', 'Admin', 'Kalab', 'Kaprodi', 'Aslab', 'Karyawan', 'Mahasiswa', 'Tim Pemeliharaan', 'Dosen'],
            'verifyAll' => ['Sarpras', 'Admin'],
            'verifyUnit' => ['Kalab', 'Kaprodi'],
            'manageAll' => ['Sarpras', 'Admin', 'Tim Pemeliharaan'],
            'manageUnit' => ['Kalab', 'Kaprodi'],
            'delete' => ['Sarpras', 'Admin'],
            'confirmEmergencyAll' => ['Sarpras', 'Admin'],
            'reviewEmergency' => ['Rektor'],
            'manageEmergency' => ['Sarpras', 'Admin', 'Tim Pemeliharaan'],
        ],
        'assetRequests' => [
            'viewAny' => ['Kaprodi', 'Kalab', 'Sarpras', 'Admin', 'PJ Pengadaan', 'Rektor', 'Keuangan'],
            'viewAll' => ['Sarpras', 'Admin', 'PJ Pengadaan', 'Rektor', 'Keuangan'],
            'viewUnit' => ['Kaprodi', 'Kalab'],
            'create' => ['Kaprodi', 'Kalab', 'Sarpras', 'Admin'],
            'manageAll' => ['Sarpras', 'Admin'],
            'verify' => ['PJ Pengadaan', 'Sarpras', 'Admin'],
            'approve' => ['Rektor'],
            'reject' => ['Rektor'],
            'disburse' => ['Keuangan', 'Sarpras', 'Admin'],
            'confirmPhysical' => ['PJ Pengadaan'],
            'receive' => ['Sarpras', 'Admin'],
            'receiveAcrossUnits' => ['Sarpras', 'Admin'],
            'downloadReceiptProof' => ['Sarpras', 'Admin'],
            'completeService' => ['Sarpras', 'Admin'],
            'chooseUnit' => ['Sarpras', 'Admin'],
        ],
        'users' => [
            'manageAll' => ['Admin'],
            'manageOperational' => ['Sarpras'],
            'assignableOperational' => ['Dosen', 'Karyawan', 'Mahasiswa', 'Administrasi'],
        ],
        'procurementOffers' => [
            'view' => ['Admin', 'Sarpras', 'PJ Pengadaan', 'Rektor'],
            'showManagementLink' => ['Admin', 'Sarpras', 'PJ Pengadaan'],
            'create' => ['PJ Pengadaan'],
            'select' => ['Rektor', 'Sarpras', 'Admin'],
        ],
    ],

    // Keep report Gate rules explicit by report type.
    'reports' => [
        'assets' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi', 'PJ Pengadaan'],
        'intangible' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi', 'PJ Pengadaan'],
        'borrowing' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi'],
        'maintenance' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi', 'Tim Pemeliharaan', 'Keuangan'],
        'financial' => ['Admin', 'Sarpras', 'Rektor', 'Keuangan'],
    ],

    'gates' => [
        'manageUsers' => ['Admin', 'Sarpras'],
        'manageIntangibleAssets' => ['Admin', 'Sarpras'],
        'viewActivityLogs' => ['Admin', 'Sarpras'],
        'manageQrCodes' => ['Admin', 'Sarpras'],
        'manageAssetBatches' => ['Admin', 'Sarpras'],
        'filterReportUnits' => ['Admin', 'Sarpras', 'Rektor', 'Keuangan', 'PJ Pengadaan'],
        'viewMaintenanceDetails' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi', 'Tim Pemeliharaan'],
    ],
];
