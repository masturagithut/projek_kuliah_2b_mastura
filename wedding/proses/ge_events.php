<?php
$sql = "SELECT id, title, start FROM tb_event";
$result = $conn->query($sql);

// Menyimpan data ke dalam array
$events = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = array(
            'id' => $row['id'],
            'title' => $row['title'],
            'start' => $row['start']
        );
    }
}

// Mengeluarkan data dalam format JSON
header('Content-Type: application/json');
echo json_encode($events);

// Menutup koneksi
$conn->close();
?>