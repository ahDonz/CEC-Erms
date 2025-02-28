<?php
session_start();

if (!isset($_SESSION['account_email']) || ($_SESSION['role'] !== 'orgs' && $_SESSION['role'] !== 'dept')) {
  header("Location: router.php?page=login");
  exit();
}

$organization_name = $_SESSION['organization_name'];

include './src/controllers/OrgsData.php';

$orgsData = new orgsData($conn, organizationName: $organization_name);
$eventRequests = $orgsData->fetchEventRequests($conn, $organization_name);

$event_id = isset($_GET['id']) ? $_GET['id'] : null;
$selectedEvent = null;

foreach ($eventRequests as $event) {
    if ($event['event_id'] == $event_id) {
        $selectedEvent = $event;
        break;
    }
}

if (!$selectedEvent) {
    echo "<p style='color: red;'>Invalid Event ID or Event Not Found.</p>";
    exit();
}


?>
<style>
    @media print {
    body * {
        visibility: hidden;
    }

    .form-container, .form-container * {
        visibility: visible;
    }

    .form-container {
        position: absolute;
        left: 0;
        top:  -5px;
        width: 100%;
    }
    .equipment {
        display: none !important;
    }
}

</style>

<?php include './public/component/header.php'; ?>
<!-- <pre><?php print_r($selectedEvent); ?></pre> -->

<div class="admin_container">
    <?php include './public/includes/sideBar-orgs.php'; ?>
    <div class="orgs_main">

        <div class="orgs-formRequest">
            <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="form-container">
                    <div class="logo-request">
                        <img src="./public/asset/img/logocec.JPG" alt="CEC Logo">
                    </div>
                    <h5>Event Form</h5>
                    <section>
                        <div class="form-col">
                            <label for="rationale">Rationale:</label>
                            <textarea name="rationale" readonly><?php echo htmlspecialchars($selectedEvent['rationale']); ?></textarea>
                        </div>
                        <div class="form-col">
                            <label>Objectives:</label>
                            <textarea id="objectives" name="objectives" readonly><?php echo htmlspecialchars($selectedEvent['objectives']); ?></textarea>
                        </div>
                        <h4>I. Event Details:</h4>
                        <label for="event_name">A. Event Name:</label>
                        <div class="form-col">
                            <input type="text" id="event_name" name="event_name" value="<?php echo htmlspecialchars($selectedEvent['event_name']); ?>" readonly>
                        </div>
                        <input type="hidden" id="organization_name" name="organization_name" value="<?php echo $_SESSION['organization_name']; ?>">

                        <h3>B. Proposed Date and Time:</h3>
                        <div class="form-col2">
                            <div class="form-row">
                                <label for="start_date">Start Date:</label>
                                <input type="date" id="start_date" name="start_date" value="<?php echo $selectedEvent['start_date']; ?>" readonly>
                            </div>
                            <div class="form-row">
                                <label for="end_date">End Date:</label>
                                <input type="date" id="end_date" name="end_date" value="<?php echo $selectedEvent['end_date']; ?>" readonly>
                            </div>
                        </div>
                        <div class="form-col2">
                            <div class="form-row">
                                <label for="start_time">Start Time:</label>
                                <input type="time" id="start_time" name="start_time" value="<?php echo $selectedEvent['start_time']; ?>" readonly>
                            </div>
                            <div class="form-row">
                                <label for="end_time">End Time:</label>
                                <input type="time" id="end_time" name="end_time" value="<?php echo $selectedEvent['end_time']; ?>" readonly>
                            </div>
                        </div>
                        <h3>C. Location/Venue</h3>
                        <div class="form-col2">
                            <div class="form-row">
                                <label for="building">Building:</label>
                                <input type="text" id="building" name="building" value="<?php echo htmlspecialchars($selectedEvent['building_name']); ?>" readonly>
                            </div>
                            <div class="form-row">
                                <label for="room">Room:</label>
                                <input type="text" id="room" name="room" value="<?php echo htmlspecialchars($selectedEvent['room_number']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-col">
                            <label for="event_description">D. Purpose/Description of the Event:</label>
                            <textarea id="event_description" name="event_description" rows="4" readonly><?php echo htmlspecialchars($selectedEvent['event_description']); ?></textarea>
                        </div>
                        <div class="form-col">
                            <label for="expected_participants">E. Expected Number of Participants:</label>
                            <input type="number" id="expected_participants" name="expected_participants" value="<?php echo htmlspecialchars($selectedEvent['expected_participants']); ?>" readonly>
                        </div>
                        <div class="form-col">
                            <label for="specific_location">F. Specific Room or Area (optional):</label>
                            <input type="text" id="specific_location" name="specific_location" value="<?php echo htmlspecialchars($selectedEvent['specific_location']); ?>" readonly>
                        </div>
                        <div class="form-col equipment">
                            <label for="equipments">Select Equipment</label>
                            <div class="equipment-list">
                                <ul>
                                    <?php if (!empty($selectedEvent['equipments'])): ?>
                                        <?php foreach ($selectedEvent['equipments'] as $index => $equipment): ?>
                                            <li>
                                                <span class="equipment-name"><?= htmlspecialchars($equipment['equipment_name']) ?></span>
                                                <span class="equipment-quantity">Quantity: <?= htmlspecialchars($equipment['requested_quantity']) ?></span>

                                                <input type="hidden" name="equipments[<?= $index ?>][id]" value="<?= htmlspecialchars($equipment['equipment_id']) ?>">
                                                <input type="hidden" name="equipments[<?= $index ?>][quantity]" value="<?= htmlspecialchars($equipment['requested_quantity']) ?>">
                                            </li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="no-equipment">No equipment requested for this event.</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </section>
                    <section>
                        <div class="form-col">
                        <h4>II. Event Program and Activities:</h4>
                            <label for="agenda_file">A. Agenda or Schedule:</label>
                            <?php if (!empty($selectedEvent['agenda_file'])): ?>
                                <p>Uploaded File: 
                                    <a href="public/asset/fileUploads/<?php echo htmlspecialchars($selectedEvent['agenda_file']); ?>" target="_blank">
                                        View File
                                    </a>
                                </p>
                            <?php else: ?>
                                <p>No file uploaded</p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- <div class="form-col">
                        <label for="event_picture">B. Picture of the Event:</label>
                            <?php if (!empty($selectedEvent['event_picture'])): ?>
                                <p>Uploaded Image:</p>
                                <img src="public/asset/fileUploads/<?php echo htmlspecialchars($selectedEvent['event_picture']); ?>" 
                                    alt="Event Picture" style="max-width: 200px; height: auto;">
                            <?php else: ?>
                                <p>No image uploaded</p>
                            <?php endif; ?>
                        </div> -->

                    </section>


                    <section>
                        <h4>III. Safety and Security:</h5>
                        <div class="form-col">
                            <div class="checkbox-group">
                                <div class="group">
                                    
                                    <div class="group-check">
                                        <input type="checkbox" id="cec_task_force" name="safety_check[]" value="CEC Task Force" 
                                        <?php echo strpos($selectedEvent['safety_check'], 'CEC Task Force') !== false ? 'checked disabled' : 'disabled'; ?>>
                                    </div>
                                    <div class="group-name">
                                        <label for="cec_task_force">CEC Task Force</label>
                                    </div>
                                </div>
                                <div class="group">
                                    <div class="group-check">
                                        <input type="checkbox" id="ambulance" name="safety_check[]" value="AMBULANCE" 
                                        <?php echo strpos($selectedEvent['safety_check'], 'AMBULANCE') !== false ? 'checked disabled' : 'disabled'; ?>>
                                    </div>
                                    <div class="group-name">
                                        <label for="ambulance">AMBULANCE</label>
                                    </div>
                                </div>
                                <div class="group">
                                    
                                    <div class="group-check">
                                        <input type="checkbox" id="others" name="safety_check[]" value="Others" disabled>
                                    </div>
                                    <div class="group-name">
                                        <label for="others">Others:</label>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </section>

                    <section>
                        <h4>IV. Additional Comments or Attachments:</h4>
                        <div class="form-col">
                        <label for="additional_files">C. Additional Files:</label>
                        <?php if (!empty($selectedEvent['additional_files'])): ?>
                            <ul>
                                <?php 
                                    $additional_files = json_decode($selectedEvent['additional_files'], true); 
                                    if (is_array($additional_files)) {
                                        foreach ($additional_files as $file): ?>
                                            <li>
                                                <a href="public/asset/fileUploads/<?php echo htmlspecialchars($file); ?>" target="_blank">
                                                    <?php echo htmlspecialchars($file); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; 
                                    } else {
                                        echo "<p>No additional files uploaded</p>";
                                    }
                                ?>
                            </ul>
                        <?php else: ?>
                            <p>No additional files uploaded</p>
                        <?php endif; ?>
                    </div>
                    </section>

                    <div class="title-approval">
                        <h4>Approval Signatures:</h4>
                    </div> 

                    <div class="approval-signature">
                        <div class="assistant">
                            <p> ASSISTANT PRINCIPAL<span>/</span>DEAN</p>
                        </div>
                        <div class="approval-head1">
                            <div class="head1">
                                <h4>MR.GEROLD DE LA PENA</h4>
                                <p>SAS Head</p>
                            </div>
                            <div class="head2">
                                <h4>DR.ARLENE C. OKORA</h4>
                                <p>Academic Head</p>
                            </div>
                        </div>
                        <div class="approval-head2">
                            <div class="head1">
                                <h4>MR.JOHN B. MARA-AT</h4>
                                <p>Senior Liaison Officer</p>
                            </div>
                            <div class="head2">
                                <h4>MR.JOHNNY LEE SY</h4>
                                <p>Assistant Director</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="window.print()">Print</button>
                </div>
            </form>

        </div>

    </div>
</div>
