<!DOCTYPE html>
<html>
<head>
    <title>Test Upload</title>
</head>
<body>
    <h2>Test Upload Foto</h2>
    <form method="POST" action="/test-upload" enctype="multipart/form-data">
        @csrf
        <input type="file" name="foto" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
