
    function togglePositionForm() {
        const form = document.getElementById('position-form');
        const overlay = document.getElementById('overlay');
        
       
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            overlay.style.display = 'block';  // Show the overlay
        } else {
            form.style.display = 'none';
            overlay.style.display = 'none'; 
        }
    }

    document.querySelectorAll('.editBtn').forEach((editButton) => {
        editButton.addEventListener('click', () => {
            // Select all position items
            document.querySelectorAll('.position-item').forEach((item) => {
                // Find the hidden buttons in the current item
                const hiddenButtons = item.querySelector('.hidden-buttons');
                // Toggle their display
                if (hiddenButtons) {
                    hiddenButtons.style.display = hiddenButtons.style.display === 'none' || hiddenButtons.style.display === '' 
                        ? 'block' 
                        : 'none';
                }
            });
        });
      });// Function to open the modal with a message
    function openModal(message) {
        document.getElementById('modal-message').textContent = message;
        document.getElementById('deleteModal').style.display = 'block';
    
        // Automatically close the modal after 3 seconds
        setTimeout(function() {
            closeModal();
        }, 3000);  // 3000 milliseconds = 3 seconds
    }
    
    // Function to close the modal
    function closeModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
    
    document.querySelectorAll('.delete-hidden').forEach(button => {
        button.addEventListener('click', function() {
            const positionId = this.getAttribute('data-id');
            
            if (confirm("Are you sure you want to delete this position?")) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        // Show the success modal
                        openModal('Position deleted successfully.');
                        // Optionally, remove the item from the DOM
                        button.closest('.position-item').remove();
                    } else {
                        // Show the error modal
                        openModal('Error deleting position.');
                    }
                };
                xhr.send('position_id=' + positionId);
            }
        });
    });
    

   
function switchTab(tab) {
    const tabId = tab.getAttribute('data-tab');
    
    // Remove 'active' class from all tabs and panes
    document.querySelectorAll('.unique-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.unique-tab-pane').forEach(pane => pane.classList.remove('active'));
    
    // Add 'active' class to the clicked tab and corresponding tab pane
    tab.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

function fetchMembers(orgsName) {
    fetch('router.php?page=orgsList', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `organization_name=${encodeURIComponent(orgsName)}`
    })
    .then(response => response.json()) // Attempt to parse the response as JSON
    .then(members => {
        if (members.error) {
            console.error('Error fetching members:', members.error);
        } else {
            const tbody = document.querySelector('#members-list');
            tbody.innerHTML = ''; // Clear existing rows

            members.forEach((member, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${member.name}</td>
                    <td>${member.position}</td>
                    <td>${member.email}</td>
                    <td>${member.phone_number}</td>
                `;
                tbody.appendChild(row);
            });
        }
    })
    .catch(error => console.error('Error fetching members:', error));
}

// Function to handle organization click and update display
function handleOrganizationClick() {
    const orgsName = this.getAttribute('orgsName-data');
    const orgsCoordinator = this.getAttribute('orgsCoodinator-data');
    const orgsDetails = this.getAttribute('orgsDetals-data');
    const orgsImg = this.getAttribute('orgsImg-data');

    document.getElementById('org-img').setAttribute('src', orgsImg);
    document.getElementById('org-title').textContent = orgsName;
    document.getElementById('org-coordinator').textContent = 'Coordinator: ' + orgsCoordinator;
    document.getElementById('org-details').textContent = 'Details: ' + orgsDetails;

    // Fetch members for this organization
    fetchMembers(orgsName);
}

// Initialize tab switching functionality
function initializeTabs() {
    const tabs = document.querySelectorAll('.unique-tab-btn');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => switchTab(tab));
    });
}

// Initialize organization list functionality
function initializeOrganizationClicks() {
    const orgsDisplay = document.querySelectorAll('.list');
    orgsDisplay.forEach(list => {
        list.addEventListener('click', handleOrganizationClick);
    });
}

// Run the initialization functions
initializeTabs();
initializeOrganizationClicks();


const editProfile = document.querySelector('.editProfile');
     const orgsDetails = document.querySelector('.mvg');
     const button = document.querySelector('.orgsDetails');
     
    const profileDisplay = document.querySelector('.orgs_profileDisplay');

    editProfile.addEventListener('click', () => {
        if (orgsDetails) {
            orgsDetails.style.display='none'; 
            profileDisplay.style.display = 'flex';
        
        }
    });
    button.addEventListener('click', () => {
    orgsDetails.style.display = 'block'; 
    profileDisplay.style.display = 'none'; 
});
