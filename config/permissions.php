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
        'Aslab' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Dosen' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Karyawan' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Mahasiswa' => ['dashboard', 'assets-inv', 'borrowing', 'maintenance'],
        'Administrasi' => ['dashboard'],
    ],

    // Role grants for model actions that are shared by Policies.
    'abilities' => [
        'assets' => [
            'viewAny' => ['Admin', 'Sarpras', 'Kalab', 'Kaprodi', 'Aslab', 'Keuangan', 'Karyawan', 'Mahasiswa', 'Rektor', 'Administrasi', 'Dosen'],
            'scanAll' => ['Admin', 'Sarpras', 'Rektor', 'Keuangan'],
            'scanUnit' => ['Kalab', 'Kaprodi', 'Aslab', 'Dosen', 'Karyawan', 'Mahasiswa'],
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
            'viewAny' => ['Sarpras', 'Admin', 'Kalab', 'Kaprodi', 'Aslab', 'Rektor', 'Karyawan', 'Mahasiswa', 'Dosen', 'Keuangan'],
            'viewAll' => ['Sarpras', 'Admin'],
            'viewUnit' => ['Kalab', 'Kaprodi'],
            'create' => ['Sarpras', 'Admin', 'Kalab', 'Kaprodi', 'Aslab', 'Karyawan', 'Mahasiswa', 'Dosen'],
            'verifyAll' => ['Sarpras', 'Admin'],
            'verifyUnit' => ['Kalab', 'Kaprodi'],
            'manageAll' => ['Sarpras', 'Admin'],
            'manageUnit' => ['Kalab', 'Kaprodi'],
            'delete' => ['Sarpras', 'Admin'],
            'confirmEmergencyAll' => ['Sarpras', 'Admin'],
            'reviewEmergency' => ['Rektor'],
            'manageEmergency' => ['Sarpras', 'Admin'],
        ],
        'assetRequests' => [
            'viewAny' => ['Kaprodi', 'Kalab', 'Sarpras', 'Admin', 'Rektor', 'Keuangan'],
            'viewAll' => ['Sarpras', 'Admin', 'Rektor', 'Keuangan'],
            'viewUnit' => ['Kaprodi', 'Kalab'],
            'create' => ['Kaprodi', 'Kalab', 'Sarpras', 'Admin'],
            'manageAll' => ['Sarpras', 'Admin'],
            'verify' => ['Sarpras', 'Admin'],
            'approve' => ['Rektor'],
            'reject' => ['Rektor'],
            'disburse' => ['Keuangan', 'Sarpras', 'Admin'],
            'confirmPhysical' => ['Sarpras', 'Admin'],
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
            'view' => ['Admin', 'Sarpras', 'Rektor'],
            'showManagementLink' => ['Admin', 'Sarpras'],
            'create' => ['Sarpras', 'Admin'],
            'select' => ['Rektor', 'Sarpras', 'Admin'],
        ],
    ],

    // Keep report Gate rules explicit by report type.
    'reports' => [
        'assets' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi'],
        'intangible' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi'],
        'borrowing' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi'],
        'maintenance' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi', 'Keuangan'],
        'financial' => ['Admin', 'Sarpras', 'Rektor', 'Keuangan'],
    ],

    'gates' => [
        'manageUsers' => ['Admin', 'Sarpras'],
        'manageIntangibleAssets' => ['Admin', 'Sarpras'],
        'viewActivityLogs' => ['Admin', 'Sarpras'],
        'manageQrCodes' => ['Admin', 'Sarpras'],
        'manageAssetBatches' => ['Admin', 'Sarpras'],
        'filterReportUnits' => ['Admin', 'Sarpras', 'Rektor', 'Keuangan'],
        'viewMaintenanceDetails' => ['Admin', 'Sarpras', 'Rektor', 'Kalab', 'Kaprodi'],
    ],
];
