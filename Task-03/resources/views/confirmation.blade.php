<!DOCTYPE html>
<html>
<head>
    <title>Confirmation Page</title>
    <style>
        body { font-family: Arial; margin: 20px; text-align: center; }
        .data-box { border: 1px solid #ccc; padding: 20px; display: inline-block; margin-top: 20px; }
        img { max-width: 200px; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Form Submitted Successfully ✅</h2>

    <div class="data-box">
        <p><strong>Name:</strong> {{ $formData['name'] ?? '' }}</p>
        <p><strong>Email:</strong> {{ $formData['email'] ?? '' }}</p>

        
        @if(!empty($formData['file']))
            <p><strong>Uploaded File:</strong></p>
            
            @php
                $extension = pathinfo($formData['file'], PATHINFO_EXTENSION);
            @endphp

            
            @if(in_array(strtolower($extension), ['jpg','jpeg','png']))
                <img src="{{ asset('storage/uploads/'.$formData['file']) }}" alt="Uploaded Image">
            @elseif(strtolower($extension) === 'pdf')
                <iframe src="{{ asset('storage/uploads/'.$formData['file']) }}" width="400" height="300"></iframe>
            @else
                <a href="{{ asset('storage/uploads/'.$formData['file']) }}" target="_blank">
                    Download File
                </a>
            @endif
        @endif
    </div>
</body>
</html>
