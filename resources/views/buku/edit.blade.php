
<!DOCTYPE html><html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }    .container {
        background: white;
        padding: 30px;
        border-radius: 15px;
        width: 350px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    input {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: 0.3s;
    }

    input:focus {
        border-color: #74ebd5;
        outline: none;
        box-shadow: 0 0 5px #74ebd5;
    }

    button {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border: none;
        border-radius: 8px;
        background: #74ebd5;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #5fd1c5;
    }
</style>

</head>
<body><div class="container">
    <h2>Tambah Buku</h2><form action="{{ route('buku.store') }}" method="POST">
    @csrf

    <input type="text" name="judul" placeholder="Judul">
    <input type="text" name="penulis" placeholder="Penulis">
    <input type="text" name="penerbit" placeholder="Penerbit">
    <input type="number" name="tahun_terbit" placeholder="Tahun">
    <input type="number" name="stok" placeholder="Stok">

    <button type="submit">Simpan</button>
</form>

</div></body>
</html>