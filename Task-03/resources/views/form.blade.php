<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-top: 40px;
            font-size: 28px;
        }

        form {
            width: 360px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="file"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            background-color: #007bff;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .success {
            color: green;
            text-align: center;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .cookie-msg {
            color: #007bff;
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
        }

        /* Responsive */
        @media (max-width: 400px) {
            form {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <h2>Contact Form</h2>

    {{-- Session success message --}}
    @if(Session::has('success'))
        <p class="success">{{ Session::get('success') }}</p>
    @endif

    {{-- Cookie message --}}
    @if($fileUploaded)
        <p class="cookie-msg">✅ You already uploaded a file.</p>
    @endif

    <form method="POST" action="{{ route('form.submit') }}" enctype="multipart/form-data">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Upload File:</label>
        <input type="file" name="file" {{ $fileUploaded ? 'enabled' : '' }}>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
