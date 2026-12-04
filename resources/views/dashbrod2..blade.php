
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Jurusan PPLG</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f1f4fa;
    color: #12345a;
}


.navbar {
    width: 90%;
    margin: 20px auto 0;
    background: white;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 8px;
}


.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-icon {
    font-size: 27px;
    font-weight: bold;
    color: #06468c;
}

.logo h3 {
    font-size: 15px;
}

.logo p {
    font-size: 10px;
    color: #555;
}


.menu {
    display: flex;
    align-items: center;
    gap: 15px;
}

.menu a {
    text-decoration: none;
    color: #17365d;
    font-size: 12px;
    padding: 8px 13px;
    border-radius: 20px;
}

.menu a:hover,
.menu .active {
    background: #06468c;
    color: white;
}


.search {
    background: #f1f2f5;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 11px;
    color: #999;
}


.container {
    width: 90%;
    min-height: 450px;
    margin: auto;
    background: #f0f3fb;
    padding: 40px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}


.line {
    width: 40px;
    height: 3px;
    background: #06468c;
    margin-bottom: 12px;
}


.content {
    max-width: 550px;
}

.content h3 {
    font-size: 25px;
    margin-bottom: 5px;
}

.content h1 {
    font-size: 43px;
    margin-bottom: 12px;
    color: #12345a;
}


.label {
    display: inline-block;
    background: #c4d1e5;
    padding: 7px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 12px;
}


.content p {
    font-size: 14px;
    line-height: 1.6;
    color: #263c55;
}


.button {
    display: inline-block;
    background: #06468c;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 20px;
    margin-top: 105px;
    font-size: 13px;
    font-weight: bold;
}

.button:hover {
    background: #12345a;
}


.facilities {
    width: 290px;
    background: white;
    padding: 18px;
    border-radius: 12px;
}

.facilities h3 {
    color: #06468c;
    font-size: 15px;
    margin-bottom: 12px;
}

.facility {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f0f1f4;
    padding: 9px;
    border-radius: 8px;
    margin-top: 8px;
    font-size: 12px;
    color: #17365d;
}

.icon {
    font-size: 17px;
}


@media (max-width: 700px) {

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .menu {
        flex-wrap: wrap;
        justify-content: center;
        gap: 5px;
    }

    .container {
        flex-direction: column;
        align-items: flex-start;
        padding: 30px 20px;
    }

    .content h1 {
        font-size: 32px;
    }

    .content h3 {
        font-size: 20px;
    }

    .button {
        margin-top: 30px;
    }

    .facilities {
        width: 100%;
    }

}

</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <div class="logo">
        <div class="logo-icon">&lt;/&gt;</div>

        <div>
            <h3>PPLG</h3>
            <p>SMKN 4 Tasikmalaya</p>
        </div>
    </div>

    <nav class="menu">
        <a href="index.html" class="active">⌂ Dashboard</a>
        <a href="guru.html">♧ Data Guru</a>
        <a href="about.html">ⓘ About</a>
        <div class="search">⌕ Cari Informasi...</div>
        <a href="about.html">☻</a>
    </nav>

</header>

<!-- KONTEN DASHBOARD -->
<main class="container">

    <section class="content">

        <div class="line"></div>

        <h3>Selamat Datang di</h3>

        <h1>Jurusan PPLG</h1>

        <div class="label">
            Pengembangan Perangkat Lunak dan Gim
        </div>

        <p>
            PPLG merupakan jurusan yang mempelajari
            pemrograman, pembuatan aplikasi, pengembangan
            gim, dan teknologi digital.
        </p>

        <a href="guru.html" class="button">
            Kenali Lebih Lanjut →
        </a>

    </section>

    <!-- FASILITAS -->
    <section class="facilities">

        <h3>🧪 Fasilitas Laboratorium</h3>

        <div class="facility">
            <span class="icon">💻</span>
            Laboratorium komputer
        </div>

        <div class="facility">
            <span class="icon">📶</span>
            Akses Internet
        </div>

        <div class="facility">
            <span class="icon">📖</span>
            Perangkat Lunak
        </div>

    </section>

</main>

</body>
</html>
