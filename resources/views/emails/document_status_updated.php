<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Document Status Has Been Updated</title>
</head>
<body>
    <p>Hi, {{ $full_name }}</p>
    
    <p>Your {{ $documentType }} application (Ref #: {{ $reference_number }}) status has been updated to <strong>{{ $status }}</strong>.</p>

    <p>Thank you,<br>
    Barangay Office</p>
</body>
</html>