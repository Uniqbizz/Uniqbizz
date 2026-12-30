<?php

$designationMap = [
    // Business Development Manager
    'business_development_manager' => 'bdm',
    'bdm' => 'bdm',
    '25' => 'bdm',
    // Relational Manager
    'relationship_manager' => 'rm',
    'rm' => 'rm',
    '31' => 'rm',

    // Chief Techno Enterprise
    'chief_techno_enterprise' => 'cte',
    'cte' => 'cte',
    '36' => 'cte',

    // Executive Techno Enterprise
    'executive_techno_enterprise' => 'ete',
    'ete' => 'ete',
    '34' => 'ete',

    // Super Techno Enterprise
    'super_techno_enterprise' => 'ste',
    'ste' => 'ste',
    '35' => 'ste',

    // Techno Enterprise
    'corporate_agency' => 'te',
    'te' => 'te',
    '16' => 'te',

    // Techno Coordinator
    'ca_travelagency' => 'tc',
    'tc' => 'tc',
    '11' => 'tc',

    // Customer
    'customer' => 'customer',
    'ca_customer' => 'customer',
    'cu' => 'customer',
    '10' => 'customer',

    // Institution
    'institution' => 'institution',
    '32' => 'institution',

    // Institution Branch Manager
    'institution_branch_manager' => 'ibr',
    'ibr' => 'ibr',
    '33' => 'ibr'
];


function renderTeamHierarchy(
    $conn,
    $parentId,
    $parentType,
    $hierarchyConfig,
    $level = 0
) {

    global $designationMap;

    if (!isset($hierarchyConfig[$parentType])) {
        return;
    }

    $hasMembers = false;

    foreach ($hierarchyConfig[$parentType] as $config) {

        $table        = $config['table'];
        $idColumn     = $config['id_column'];
        $parentColumn = $config['parent_column'];
        $childType    = $config['type'];
        $title        = $config['title'];

        // Main Query
        $sql = "
            SELECT *
            FROM `$table`
            WHERE `$parentColumn` = ?
            AND status = '1'
        ";

        // Additional Conditions
        if (
            isset($config['conditions']) &&
            is_array($config['conditions'])
        ) {
            foreach ($config['conditions'] as $condition) {
                $sql .= " AND " . $condition;
            }
        }

        $sql .= " ORDER BY `$idColumn` ASC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$parentId]);

        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($members)) {
            continue;
        }

        $hasMembers = true;

        foreach ($members as $member) {

            $memberId = $member[$idColumn];

            /*
            |--------------------------------------------------------------------------
            | IMPORTANT: Calculate designation colour for EACH member
            |--------------------------------------------------------------------------
            */

            $typeKey = strtolower(trim((string)$childType));

            $designationKey = isset($designationMap[$typeKey])
                ? $designationMap[$typeKey]
                : 'default';

            $designationClass = 'team-designation-' . $designationKey;

            /*
            |--------------------------------------------------------------------------
            | Member Details
            |--------------------------------------------------------------------------
            */

            $memberName = getMemberName($member, $childType);

            $memberPhone = getMemberPhone($member);

            $profileImage = getProfileImage(
                $conn,
                $member,
                $childType
            );

            /*
            |--------------------------------------------------------------------------
            | Team Count
            |--------------------------------------------------------------------------
            */

            $teamCount = getTeamCount(
                $conn,
                $memberId,
                $childType,
                $hierarchyConfig
            );

            /*
            |--------------------------------------------------------------------------
            | Package Count
            |--------------------------------------------------------------------------
            */

            $packageCount = getPackageCount(
                $conn,
                $memberId,
                $childType
            );

            /*
            |--------------------------------------------------------------------------
            | Overview Parameters
            |--------------------------------------------------------------------------
            */

            $referenceNo = $member['reference_no'] ?? '';
            $country     = $member['country'] ?? '';
            $state       = $member['state'] ?? '';
            $city        = $member['city'] ?? '';

            /*
            |--------------------------------------------------------------------------
            | Escape Values
            |--------------------------------------------------------------------------
            */

            $safeName = htmlspecialchars(
                $memberName,
                ENT_QUOTES,
                'UTF-8'
            );

            $safePhone = htmlspecialchars(
                $memberPhone,
                ENT_QUOTES,
                'UTF-8'
            );

            $safeImage = htmlspecialchars(
                $profileImage,
                ENT_QUOTES,
                'UTF-8'
            );

            $safeTitle = htmlspecialchars(
                $title,
                ENT_QUOTES,
                'UTF-8'
            );

            /*
            |--------------------------------------------------------------------------
            | Overview JavaScript Arguments
            |--------------------------------------------------------------------------
            */

            $overviewData = [
                $memberId,
                $referenceNo,
                $country,
                $state,
                $city,
                $childType
            ];

            ?>

            <!-- TEAM MEMBER -->

            <button
                type="button"
                class="accordion p-0 team-member-accordion team-level-<?php echo (int)$level; ?>"
            >

                <div class="card team-member-card mb-0 <?php echo htmlspecialchars($designationClass, ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="card-body team-member-card-body">

                        <div class="row align-items-center">

                            <!-- PROFILE -->

                            <div class="col-lg-4 col-md-4 col-sm-12 col-12 py-2">

                                <div class="team-profile-img d-flex align-items-center gap-3">

                                    <div class="team-member-avatar rounded-circle overflow-hidden">

                                        <img
                                            src="<?php echo $safeImage; ?>"
                                            alt=""
                                            class="img-fluid d-block rounded-circle"
                                        >

                                    </div>

                                    <div>

                                        <a href="#" class="d-block text-decoration-none">

                                            <h5 class="team-member-name">
                                                <?php echo $safeName; ?>
                                            </h5>

                                        </a>

                                        <span class="team-member-designation">
                                            <?php echo $safeTitle; ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <!-- TEAM COUNT + PACKAGES -->

                            <div class="col-lg-4 col-md-4 col-sm-12 col-12 py-2">

                                <div class="row text-center">

                                    <div class="col-6 border-end">

                                        <h5 class="team-member-stat mb-1">
                                            <?php echo (int)$teamCount; ?>
                                        </h5>

                                        <p class="team-member-stat-label mb-0">

                                            <?php
                                            echo in_array(
                                                $typeKey,
                                                ['customer', 'ca_customer', 'cu', '10'],
                                                true
                                            )
                                                ? 'Total Referred Customers'
                                                : 'Total Team Members';
                                            ?>

                                        </p>

                                    </div>

                                    <div class="col-6">

                                        <h5 class="team-member-stat mb-1">
                                            <?php echo (int)$packageCount; ?>
                                        </h5>

                                        <p class="team-member-stat-label mb-0">
                                            Total Packages
                                        </p>

                                    </div>

                                </div>

                            </div>

                            <!-- PHONE -->

                            <div class="col-lg-2 col-md-2 col-sm-6 col-6 py-2">

                                <h5 class="mb-1" style="font-size:12px;font-weight:700;">

                                    <i
                                        class="fa fa-phone me-1"
                                        style="color:var(--designation-color);"
                                    ></i>

                                    Phone No

                                </h5>

                                <p class="team-member-phone mb-0">
                                    <?php echo $safePhone; ?>
                                </p>

                            </div>

                            <!-- VIEW PROFILE -->

                            <div class="col-lg-2 col-md-2 col-sm-6 col-6 py-2">

                                <div class="text-center">

                                    
                                    
                                    <a
                                        href="#"
                                        onclick='overviewPage(...<?php echo json_encode(
                                            $overviewData,
                                            JSON_HEX_TAG |
                                            JSON_HEX_APOS |
                                            JSON_HEX_QUOT |
                                            JSON_HEX_AMP
                                        ); ?>); return false;'
                                        class="btn team-member-view-btn"
                                    >
                                        <i class="fa fa-eye me-1"></i>
                                        View Profile
                                    </a>


                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </button>

            <!-- CHILD PANEL -->

            <div class="panel team-member-panel">

                <?php

                // Recursively render children.
                // Each child calculates its own designation colour.

                renderTeamHierarchy(
                    $conn,
                    $memberId,
                    $childType,
                    $hierarchyConfig,
                    $level + 1
                );

                ?>

            </div>

            <?php

        }

    }

    /*
    |--------------------------------------------------------------------------
    | No Members Found
    |--------------------------------------------------------------------------
    */

    if ($hasMembers === false && $level === 0) {

        ?>

        <div class="card">

            <div class="card-body text-center py-4">

                <div class="text-muted">
                    No team members found.
                </div>

            </div>

        </div>

        <?php

    }

}

?>