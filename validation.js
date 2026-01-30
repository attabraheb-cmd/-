function validateImage() {
    var fileInput = document.getElementById('imageInput');
    var filePath = fileInput.value;
    // تحديد الصيغ المسموحة فقط
    var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
    
    if (!allowedExtensions.exec(filePath)) {
        alert('عذراً، يجب رفع صور فقط (JPG, PNG, GIF)');
        fileInput.value = '';
        return false;
    }
    return true;
}