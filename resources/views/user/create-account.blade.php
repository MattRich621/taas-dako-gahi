<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <style>
        body {
            background-color: #ffd1df;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .container {
            background-color: #ffb6ce;
            width: 600px;
            max-width: 90vw;
            border: 2px solid #555;
            border-radius: 0.5rem;
            box-sizing: border-box;
            padding: 25px;
            position: relative;
        }
        .logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin: 0 auto 15px auto;
            display: block;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #eee;
        }
        h1 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: #000;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-row {
            display: flex;
            gap: 12px;
            margin-bottom: 5px;
        }
        .form-row label {
            flex: 1;
            font-size: 0.9rem;
            color: #000;
            margin-bottom: 3px;
            display: block;
        }
        .form-row input[type="text"],
        .form-row input[type="password"],
        .form-row input[type="date"],
        .form-row input[type="number"] {
            flex: 1;
            padding: 7px;
            font-size: 0.85rem;
            border: 1px solid #555;
            border-radius: 4px;
            box-sizing: border-box;
            background-color: #fff;
        }
        .name-row {
            display: flex;
            gap: 12px;
            margin-bottom: 5px;
        }
        .name-row .form-group {
            flex: 1;
        }
        .name-row .form-group input {
            width: 100%;
            padding: 7px;
            font-size: 0.85rem;
            border: 1px solid #555;
            border-radius: 4px;
            box-sizing: border-box;
            background-color: #fff;
        }
        .gender-row {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 12px;
        }
        .gender-row label {
            margin-right: 10px;
            font-size: 0.9rem;
            color: #000;
        }
        .single-input {
            width: 100%;
            padding: 7px;
            font-size: 0.85rem;
            border: 1px solid #555;
            border-radius: 4px;
            margin-bottom: 12px;
            box-sizing: border-box;
            background-color: #fff;
        }
        .single-label {
            display: block;
            font-size: 0.9rem;
            color: #000;
            margin-bottom: 3px;
        }
        .button-row {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
        }
        .back-btn, .next-btn {
            background-color: #7ed957;
            color: #fff;
            border: 1px solid #555;
            border-radius: 4px;
            padding: 8px 25px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .back-btn:hover, .next-btn:hover {
            background-color: #6cc24a;
        }
        @media (max-width: 650px) {
            .container {
                width: 95vw;
                padding: 20px;
            }
            .form-row, .name-row {
                flex-direction: column;
                gap: 0;
            }
            .logo {
                width: 80px;
                height: 80px;
            }
            h1 {
                font-size: 1.5rem;
            }
            .button-row {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <img src="logo.png" alt="Logo" class="logo">
    <div class="container">
        <h1>Create Account</h1>
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
        @endif
        <form id="createAccountForm" method="POST" action="{{ route('create-account.store') }}" onsubmit="submitForm()">
            @csrf
            <div class="name-row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                    @error('last_name')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Middle Name (optional)</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name') }}">
                    @error('middle_name')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="gender-row">
                <label><input type="radio" name="gender" value="female" {{ old('gender') == 'female' ? 'checked' : '' }} required> Female</label>
                <label><input type="radio" name="gender" value="male" {{ old('gender') == 'male' ? 'checked' : '' }}> Male</label>
                @error('gender')
                    <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Birthday</label>
                    <input type="date" id="birthday" name="birthday" value="{{ old('birthday') }}" required>
                    @error('birthday')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Age</label>
                    <input type="text" id="age" name="age" value="{{ old('age') }}" readonly>
                    @error('age')
                        <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group">
                <label class="single-label">Contact Number</label>
                <input type="text" class="single-input" name="contact_number" value="{{ old('contact_number') }}" required>
                @error('contact_number')
                    <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label class="single-label">Address</label>
                <input type="text" class="single-input" name="address" value="{{ old('address') }}" required>
                @error('address')
                    <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label class="single-label">Password</label>
                <input type="password" class="single-input" name="password" required>
                @error('password')
                    <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label class="single-label">Confirm Password</label>
                <input type="password" class="single-input" name="confirm_password" required>
                @error('confirm_password')
                    <span style="color: red; font-size: 0.8rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="button-row">
                <button type="button" class="back-btn" onclick="goBack()">Back</button>
                <button type="submit" class="next-btn">Next</button>
            </div>
        </form>
    </div>

    <script>
        let formHasData = false;

        // Function to calculate age from birthday
        function calculateAge(birthDate) {
            const today = new Date();
            const birth = new Date(birthDate);
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            
            return age;
        }

        // Add event listener to birthday field
        document.getElementById('birthday').addEventListener('change', function() {
            const birthday = this.value;
            const ageField = document.getElementById('age');
            
            if (birthday) {
                const age = calculateAge(birthday);
                ageField.value = age;
            } else {
                ageField.value = '';
            }
        });

        // Check if form has data
        function checkFormData() {
            const form = document.getElementById('createAccountForm');
            const inputs = form.querySelectorAll('input[type="text"], input[type="password"], input[type="date"]');
            const radios = form.querySelectorAll('input[type="radio"]:checked');
            
            for (let input of inputs) {
                if (input.value.trim() !== '') {
                    return true;
                }
            }
            
            return radios.length > 0;
        }

        // Add event listeners to all form inputs
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('createAccountForm');
            const inputs = form.querySelectorAll('input[type="text"], input[type="password"], input[type="date"]');
            const radios = form.querySelectorAll('input[type="radio"]');
            
            // Monitor text inputs
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    formHasData = checkFormData();
                });
            });
            
            // Monitor radio buttons
            radios.forEach(radio => {
                radio.addEventListener('change', function() {
                    formHasData = checkFormData();
                });
            });
        });

        // Add flag to track intentional navigation
        let isIntentionalNavigation = false;

        // Function to go back to login page with warning
        function goBack() {
            if (formHasData) {
                const confirmed = confirm('You have entered data in the form. Are you sure you want to go back? Your data will be lost.');
                if (confirmed) {
                    isIntentionalNavigation = true;
                    window.location.href = '/';
                }
            } else {
                isIntentionalNavigation = true;
                window.location.href = '/';
            }
        }

        // Function to handle form submission
        function submitForm() {
            isIntentionalNavigation = true;
            return true; // Allow form to submit
        }

        // Warn user when trying to leave the page with data
        window.addEventListener('beforeunload', function(e) {
            if (formHasData && !isIntentionalNavigation) {
                e.preventDefault();
                e.returnValue = 'You have entered data in the form. Are you sure you want to leave?';
                return 'You have entered data in the form. Are you sure you want to leave?';
            }
        });
    </script>
</body>
</html>