<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Calendar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 15px;
        }

        .navbar-nav .nav-item .nav-link.active {
            background-color: #808080;
            color: rgb(128, 128, 128);
        }

        .calendar {
            max-width: 700px;
            max-height: 950px; 
            margin: 10 auto;
            margin-top: 20px;
            background-image: url('assets/img/o.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body>

<div class="header">
    <h6>Event Calendar</h1>
</div>

<div class="col-lg-1">
    <nav class="navbar navbar-expand-lg bg-body-secondary rounded border mt-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="width: 100px">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </nav>
</div>

<div class="calendar">
    <div id="calendar"></div>
</div>

<!-- Modal untuk menambahkan acara -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEventModalLabel">Tambah Acara</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="eventForm">
                    <div class="mb-3">
                        <label for="eventTitle" class="form-label">Judul Acara</label>
                        <input type="text" class="form-control" id="eventTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="eventDate" class="form-label">Tanggal Acara</label>
                        <input type="datetime-local" class="form-control" id="eventDate" required>
                    </div>
                    <button type="submit" class="btn btn-secondary">Tambahkan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk mengedit acara -->
<div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEventModalLabel">Edit Acara</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editEventForm">
                    <input type="hidden" id="editEventId">
                    <div class="mb-3">
                        <label for="editEventTitle" class="form-label">Judul Acara</label>
                        <input type="text" class="form-control" id="editEventTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEventDate" class="form-label">Tanggal Acara</label>
                        <input type="datetime-local" class="form-control" id="editEventDate" required>
                    </div>
                    <button type="submit" class="btn btn-secondary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk menghapus acara -->
<div class="modal fade" id="deleteEventModal" tabindex="-1" aria-labelledby="deleteEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteEventModalLabel">Hapus Acara</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus acara ini?</p>
                <button class="btn btn-danger" id="deleteEventBtn">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script>
    $(document).ready(function () {
        // Inisialisasi kalendar
        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            events: 'get_events.php', // URL untuk mengambil data dari database
            eventRender: function (event, element) {
                element.attr('title', event.title);
                // Tombol Edit
                element.append('<span class="fc-edit-button">Edit</span>');
                element.find('.fc-edit-button').click(function () {
                    editEvent(event);
                });
                // Tombol Hapus
                element.append('<span class="fc-delete-button">Hapus</span>');
                element.find('.fc-delete-button').click(function () {
                    deleteEvent(event);
                });
            },
            dayClick: function(date, jsEvent, view) {
                $('#addEventModal').modal('show');
                $('#eventDate').val(moment(date).format('YYYY-MM-DDTHH:mm'));
            }
        });

        // Menangani penambahan acara
        $('#eventForm').submit(function (e) {
            e.preventDefault();
            $.ajax({
                url: 'add_event.php',
                type: 'POST',
                data: {
                    title: $('#eventTitle').val(),
                    start: $('#eventDate').val()
                },
                success: function () {
                    $('#calendar').fullCalendar('refetchEvents');
                    $('#addEventModal').modal('hide');
                }
            });
        });

        // Menangani pengeditan acara
        $('#editEventForm').submit(function (e) {
            e.preventDefault();
            $.ajax({
                url: 'edit_event.php',
                type: 'POST',
                data: {
                    id: $('#editEventId').val(),
                    title: $('#editEventTitle').val(),
                    start: $('#editEventDate').val()
                },
                success: function () {
                    $('#calendar').fullCalendar('refetchEvents');
                    $('#editEventModal').modal('hide');
                }
            });
        });

        // Menangani penghapusan acara
        $('#deleteEventBtn').click(function () {
            $.ajax({
                url: 'delete_event.php',
                type: 'POST',
                data: { id: event.id },
                success: function () {
                    $('#calendar').fullCalendar('refetchEvents');
                    $('#deleteEventModal').modal('hide');
                }
            });
        });
    });

    // Fungsi untuk mengedit acara
    function editEvent(event) {
        $('#editEventId').val(event.id);
        $('#editEventTitle').val(event.title);
        $('#editEventDate').val(moment(event.start).format('YYYY-MM-DDTHH:mm'));
        $('#editEventModal').modal('show');
    }

    // Fungsi untuk menghapus acara
    function deleteEvent(event) {
        $('#deleteEventBtn').click(function () {
            // Tambahkan logika penghapusan di sini
            $('#deleteEventModal').modal('hide');
        });
        $('#deleteEventModal').modal('show');
    }
</script>

</body>
</html>
