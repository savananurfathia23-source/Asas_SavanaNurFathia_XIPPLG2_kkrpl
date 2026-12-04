<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Guru PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #edf2fa;
    color: #14264c;
}

/* NAVBAR */
.navbar {
    width: 100%;
    background: white;
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-icon {
    font-size: 30px;
    color: #164c9e;
    font-weight: bold;
}

.logo h2 {
    font-size: 20px;
}

.logo p {
    font-size: 11px;
    margin-top: 3px;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-menu a {
    text-decoration: none;
    color: #17284c;
    padding: 10px 15px;
    font-size: 13px;
    border-radius: 20px;
}

.nav-menu a.active,
.nav-menu a:hover {
    background: #174b9e;
    color: white;
}

.search {
    padding: 10px 15px;
    border: 1px solid #dce3ef;
    border-radius: 20px;
    background: #f5f7fc;
    outline: none;
    width: 150px;
}

/* KONTEN UTAMA */
.container {
    max-width: 1100px;
    margin: 25px auto;
    padding: 20px;
}

/* JUDUL */
.heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.heading-icon {
    width: 55px;
    height: 55px;
    background: #2055ae;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 25px;
}

.heading h1 {
    font-size: 27px;
    margin-bottom: 5px;
}

.heading p {
    font-size: 14px;
    color: #263b61;
}

/* KARTU TABEL */
.table-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(25,60,120,0.07);
}

/* TABEL */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
    min-width: 450px;
}

thead {
    background: #174387;
    color: white;
}

th {
    padding: 14px 10px;
    font-size: 15px;
    border: 1px solid #d8e0ed;
}

th:first-child {
    border-radius: 10px 0 0 0;
}

th:last-child {
    border-radius: 0 10px 0 0;
}

td {
    padding: 13px 10px;
    font-size: 14px;
    border: 1px solid #dce2eb;
}

tbody tr:nth-child(even) {
    background: #edf2fc;
}

tbody tr:hover {
    background: #dce8ff;
}

/* NOMOR HALAMAN */
.pagination {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 25px;
}

.pagination button {
    width: 35px;
    height: 35px;
    border: 1px solid #dce3ef;
    background: white;
    border-radius: 9px;
    font-size: 15px;
    cursor: pointer;
}

.pagination .active {
    background: #174b9e;
    color: white;
    border: none;
}

/* RESPONSIVE HP */
@media (max-width: 650px) {

    .navbar {
        padding: 12px;
        justify-content: space-between;
    }

    .logo h2 {
        font-size: 17px;
    }

    .nav-menu {
        width: 100%;
        justify-content: space-between;
        gap: 3px;
    }

    .nav-menu a {
        font-size: 11px;
        padding: 9px 10px;
    }

    .search {
        width: 100%;
    }

    .container {
        padding: 15px;
        margin: 15px auto;
    }

    .heading h1 {
        font-size: 23px;
    }

    .heading p {
        font-size: 12px;
    }

    .table-card {
        padding: 15px;
    }

    th, td {
        padding: 12px 8px;
        font-size: 12px;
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
            <h2>PPLG</h2>
            <p>SMKN 4 Tasikmalaya</p>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="#">⌂ Dashboard</a>
        <a href="#" class="active">♟ Data Guru</a>
        <a href="#">ⓘ About</a>
    </nav>

    <input
        type="text"
        class="search"
        placeholder="Cari informasi..."
    >

</header>


<!-- KONTEN DATA GURU -->
<main class="container">

    <div class="heading">

        <div class="heading-icon">
            ♟
        </div>

        <div>
            <h1>Data Guru</h1>
            <p>Daftar guru pengajar di jurusan PPLG</p>
        </div>

    </div>


    <!-- TABEL GURU -->
    <div class="table-card">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>Nama Guru 1</td>
                        <td>Pemrograman Web</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Nama Guru 2</td>
                        <td>Basis Data</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Nama Guru 3</td>
                        <td>Pemrograman Mobile</td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Nama Guru 4</td>
                        <td>Algoritma</td>
                    </tr>

                    <tr>
                        <td>5</td>
                        <td>Nama Guru 5</td>
                        <td>UI/UX</td>
                    </tr>

                </tbody>

            </table>

        </div>


        <div class="pagination">

            <button>&lt;</button>

            <button class="active">1</button>

            <button>&gt;</button>

        </div>

    </div>

</main>

</body>
</html><?php /**PATH C:\laragon\www\laravel-savana\resources\views/dashboard1.blade.php ENDPATH**/ ?>