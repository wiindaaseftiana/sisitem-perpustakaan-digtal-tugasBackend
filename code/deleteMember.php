<?php 
require "../../koneksi.php"; 

// Cek apakah fungsi deleteMember ada
if (!function_exists('deleteMember')) {
    function deleteMember($id) {
        global $conn;
        $id = mysqli_real_escape_string($conn, $id);
        $query = "DELETE FROM user WHERE id_user = '$id'";
        return mysqli_query($conn, $query);
    }
}

if (isset($_GET["id"])) {
    $idMember = $_GET["id"];
    
    if (deleteMember($idMember)) {
        echo "<script>
        alert('Member berhasil dihapus!');
        document.location.href = 'member.php';
        </script>";
    } else {
        echo "<script>
        alert('Member gagal dihapus!');
        document.location.href = 'member.php';
        </script>";
    }
} else {
    echo "<script>
    alert('ID member tidak ditemukan!');
    document.location.href = 'member.php';
    </script>";
}
?>
