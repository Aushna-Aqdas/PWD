<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hello, world!</title>
</head>

<body>

    <!-- Multiple file input -->
    <input type="file" id="fileInput" name="complaint_file[]" style="display: none;" multiple accept=".png,.jpeg,.jpg" onchange="validateFile(event , 'fileInput')">
    <label for="fileInput" id="fileLabel">
        <i class="fa fa-paperclip" style="font-size:40px;color:#fff;"></i>
    </label>

    <div id="fileInfo">
        <!-- File list will be displayed here -->
    </div>

    <script>
        function validateFile(event, fileId) {
            const fileInput = document.getElementById(fileId);
            const files = fileInput.files;

            const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const fileType = file.type;

                if (!validTypes.includes(fileType)) {
                    alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                    event.preventDefault();
                    fileInput.value = '';
                    return false;
                }
            }

            return true;
        }
    </script>

    <script>
        const selectedFiles = [];
        const fileInput = document.getElementById('fileInput');
        const fileInfo = document.getElementById('fileInfo');

        fileInput.addEventListener('change', function(e) {
            if (fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    selectedFiles.push(fileInput.files[i]);
                }
                fileInfo.innerHTML = '';
                for (let i = 0; i < selectedFiles.length; i++) {
                    const fileName = selectedFiles[i].name;
                    const fileLink = document.createElement('a');
                    fileLink.href = URL.createObjectURL(selectedFiles[i]);
                    fileLink.download = fileName;
                    fileLink.textContent = `Selected file ${i + 1}: ${fileName}`;
                    // Create a remove button for each file
                    const removeButton = document.createElement('button');
                    removeButton.textContent = 'Remove';
                    removeButton.addEventListener('click', function() {
                        // Remove the selected file and update the file list
                        selectedFiles.splice(i, 1);
                        fileInfo.removeChild(fileLink);
                        fileInfo.removeChild(removeButton);
                        updateFileList();
                    });
                    fileInfo.appendChild(fileLink);
                    fileInfo.appendChild(removeButton);
                }
            }
        });

        function updateFileList() {
            fileInfo.innerHTML = '';
            for (let i = 0; i < selectedFiles.length; i++) {
                const fileName = selectedFiles[i].name;
                const fileLink = document.createElement('a');
                fileLink.href = URL.createObjectURL(selectedFiles[i]);
                fileLink.download = fileName;
                fileLink.textContent = `Selected file ${i + 1}: ${fileName}`;
                const removeButton = document.createElement('button');
                removeButton.textContent = 'Remove';
                removeButton.addEventListener('click', function() {
                    selectedFiles.splice(i, 1);
                    fileInfo.removeChild(fileLink);
                    fileInfo.removeChild(removeButton);
                    updateFileList();
                });
                fileInfo.appendChild(fileLink);
                fileInfo.appendChild(removeButton);
            }
        }
    </script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');
    </script>
    <!-- Optional JavaScript -->
</body>

</html>