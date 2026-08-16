function showFileName(uploadedFile) {
	const fileNameElement = document.getElementById('file_name');
	
	if (uploadedFile.files && uploadedFile.files.length > 0) {
		
		fileNameElement.textContent = uploadedFile.files[0].name;
		fileNameElement.style.color = '#808080';
	}
	else {
		fileNameElement.textContent = 'no file uploaded yet';
	}
}
