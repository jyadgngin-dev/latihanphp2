<html>
<head>
    <title>Input Komentar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="tampilkomentar.php" method="post">
        <h1>BUKU TAMU</h1>
        Komentar dan Saran Anda Sangat Kami Butuhkan.<br>
        Untuk Meningkatkan Kualitas Situs Kami.
        <hr>

        Nama Anda :<input type="text" name="nama" size="25" maxlength="50"><br>

        Email Anda:<input type="text" name="email" size="25" maxlength="50"><br>

        Komentar  :<textarea name="komentar" cols="30" rows="5"></textarea><br>

        <input type="submit" value="Kirim"> 
        <input type="reset" value="Batal">
    </form>
</body>
</html>