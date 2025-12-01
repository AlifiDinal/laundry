<?php
   session_start();
 include '../../app.php';

 // mengecek  apakah user sudah login 
  if(!isset($_SESSION['nama'])){
       echo "
           <script>
               alert('Anda Harus Login Dahulu');
             window.location.href='../auth/login.php';
          </script>    
        ";   
    } 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Laundry Mawar</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="../../templates_admin/assets/img/title.png"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="../../templates_admin/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["../../templates_admin/assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="../../templates_admin/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../templates_admin/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../../templates_admin/assets/css/kaiadmin.min.css" />

    <link rel="stylesheet" href="../../templates_admin/assets/css/demo.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">


  </head>
  <body>
    <!-- Extra CSS -->
<style>
  .hover-card {
    transition: all 0.3s ease-in-out;
  }
  .hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  }
  .icon-big {
    font-size: 2rem;
  }
  .table thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
  }
</style>

<style>
  .btn-purple {
    background-color: #6f42c1;
    color: #fff;
    border-radius: 8px;
    transition: 0.2s ease-in-out;
  }

  .btn-purple:hover {
    background-color: #5a32a3;
    color: #fff;
  }
</style>

  <style>
    /* Supaya footer selalu di bawah */
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1; /* isi utama dorong footer ke bawah */
    }

    .footer {
      border-top: 2px solid rgba(255, 255, 255, 0.1);
    }

    .footer a:hover {
      color: #0dcaf0 !important;
    }

    .social-icons a {
      font-size: 1.2rem;
      transition: transform 0.2s ease;
    }

    .social-icons a:hover {
      transform: scale(1.2);
    }
  </style>
  