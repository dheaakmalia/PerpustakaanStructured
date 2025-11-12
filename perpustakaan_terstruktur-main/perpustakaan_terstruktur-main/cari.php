<?php
function cari($keyword)
{
    // ✅ koneksi (port dalam bentuk angka)
    $link = mysqli_connect("127.0.0.1", "root", "", "perpustakaan", 8111);

    if (!$link) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    $listbuku = []; // ✅ inisialisasi awal

    // amankan input agar tidak rentan SQL injection
    $keyword = mysqli_real_escape_string($link, $keyword);

    $query = "SELECT id, judul FROM buku WHERE judul LIKE '%$keyword%'";
    $result = mysqli_query($link, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $listbuku[] = $row;
        }
    }

    mysqli_close($link);
    return $listbuku;
}

function display($listbuku)
{
    echo "<br><table border=1 style='width:50%'>";
    echo "<tr><th style='width:10%'>ID</th><th style='width:60%'>Judul</th><th></th></tr>";

    if (!empty($listbuku)) {
        foreach ($listbuku as $row) {
            echo "<tr>
                    <td style='text-align: center;'>$row[0]</td>
                    <td>$row[1]</td>
                    <td style='text-align: center;'>
                        <a href='./pinjam/pinjam.php?fitur=add&idbuku=$row[0]&judul=$row[1]'>Pinjam</a>
                    </td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='3' style='text-align:center;'>Tidak ada buku ditemukan</td></tr>";
    }

    echo "</table>";
}
?>

<form method="get">
    <input type="text" name="keyword" />
    <input type="submit" value="CARI" />
</form>
<a href="./pinjam/pinjam.php?fitur=read">Lihat Keranjang</a>
<br>
