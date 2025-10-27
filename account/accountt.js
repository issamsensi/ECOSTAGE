document.addEventListener('DOMContentLoaded', () => {
    const editButton = document.getElementById('edit-button');
    const accountInfo = document.getElementById('account-info');
    const editForm = document.getElementById('edit-form');

    editButton.addEventListener('click', () => {
        accountInfo.style.display = 'none';
        editForm.style.display = 'block';
    });

});
