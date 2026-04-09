<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            width: 100%;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header-icon {
            width: 90px;
            height: 90px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .header-icon i {
            font-size: 40px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 15px;
            opacity: 0.9;
            font-weight: 300;
        }

        .form-container {
            padding: 40px 50px;
        }

        .form-section {
            margin-bottom: 35px;
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }

        .form-section:nth-child(1) { animation-delay: 0.1s; }
        .form-section:nth-child(2) { animation-delay: 0.2s; }
        .form-section:nth-child(3) { animation-delay: 0.3s; }
        .form-section:nth-child(4) { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #667eea;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, #667eea, transparent);
        }

        .section-title i {
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px 0;
            vertical-align: top;
        }

        td:first-child {
            width: 35%;
            padding-top: 16px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        label i {
            color: #667eea;
            width: 18px;
            text-align: center;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e8ecf1;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #f8fafc;
            color: #1a202c;
        }

        input::placeholder,
        textarea::placeholder {
            color: #a0aec0;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }

        .small {
            width: 32%;
            margin-right: 2%;
        }

        .small:last-of-type {
            margin-right: 0;
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group,
        .checkbox-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            padding-top: 8px;
        }

        .radio-group label,
        .checkbox-group label {
            padding: 12px 20px;
            border: 2px solid #e8ecf1;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 13px;
            cursor: pointer;
            background: #f8fafc;
        }

        .radio-group label:hover,
        .checkbox-group label:hover {
            border-color: #667eea;
            background: #f0eeff;
        }

        .radio-group label:has(input:checked),
        .checkbox-group label:has(input:checked) {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .radio-group input,
        .checkbox-group input {
            display: none;
        }

        .qualification-table {
            margin-top: 15px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e8ecf1;
        }

        .qualification-table table {
            margin: 0;
        }

        .qualification-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .qualification-table td {
            padding: 8px;
            border-bottom: 1px solid #e8ecf1;
        }

        .qualification-table td:first-child {
            padding-top: 8px;
            width: auto;
            text-align: center;
            font-weight: 600;
            color: #667eea;
        }

        .qualification-table input {
            padding: 10px 12px;
            border-radius: 8px;
        }

        .qualification-table tr:last-child td {
            border-bottom: none;
        }

        .btn-group {
            text-align: center;
            margin-top: 40px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 16px 50px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.35);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            border-color: #cbd5e1;
            transform: translateY(-3px);
        }

        .nav-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #e8ecf1;
        }

        .nav-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav-link a:hover {
            background: #f8f6ff;
            color: #764ba2;
            gap: 12px;
        }

        .nav-link a i {
            transition: transform 0.3s ease;
        }

        .nav-link a:hover i {
            transform: translateX(5px);
        }

        @media (max-width: 768px) {
            .container {
                border-radius: 16px;
            }

            .header {
                padding: 35px 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .header-icon {
                width: 70px;
                height: 70px;
            }

            .header-icon i {
                font-size: 30px;
            }

            .form-container {
                padding: 30px 20px;
            }

            td:first-child {
                width: 100%;
                padding-top: 5px;
                padding-bottom: 5px;
            }

            td {
                display: block;
                padding: 5px 0;
            }

            .small {
                width: 100%;
                margin-right: 0;
                margin-bottom: 10px;
            }

            .radio-group,
            .checkbox-group {
                flex-direction: column;
                gap: 8px;
            }

            .radio-group label,
            .checkbox-group label {
                width: 100%;
                justify-content: center;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .qualification-table {
                overflow-x: auto;
            }

            .qualification-table table {
                min-width: 500px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h1>STUDENT REGISTRATION</h1>
            <p>Fill in the details below to register a new student</p>
        </div>
    </div>

    <div class="form-container">
        <form action="insert.php" method="POST">
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-user"></i> Personal Information
                </div>
                <table>
                    <tr>
                        <td><label><i class="fas fa-user"></i> FIRST NAME</label></td>
                        <td><input type="text" name="first_name" placeholder="Enter first name" required></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-user"></i> LAST NAME</label></td>
                        <td><input type="text" name="last_name" placeholder="Enter last name" required></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-calendar-alt"></i> DATE OF BIRTH</label></td>
                        <td>
                            <select name="day" id="day" class="small" required></select>
                            <select name="month" id="month" class="small" required></select>
                            <select name="year" id="year" class="small" required></select>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-address-card"></i> Contact Details
                </div>
                <table>
                    <tr>
                        <td><label><i class="fas fa-envelope"></i> EMAIL ID</label></td>
                        <td><input type="email" name="email" placeholder="Enter email address" required></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-phone-alt"></i> MOBILE NUMBER</label></td>
                        <td><input type="tel" name="mobile" placeholder="Enter mobile number"></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-venus-mars"></i> GENDER</label></td>
                        <td>
                            <div class="radio-group">
                                <label><input type="radio" name="gender" value="Male" required><span>Male</span></label>
                                <label><input type="radio" name="gender" value="Female"><span>Female</span></label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-map-marker-alt"></i> ADDRESS</label></td>
                        <td><textarea name="address" placeholder="Enter full address"></textarea></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-city"></i> CITY</label></td>
                        <td><input type="text" name="city" placeholder="Enter city"></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-mail-bulk"></i> PIN CODE</label></td>
                        <td><input type="text" name="pin" placeholder="Enter pin code"></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-flag"></i> STATE</label></td>
                        <td><input type="text" name="state" placeholder="Enter state"></td>
                    </tr>
                    <tr>
                        <td><label><i class="fas fa-globe"></i> COUNTRY</label></td>
                        <td><select name="country" id="country" required></select></td>
                    </tr>
                </table>
            </div>

            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-graduation-cap"></i> Qualification
                </div>
                <div class="qualification-table">
                    <table>
                        <tr>
                            <th>Sl.No</th>
                            <th>Examination</th>
                            <th>Board / University</th>
                            <th>Percentage</th>
                            <th>Year</th>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>Class X</td>
                            <td><input type="text" name="board_x" placeholder="Board"></td>
                            <td><input type="text" name="percent_x" placeholder="%"></td>
                            <td><input type="text" name="year_x" placeholder="Year"></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Class XII</td>
                            <td><input type="text" name="board_xii" placeholder="Board"></td>
                            <td><input type="text" name="percent_xii" placeholder="%"></td>
                            <td><input type="text" name="year_xii" placeholder="Year"></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Graduation</td>
                            <td><input type="text" name="board_grad" placeholder="University"></td>
                            <td><input type="text" name="percent_grad" placeholder="%"></td>
                            <td><input type="text" name="year_grad" placeholder="Year"></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Masters</td>
                            <td><input type="text" name="board_mast" placeholder="University"></td>
                            <td><input type="text" name="percent_mast" placeholder="%"></td>
                            <td><input type="text" name="year_mast" placeholder="Year"></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-book-open"></i> Course Selection
                </div>
                <table>
                    <tr>
                        <td><label><i class="fas fa-book"></i> COURSES</label></td>
                        <td>
                            <div class="radio-group">
                                <label><input type="radio" name="course" value="BCA" required><span>BCA</span></label>
                                <label><input type="radio" name="course" value="B.Com"><span>B.Com</span></label>
                                <label><input type="radio" name="course" value="B.Sc"><span>B.Sc</span></label>
                                <label><input type="radio" name="course" value="B.A"><span>B.A</span></label>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit
                </button>
                <button type="reset" class="btn btn-reset">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>
        </form>

        <div class="nav-link">
            <a href="view.php">
                View All Students <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<script>
    const daySelect = document.getElementById("day");
    for (let i = 1; i <= 31; i++) {
        daySelect.innerHTML += `<option value="${i}">${i}</option>`;
    }

    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const monthSelect = document.getElementById("month");
    months.forEach((m, i) => {
        monthSelect.innerHTML += `<option value="${i + 1}">${m}</option>`;
    });

    const yearSelect = document.getElementById("year");
    const currentYear = new Date().getFullYear();
    for (let i = 1980; i <= currentYear; i++) {
        yearSelect.innerHTML += `<option value="${i}">${i}</option>`;
    }

    const countries = ["India", "USA", "UK", "Canada", "Australia", "Rwanda", "Kenya", "Uganda", "Tanzania"];
    const countrySelect = document.getElementById("country");
    countries.forEach(c => {
        countrySelect.innerHTML += `<option value="${c}">${c}</option>`;
    });
</script>

</body>
</html>
