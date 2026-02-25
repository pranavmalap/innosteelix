console.log('Bank branch script loaded');

document.addEventListener('DOMContentLoaded', function() {
    console.log('Bank branch script loaded');
    
    const bankSelect = document.getElementById('bank_name');
    const branchSelect = document.getElementById('branch_name');
    const ifscInput = document.querySelector('input[name="ifsc_code"]');
    const bankDetailsDisplay = document.getElementById('bankDetailsDisplay');
    const displayBankName = document.getElementById('displayBankName');
    const displayBranchName = document.getElementById('displayBranchName');
    const displayIfscCode = document.getElementById('displayIfscCode');

    console.log('Elements found:', {
        bankSelect: bankSelect ? 'Found' : 'Not found',
        branchSelect: branchSelect ? 'Found' : 'Not found',
        ifscInput: ifscInput ? 'Found' : 'Not found',
        bankDetailsDisplay: bankDetailsDisplay ? 'Found' : 'Not found'
    });

    if (!bankSelect || !branchSelect || !ifscInput) {
        console.error('Required elements not found!');
        return;
    }

    // Load banks on page load
    loadBanks();

    // Event listener for bank selection
    bankSelect.addEventListener('change', function() {
        console.log('Bank change event triggered');
        const bankId = this.value;
        console.log('Bank selected:', bankId);
        if (bankId) {
            loadBranches(bankId);
            updateBankDetails();
        } else {
            branchSelect.innerHTML = '<option value="">Select Branch</option>';
            ifscInput.value = '';
            hideBankDetails();
        }
    });

    // Event listener for branch selection
    branchSelect.addEventListener('change', function() {
        console.log('Branch change event triggered');
        const branchId = this.value;
        console.log('Branch selected:', branchId);
        
        if (branchId) {
            const selectedOption = this.options[this.selectedIndex];
            const ifscCode = selectedOption.getAttribute('data-ifsc');
            console.log('Selected branch IFSC:', ifscCode);
            
            if (ifscCode) {
                ifscInput.value = ifscCode;
                console.log('IFSC input updated to:', ifscCode);
                updateBankDetails();
            } else {
                console.error('No IFSC code found for selected branch');
                hideBankDetails();
            }
        } else {
            ifscInput.value = '';
            hideBankDetails();
        }
    });

    // Event listener for IFSC input
    let ifscTimeout;
    ifscInput.addEventListener('input', function() {
        clearTimeout(ifscTimeout);
        const ifsc = this.value.trim().toUpperCase();
        console.log('IFSC input:', ifsc);
        
        if (ifsc.length === 11) {
            ifscTimeout = setTimeout(() => {
                fetchBranchByIFSC(ifsc);
            }, 500);
        } else {
            hideBankDetails();
        }
    });

    // Function to update bank details display
    function updateBankDetails() {
        const selectedBank = bankSelect.options[bankSelect.selectedIndex];
        const selectedBranch = branchSelect.options[branchSelect.selectedIndex];
        
        if (selectedBank && selectedBank.value && selectedBranch && selectedBranch.value) {
            displayBankName.textContent = selectedBank.text;
            displayBranchName.textContent = selectedBranch.text;
            displayIfscCode.textContent = ifscInput.value;
            bankDetailsDisplay.classList.remove('hidden');
        } else {
            hideBankDetails();
        }
    }

    // Function to hide bank details
    function hideBankDetails() {
        displayBankName.textContent = '-';
        displayBranchName.textContent = '-';
        displayIfscCode.textContent = '-';
        bankDetailsDisplay.classList.add('hidden');
    }

    // Function to load banks
    function loadBanks() {
        console.log('Loading banks...');
        fetch(`${window.location.origin}/samvridhi_dev/api/banks`)
            .then(response => {
                console.log('Banks API response:', response);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(banks => {
                console.log('Banks loaded:', banks);
                bankSelect.innerHTML = '<option value="">Select Bank</option>';
                banks.forEach(bank => {
                    const option = document.createElement('option');
                    option.value = bank.id;
                    option.textContent = bank.name;
                    bankSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading banks:', error);
                alert('Error loading banks. Please try again.');
            });
    }

    // Function to load branches
    function loadBranches(bankId) {
        console.log('Loading branches for bank:', bankId);
        return fetch(`${window.location.origin}/api/branches/${bankId}`)
            .then(response => {
                console.log('Branches API response:', response);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(branches => {
                console.log('Branches loaded:', branches);
                branchSelect.innerHTML = '<option value="">Select Branch</option>';
                
                if (branches && branches.length > 0) {
                    branches.forEach(branch => {
                        const option = document.createElement('option');
                        option.value = branch.id;
                        option.textContent = branch.name;
                        option.setAttribute('data-ifsc', branch.ifsc_code);
                        console.log('Adding branch option:', {
                            id: branch.id,
                            name: branch.name,
                            ifsc: branch.ifsc_code
                        });
                        branchSelect.appendChild(option);
                    });
                } else {
                    console.log('No branches found for this bank');
                }
            })
            .catch(error => {
                console.error('Error loading branches:', error);
                alert('Error loading branches. Please try again.');
            });
    }

    // Function to fetch branch by IFSC
    function fetchBranchByIFSC(ifsc) {
        console.log('Fetching branch for IFSC:', ifsc);
        fetch(`${window.location.origin}/api/branch-by-ifsc/${ifsc}`)
            .then(response => {
                console.log('IFSC API response:', response);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Branch data received:', data);
                if (data.success) {
                    // Set bank
                    bankSelect.value = data.data.bank_id;
                    console.log('Bank set to:', data.data.bank_id);
                    
                    // Load branches for the selected bank
                    loadBranches(data.data.bank_id).then(() => {
                        // Set branch
                        branchSelect.value = data.data.branch_id;
                        console.log('Branch set to:', data.data.branch_id);
                        updateBankDetails();
                    });
                } else {
                    console.log('IFSC code not found');
                    alert('IFSC code not found');
                    hideBankDetails();
                }
            })
            .catch(error => {
                console.error('Error fetching branch:', error);
                alert('Error fetching branch details. Please try again.');
                hideBankDetails();
            });
    }
}); 