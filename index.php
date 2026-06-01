
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afya Bora Hospital</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f7;
        }

        /* HEADER */
        header{
            background:#2c3e50;
            color:white;
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-weight:bold;
        }

        /* HERO SECTION */
        .hero{
            background:linear-gradient(to right,#2c3e50,#4ca1af);
            color:white;
            text-align:center;
            padding:60px 20px;
        }

        .hero h1{
            font-size:40px;
        }

        /* SERVICES */
        .services{
            padding:40px 20px;
            text-align:center;
        }

        .service-box{
            display:flex;
            justify-content:center;
            gap:20px;
            margin-top:20px;
        }

        .card{
            background:white;
            padding:20px;
            width:200px;
            border-radius:8px;
            box-shadow:0 5px 10px rgba(0,0,0,0.1);
        }

        /* DOCTORS */
        .doctors{
            background:#e8f6f8;
            padding:40px 20px;
            text-align:center;
        }

        /* FORM SECTION */
        .appointment{
            padding:40px 20px;
            display:flex;
            justify-content:center;
        }

        .container{
            background: #fff;
            width: 420px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        h2{
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        label{
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input, select, textarea{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .radio-group{
            display: flex;
            gap: 15px;
            margin-top: 5px;
        }

        .btn{
            margin-top: 15px;
            background: #4ca1af;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        footer{
            background:#2c3e50;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:30px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>
    <h2>Afya Bora Hospital</h2>
    <nav>
        <a href="#">Nyumbani</a>
        <a href="#">Huduma</a>
        <a href="#">Madaktari</a>
        <a href="#">Miadi</a>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <h1>Karibu Afya Bora Hospital</h1>
    <p>Tunatoa huduma bora za afya kwa kutumia teknolojia ya kisasa</p>
</section>

<!-- SERVICES -->
<section class="services">
    <h2>Huduma Zetu</h2>
    <div class="service-box">
        <div class="card">General Checkup</div>
        <div class="card">Dental Clinic</div>
        <div class="card">Maternity Care</div>
        <div class="card">Laboratory</div>
    </div>
</section>

<!-- DOCTORS -->
<section class="doctors">
    <h2>Madaktari Wetu</h2>
    <p>Dkt. John | Dkt. Amina | Dkt. Peter</p>
</section>

<!-- APPOINTMENT FORM -->
<section class="appointment">
<div class="container">
    <h2>Hospital Service Form</h2>

    <form>
        <label>Jina Kamili la Mgonjwa</label>
        <input type="text" placeholder="Andika jina kamili" required>

        <label>Jinsia</label>
        <div class="radio-group">
            <label><input type="radio" name="gender"> Mwanaume</label>
            <label><input type="radio" name="gender"> Mwanamke</label>
        </div>

        <label>Umri</label>
        <input type="number" required>

        <label>Namba ya Simu</label>
        <input type="tel" required>

        <label>Huduma Unayohitaji</label>
        <select required>
            <option>General Checkup</option>
            <option>Dental Services</option>
            <option>Maternity Services</option>
            <option>Laboratory Test</option>
        </select>

        <label>Tarehe ya Miadi</label>
        <input type="date" required>

        <button class="btn" type="submit">Tuma Maombi</button>
    </form>
</div>
</section>

<footer>
    © 2026 Afya Bora Hospital. Huduma bora kwa wote.
</footer>

</body>
</html>