<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h3>Edit Position</h3>
        <form id="editPositionForm" action="" method="POST">
            <input type="hidden" id="position_id" name="position_id">
            <label for="position_name">Position Name:</label>
            <input type="text" id="position_name" name="position_name" required>
            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>

<div class="modal" id="deleteModal">
    <div class="modal-content">
        <p id="modal-message"></p>
        <button id="okayButton" onclick="closeModalPosition()">Okay</button>
    </div>
</div>