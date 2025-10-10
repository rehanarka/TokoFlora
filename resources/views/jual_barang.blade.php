<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Flora</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('/images/logo_flora.png') }}">
<body class="bg-gray-100 h-screen overflow-hidden">
  <!-- Container -->
<div class="flex relative w-full h-full">
    <!-- Sidebar -->
    <div id="sidebar" class="bg-blue-600 absolute md:relative h-full collapsed text-white  transition-all duration-300  w-0 md:w-20 overflow-hidden md:overflow-visible z-20">
        <div class="sidebar-icon-toggle p-6 font-bold text-xl  flex items-center gap-2">
            <button id="toggleSidebar2"  class="absolute top-2 hidden right-2 text-sm text-white border border-white rounded-md px-1 ">X</button>
            <svg fill="#ffffff" width="35px" height="35px" viewBox="0 -15.31 122.88 122.88" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="enable-background:new 0 0 122.88 92.26" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css">.st0{fill-rule:evenodd;clip-rule:evenodd;}</style> <g> <path class="st0" d="M106.58,13.96c1.04-0.3,1.6-0.46,2.23-0.21c0.74,0.29,1.01,0.92,1.6,2.27l0.16,0.37l4.6,0.78 c0.5,0.09,0.83,0.55,0.75,1.05c-0.01,0.07-0.04,0.15-0.06,0.21c-1.21,2.78-2.47,5.52-3.78,8.24h5.9c1.62,0,2.13,0.66,3.19,1.72 c1.06,1.06,1.72,2.53,1.72,4.14v6.93c0,1.62-0.66,3.08-1.72,4.14c-1.06,1.06-2.53,1.72-4.14,1.72h-3.84l-3.35,42.28 c-0.2,2.56-2.23,4.66-4.85,4.66c-34.58,0-69.17,0-103.75,0C0.54,92.26,0,91.67,0,90.93V44.36c0-0.32,0.1-0.62,0.29-0.85l5.98-10.42 v-9.42c0-0.73,0.54-1.33,1.22-1.33H36.7c0.59,0,1.09,0.46,1.2,1.07c0.71-2.03,1.83-3.86,3.26-5.32c1.68-1.71,3.8-2.91,6.21-3.36 c0.5-0.09,1.02-0.15,1.54-0.18c-0.14-0.03-0.28-0.06-0.43-0.09c-2.07-0.49-4.11-1.7-5.7-3.83c-0.56-0.75-1.07-1.61-1.5-2.58 c-0.16-0.37,0-0.79,0.37-0.95c0.03-0.01,0.05-0.02,0.08-0.03c0.26-0.1,0.52-0.19,0.78-0.28c1.23-0.42,2.5-0.73,3.79-0.86 c2.39-0.25,4.72,0.14,6.56,1.29c1.67,1.04,2.93,2.7,3.46,5.05c0,0.01,0,0.02,0.01,0.03c0.25,0.21,0.49,0.43,0.72,0.66 c0.26-0.52,0.56-0.99,0.89-1.41c1.12-1.42,2.65-2.32,4.43-2.86c0.38-0.12,0.79,0.1,0.9,0.49c0.12,0.38-0.1,0.79-0.49,0.9 c-1.51,0.45-2.79,1.2-3.71,2.37c-0.45,0.57-0.82,1.24-1.1,2.04c-0.01,0.06-0.03,0.11-0.06,0.17c-0.21,0.63-0.37,1.34-0.46,2.13 c3.38,0.21,6.04,1.27,8.01,2.85c1.57,1.27,2.69,2.86,3.38,4.63c0.56-1,1.12-2,1.7-2.99c4.15-7.19,8.71-14.17,13.56-20.88 c0.26-0.36,0.73-0.47,1.13-0.29l2.39,1.13c0.92,0.43,0.46,2.8,0.92,2.77c0.13-0.01,0.35-0.09,0.57-0.18c0.31-0.12,0.63-0.24,1-0.29 c1.12-0.15,2.14,0.29,2.67,2.85l0.31-0.08c1.48-0.41,2.24-0.62,2.94-0.2c0.75,0.47,0.85,1.28,1.03,2.94 c0.25-0.05,0.48-0.09,0.69-0.13c1.26-0.25,1.91-0.37,2.54,0.02c0.66,0.42,0.81,1.09,1.11,2.45c0.03,0.14,0.06,0.28,0.09,0.42 c0.28-0.09,0.53-0.17,0.75-0.25c1.21-0.41,1.84-0.62,2.49-0.26c0.72,0.39,0.83,1.09,1.07,2.55l0.06,0.33 C106.13,14.09,106.37,14.02,106.58,13.96L106.58,13.96z M12.58,31.45h2.65v2.7h-2.65V31.45L12.58,31.45L12.58,31.45z M17.76,31.45 h2.65v2.7h-2.65V31.45L17.76,31.45L17.76,31.45z M22.92,31.45h2.65v2.7h-2.65V31.45L22.92,31.45L22.92,31.45z M82.07,6.43 c4.89,3.41,9.59,6.42,14.41,9.19c4.81,2.76,9.75,5.29,15.13,7.77c0.71-1.53,1.41-3.07,2.1-4.62l-3.52-0.6 c-0.45-0.08-0.87-0.09-1.09-0.6c-0.24-0.54-0.31-0.7-0.37-0.83c-0.38-0.88-0.56-1.29-0.59-1.31c-0.04-0.02-0.4,0.08-1.06,0.27 c-0.44,0.12-0.98,0.28-1.65,0.44c-0.04,0.01-0.08,0.02-0.12,0.03c-0.49,0.09-0.97-0.23-1.06-0.73c-0.07-0.41-0.16-0.91-0.22-1.32 c-0.14-0.87-0.08-1.21-0.15-1.25c-0.05-0.02-0.33,0.15-1.05,0.39c-0.31,0.1-0.66,0.22-1.09,0.36c-0.63,0.2-1.54,0.52-1.77-0.46 c-0.14-0.59-0.24-1.03-0.32-1.41c-0.19-0.87-0.28-1.29-0.29-1.29c-0.01-0.01-2.56,0.48-2.85,0.53c-0.03,0.01-0.07,0.01-0.09,0.02 c-0.5,0.06-0.95-0.3-1.01-0.8c-0.09-0.85-0.19-1.7-0.28-2.56c-0.03-0.02-2.41,0.64-2.78,0.73c-0.05,0.01-0.09,0.02-0.14,0.03 c-0.5,0.07-0.96-0.29-1.02-0.78c-0.26-1.97-0.53-2.34-0.8-2.3C89.82,5.4,89.35,5.75,88.7,5.8c-1.1,0.09-2-0.47-2.31-3.15 l-1.24-0.59C84.1,3.5,83.07,4.96,82.07,6.43L82.07,6.43L82.07,6.43z M35.47,24.98H8.71v6.47h1.46v2.7H8.55 c-1.69,2.96-3.32,5.97-4.98,8.95h24.19h0.1l6.58-8.94c-2.09,0-4.17-0.01-6.26-0.01v-2.7l0,0c2.4,0,4.82-0.04,7.25-0.04 C35.44,29.25,35.45,27.13,35.47,24.98L35.47,24.98z M36.55,35.51l-5.58,7.59h9.79L36.55,35.51L36.55,35.51L36.55,35.51z M29.62,45.75v43.87l12.19,0l-0.08-43.87H29.62L29.62,45.75z M27.18,45.75H2.43v43.87l0.1,0h24.75V45.75H27.18L27.18,45.75z M54.1,12.49c-0.52-0.31-1.09-0.59-1.69-0.83c-1.82-0.73-3.94-1.13-6.12-1.04c-0.4,0.01-0.73-0.3-0.75-0.7 c-0.01-0.4,0.3-0.74,0.7-0.75c2.39-0.09,4.72,0.34,6.71,1.14c0.49,0.2,0.96,0.42,1.41,0.66c-0.54-1.11-1.32-1.95-2.26-2.54 c-2.69-1.68-6.27-1.26-9.16-0.27c1.23,2.39,3.21,4.26,5.88,4.89c1.76,0.42,3.55,0.21,5.04-0.44C53.94,12.56,54.02,12.52,54.1,12.49 L54.1,12.49L54.1,12.49L54.1,12.49z M39.25,26.68h18.82c0.13-6.12-3.15-11.25-10.44-9.9C42.75,17.68,39.84,22.01,39.25,26.68 L39.25,26.68z M60.36,26.68h7.16l0.04-0.08c-0.52-2.07-1.65-3.88-3.32-5.22c-1.67-1.35-3.3-2.26-6.19-2.51l0,0l0,0 c0.93,1.22,1.61,2.7,2.02,4.33C60.37,24.4,60.44,25.51,60.36,26.68L60.36,26.68z M51.3,14.68c1.62,0.25,3.11,0.8,4.55,1.56 l0.22,0.02c0.09-0.61,0.21-1.21,0.39-1.8c-0.3-0.36-0.64-0.71-1.03-1.03C54.2,14.17,52.74,14.6,51.3,14.68L51.3,14.68z M58.59,46.98V76.3H48.33V46.98H58.59L58.59,46.98z M77.26,26.74c2.07-3.46,6.55-4.64,10.05-2.62c1.13,0.65,2.03,1.56,2.65,2.62 H77.26L77.26,26.74z M84.22,46.98V76.3H73.97V46.98H84.22L84.22,46.98z"></path> </g> </g></svg>
            <span class="sidebar-text opacity-0 w-0 ml-[-9999px] border-b-2 transition-all duration-300 overflow-hidden">Toko Flora</span>
        </div>
    <div class="flex flex-col justify-between h-full">
        <ul class="mt-6 space-y-2">
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500  cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('dashboard') }}">
                <svg fill="#ffffff" width="30px" height="30px"viewBox="0 0 1920 1920" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"  ><title>Dashboard</title><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M833.935 1063.327c28.913 170.315 64.038 348.198 83.464 384.79 27.557 51.84 92.047 71.944 144 44.387 51.84-27.558 71.717-92.273 44.16-144.113-19.426-36.593-146.937-165.46-271.624-285.064Zm-43.821-196.405c61.553 56.923 370.899 344.81 415.285 428.612 56.696 106.842 15.811 239.887-91.144 296.697-32.64 17.28-67.765 25.411-102.325 25.411-78.72 0-154.955-42.353-194.371-116.555-44.386-83.802-109.102-501.346-121.638-584.245-3.501-23.717 8.245-47.21 29.365-58.277 21.346-11.294 47.096-8.02 64.828 8.357ZM960.045 281.99c529.355 0 960 430.757 960 960 0 77.139-8.922 153.148-26.654 225.882l-10.39 43.144h-524.386v-112.942h434.258c9.487-50.71 14.231-103.115 14.231-156.084 0-467.125-380.047-847.06-847.059-847.06-467.125 0-847.059 379.935-847.059 847.06 0 52.97 4.744 105.374 14.118 156.084h487.454v112.942H36.977l-10.39-43.144C8.966 1395.137.044 1319.128.044 1241.99c0-529.243 430.645-960 960-960Zm542.547 390.686 79.85 79.85-112.716 112.715-79.85-79.85 112.716-112.715Zm-1085.184 0L530.123 785.39l-79.85 79.85L337.56 752.524l79.849-79.85Zm599.063-201.363v159.473H903.529V471.312h112.942Z" fill-rule="evenodd"></path> </g></svg>
                <a href="{{ route('dashboard') }}" class="sidebar-text ml-[-9999px] transition-all duration-300 text-gray-400 overflow-hidden hover:scale-110 hover:text-white">Dashboard</a>
            </li>
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500 cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('product.create') }}">
                <svg viewBox="0 0 24 24" width="30px" height="30px" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><title>Tambah Barang</title><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8 12H16" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M12 16V8" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                <a href="{{ route('product.create') }}" class="sidebar-text ml-[-9999px] transition-all duration-300 overflow-hidden text-gray-400 hover:scale-110 hover:text-white">Tambah Barang</a>
            </li>
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500 cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('product.show') }}">
                <svg viewBox="0 0 32 32" width="30px" height="30px" xmlns="http://www.w3.org/2000/svg" fill="#000000"> <title>Lihat Stok</title> <g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g fill="none" fill-rule="evenodd"> <path d="m0 0h32v32h-32z"></path> <path d="m19 1.73205081 7.8564065 4.53589838c1.8564064 1.07179677 3 3.05255889 3 5.19615241v9.0717968c0 2.1435935-1.1435936 4.1243556-3 5.1961524l-7.8564065 4.5358984c-1.8564065 1.0717968-4.1435935 1.0717968-6 0l-7.85640646-4.5358984c-1.85640646-1.0717968-3-3.0525589-3-5.1961524v-9.0717968c0-2.14359352 1.14359354-4.12435564 3-5.19615241l7.85640646-4.53589838c1.8564065-1.07179677 4.1435935-1.07179677 6 0zm-4.791172 1.6195783-.208828.11247251-7.85640646 4.53589838c-1.17246724.67692428-1.91843145 1.89771701-1.99370617 3.2394348l-.00629383.2246668v9.0717968c0 1.3538485.68425541 2.6102689 1.80857977 3.3463176l.19142023.117784 7.85640646 4.5358984c1.1688485.674835 2.5938608.7123258 3.791172.1124725l.208828-.1124725 7.8564065-4.5358984c1.1724672-.6769243 1.9184314-1.897717 1.9937061-3.2394348l.0062939-.2246668v-9.0717968c0-1.3538485-.6842555-2.61026887-1.8085798-3.34631759l-.1914202-.11778401-7.8564065-4.53589838c-1.1688485-.67483501-2.5938608-.71232584-3.791172-.11247251zm8.8114886 8.20574889c.259282.4876385.0741624 1.0931371-.4134761 1.3524191l-5.6183556 2.9868539.0000413 6.7689186c0 .5522848-.4477152 1-1 1-.5522847 0-1-.4477152-1-1l-.0000413-6.7689186-5.61827304-2.9868539c-.48763849-.259282-.67275801-.8647806-.41347603-1.3524191.25928199-.4876385.86478067-.672758 1.35241917-.4134761l5.6793299 3.0187491 5.6794125-3.0187491c.4876385-.2592819 1.0931372-.0741624 1.3524192.4134761z" fill="#ffffff" fill-rule="nonzero"></path> </g> </g></svg>
                <a href="{{ route('product.show') }}" class="sidebar-text ml-[-9999px] transition-all duration-300 overflow-hidden text-gray-400 hover:scale-110 hover:text-white">Lihat Stok</a>
            </li>
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500 cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('riwayat_transaksi') }}">
                <svg fill="#ffffff" height="30px" width="30px" version="1.1" id="XMLID_86_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 24.00 24.00" xml:space="preserve" stroke="#ffffff" stroke-width="0.00024000000000000003"> <title>Rekap Pembayaran</title><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g id="transaction"> <path d="M11,23.4L1.3,17l9.7-6.4V14h13v6H11V23.4z M4.7,17L9,19.9V18h13v-2H9v-1.9L4.7,17z M13,13.4V10H0V4h13V0.6L22.7,7L13,13.4z M2,8h13v1.9L19.3,7L15,4.2V6H2V8z"></path> </g> </g></svg>
                <a href="{{ route('riwayat_transaksi') }}" class="sidebar-text ml-[-9999px]  transition-all duration-300 overflow-hidden text-gray-400 hover:scale-110 hover:text-white">Rekap Pembayaran</a>
            </li>
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500 cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('jual.form') }}">
                <svg version="1.1" id="designs" width="30px" height="30px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve" fill="#ffffff"><title>Jual Barang</title><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <style type="text/css"> .sketchy_een{fill:#ffffff;} </style> <path class="sketchy_een" d="M28.801,28.588c-0.007-0.973-0.055-1.946-0.086-2.917c-0.038-1.13-0.056-2.26-0.068-3.39 c-0.006-0.439-0.363-0.806-0.806-0.806c-0.06,0-0.113,0.022-0.17,0.035c-0.057-0.013-0.11-0.038-0.169-0.038 c-0.009,0-0.017,0-0.026,0c-0.084,0.003-0.168,0.003-0.252,0.006c-0.001-0.007-0.003-0.014-0.004-0.021 c-0.034-0.185-0.066-0.367-0.095-0.552c-0.068-0.389-0.137-0.778-0.195-1.17c-0.115-0.794-0.232-1.587-0.373-2.375 c-0.149-0.842-0.324-1.676-0.495-2.514c-0.161-0.775-0.27-1.559-0.421-2.335c-0.346-1.768-0.68-3.539-1.011-5.309 c0.086-0.129,0.148-0.274,0.141-0.437c-0.026-0.62-0.101-1.239-0.095-1.859c0.008-0.665,0.018-1.33,0.022-1.994 c0.002-0.449-0.377-0.824-0.824-0.824c-0.071,0-0.136,0.024-0.202,0.042c-0.053-0.011-0.103-0.032-0.159-0.03 c-1.581,0.058-3.163,0.024-4.746,0.008c-0.802-0.008-1.607-0.034-2.409-0.05c-0.842-0.018-1.682-0.018-2.522-0.018 C11.62,2.044,9.406,2.01,7.19,2C7.189,2,7.188,2,7.187,2C6.741,2,6.37,2.375,6.37,2.818c0,0.135,0.043,0.259,0.103,0.373 C6.472,3.203,6.466,3.213,6.466,3.224C6.464,3.971,6.5,4.716,6.559,5.458c0.026,0.338,0.058,0.675,0.091,1.011 c0.044,0.429,0.073,0.872,0.175,1.289c0.032,0.133,0.107,0.241,0.197,0.334c-0.157,0.978-0.315,1.955-0.453,2.935 c-0.068,0.475-0.129,0.951-0.188,1.427c-0.017,0.066-0.025,0.133-0.024,0.198c-0.086,0.702-0.168,1.404-0.256,2.106 c-0.171,1.238-0.354,2.475-0.511,3.715c-0.139,1.094-0.285,2.19-0.389,3.289c-0.266,0-0.532,0.005-0.797,0.007 c-0.156,0.001-0.294,0.057-0.42,0.132c-0.011,0-0.021-0.007-0.033-0.007c-0.445,0-0.814,0.371-0.816,0.816 c-0.004,1.124,0.016,2.248,0.016,3.37c0,1.003,0,2.01,0.066,3.008c0.028,0.429,0.338,0.788,0.786,0.788 c0.034,0,0.067-0.016,0.101-0.021c0.131,0.091,0.279,0.155,0.444,0.14c0.925-0.081,1.849-0.145,2.778-0.157 c0.884-0.012,1.767-0.038,2.651-0.052c0.874-0.016,1.748-0.006,2.619-0.004c0.878,0,1.753-0.006,2.631,0.004 c1.745,0.016,3.491,0.024,5.235,0.016c0.854-0.004,1.708,0.008,2.56,0.028c0.421,0.01,0.842,0.022,1.263,0.03 c0.401,0.01,0.802-0.012,1.203-0.026c0.435-0.014,0.868-0.03,1.303-0.04c0.185-0.006,0.371-0.01,0.558-0.014 c0.208-0.004,0.419-0.022,0.628-0.004c0.391,0.036,0.765-0.298,0.864-0.657C28.89,28.94,28.862,28.757,28.801,28.588z M17.401,3.64 c1.886,0.035,3.77,0.006,5.656-0.006c0.005,0.402,0.01,0.805,0.014,1.208c0.005,0.546,0.027,1.091,0.037,1.637 c-0.083,0.006-0.164,0.015-0.237,0.035c-0.048,0.013-0.099,0.033-0.15,0.056c-0.731,0.037-1.464,0.041-2.197,0.059 c-0.804,0.02-1.609,0.062-2.413,0.072c-0.82,0.012-1.64,0.026-2.462,0.022c-0.836-0.004-1.672-0.002-2.506,0.002 c-1.608,0.009-3.216,0.017-4.822,0.02C8.196,5.712,8.156,4.671,8.158,3.631c1.441-0.013,2.882-0.036,4.322-0.036 C14.121,3.593,15.761,3.609,17.401,3.64z M7.229,17.783c0.013-0.097,0.026-0.195,0.039-0.292c-0.001,0.011-0.003,0.023-0.004,0.034 c0.097-0.713,0.206-1.424,0.31-2.137c0.212-1.461,0.361-2.925,0.6-4.383c0.146-0.897,0.318-1.789,0.479-2.683 c1.545-0.025,3.089-0.079,4.634-0.094c0.665-0.004,1.331,0.004,1.996,0.012c0.965,0.012,1.932,0.024,2.899-0.008 c0.788-0.024,1.575-0.067,2.363-0.079c0.284-0.004,0.57-0.004,0.854-0.002c0.471,0,0.943,0.001,1.412-0.024 c0.02,0.007,0.04,0.013,0.059,0.02c0.092,0.03,0.194,0.031,0.295,0.026c0.147,0.731,0.298,1.461,0.461,2.189 c0.187,0.828,0.342,1.662,0.502,2.496c0.151,0.782,0.254,1.575,0.413,2.355c0.171,0.826,0.347,1.652,0.494,2.486 c0.141,0.788,0.25,1.579,0.359,2.373c0.065,0.483,0.151,0.964,0.235,1.445c-1.027,0.029-2.053,0.065-3.081,0.077 c-1.767,0.02-3.533,0.032-5.3,0.03c-1.72,0-3.439,0-5.159,0.008c-1.755,0.008-3.511,0.058-5.28,0.115 c0.087-1.352,0.248-2.698,0.429-4.041C7.237,17.733,7.233,17.758,7.229,17.783z M25.727,28.081c-0.82,0.042-1.638,0.073-2.458,0.079 c-0.86,0.006-1.72,0.01-2.578,0.012c-0.85,0.002-1.7,0.02-2.55,0.022c-1.734,0.004-3.467,0.016-5.201-0.002 c-0.911-0.01-1.823-0.014-2.734-0.008c-0.87,0.006-1.738,0.042-2.605,0.038c-0.951-0.005-1.897,0.021-2.844,0.092 c-0.028-0.721-0.029-1.444-0.027-2.164c0.002-0.9,0.018-1.8,0.03-2.7c1.671-0.037,3.342-0.106,5.013-0.139 c1.728-0.034,3.457-0.024,5.183-0.008c3.481,0.032,6.966,0.032,10.445-0.054c0.557-0.014,1.112-0.026,1.667-0.038 c0.026,0.82,0.055,1.641,0.081,2.461c0.016,0.5,0.028,1.001,0.052,1.499c0.012,0.271,0.017,0.542,0.027,0.813 c-0.102,0.008-0.205,0.011-0.305,0.019C26.523,28.034,26.126,28.059,25.727,28.081z M20.159,25.237 c0.107,0.385-0.127,0.886-0.546,0.965c-0.51,0.095-1.039,0.044-1.553,0.04c-0.522-0.006-1.043,0.004-1.565,0.006 c-1.146,0.004-2.292,0.057-3.437,0.064c-0.435,0.002-0.798-0.365-0.798-0.798c0-0.435,0.363-0.802,0.798-0.798 c1.126,0.006,2.252,0.006,3.378,0c0.528-0.004,1.058-0.01,1.587-0.02c0.25-0.006,0.502-0.012,0.755-0.018 c0.065,0,0.133,0,0.201,0.002c0.127,0.002,0.254,0.004,0.381-0.012c-0.014,0.002-0.027,0.004-0.041,0.006 c0.168-0.015,0.323,0.002,0.482,0.095C19.974,24.87,20.105,25.041,20.159,25.237z M15.051,14.813c0-0.471,0.393-0.864,0.864-0.864 c0.471,0,0.864,0.393,0.864,0.864s-0.393,0.864-0.864,0.864C15.444,15.677,15.051,15.284,15.051,14.813z M14.966,17.795 c0-0.453,0.379-0.832,0.832-0.832c0.453,0,0.832,0.379,0.832,0.832c0,0.453-0.379,0.832-0.832,0.832 C15.346,18.627,14.966,18.247,14.966,17.795z M15.124,11.55c0-0.461,0.385-0.846,0.846-0.846c0.461,0,0.846,0.385,0.846,0.846 c0,0.461-0.385,0.846-0.846,0.846C15.509,12.396,15.124,12.01,15.124,11.55z M11.939,14.868c0-0.439,0.365-0.804,0.804-0.804 c0.439,0,0.804,0.365,0.804,0.804s-0.365,0.804-0.804,0.804C12.304,15.672,11.939,15.306,11.939,14.868z M11.953,11.538 c0-0.441,0.367-0.808,0.808-0.808c0.441,0,0.808,0.367,0.808,0.808s-0.367,0.808-0.808,0.808 C12.321,12.346,11.953,11.979,11.953,11.538z M11.928,17.868c0-0.471,0.393-0.864,0.864-0.864s0.864,0.393,0.864,0.864 c0,0.471-0.393,0.864-0.864,0.864S11.928,18.339,11.928,17.868z M19.842,17.899c0,0.453-0.377,0.83-0.83,0.83s-0.83-0.377-0.83-0.83 s0.377-0.83,0.83-0.83S19.842,17.446,19.842,17.899z M18.032,14.8c0-0.471,0.393-0.864,0.864-0.864s0.864,0.393,0.864,0.864 s-0.393,0.864-0.864,0.864S18.032,15.271,18.032,14.8z M18.288,11.612c0-0.433,0.359-0.792,0.792-0.792 c0.433,0,0.792,0.359,0.792,0.792s-0.359,0.792-0.792,0.792C18.647,12.404,18.288,12.044,18.288,11.612z"></path> </g></svg>
                <a href="{{ route('jual.form') }}" class="sidebar-text ml-[-9999px] transition-all duration-300 overflow-hidden text-white hover:scale-110 hover:text-white">Jual Barang</a>
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500 cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('edit-produk') }}">
                <svg viewBox="0 0 24 24" width="30px" height="30px" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><title>Edit Stok</title><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M20.1497 7.93997L8.27971 19.81C7.21971 20.88 4.04971 21.3699 3.27971 20.6599C2.50971 19.9499 3.06969 16.78 4.12969 15.71L15.9997 3.84C16.5478 3.31801 17.2783 3.03097 18.0351 3.04019C18.7919 3.04942 19.5151 3.35418 20.0503 3.88938C20.5855 4.42457 20.8903 5.14781 20.8995 5.90463C20.9088 6.66146 20.6217 7.39189 20.0997 7.93997H20.1497Z" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M21 21H12" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                <a href="{{ route('edit-produk') }}" class="sidebar-text ml-[-9999px] transition-all duration-300 overflow-hidden text-gray-400 hover:scale-110 hover:text-white">Edit Stok</a>
            </li>
            <li class="sidebar-icon-toggle flex items-center px-6 py-3 hover:bg-blue-500 cursor-pointer gap-4 hover:scale-110 hover:text-white" data-href="{{ route('transactions.index') }}">
                <svg viewBox="0 0 24 24" width="30px" height="30px" fill="none" xmlns="http://www.w3.org/2000/svg"><title>Hapus Transaksi</title><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M12.0004 9.5L17.0004 14.5M17.0004 9.5L12.0004 14.5M4.50823 13.9546L7.43966 17.7546C7.79218 18.2115 7.96843 18.44 8.18975 18.6047C8.38579 18.7505 8.6069 18.8592 8.84212 18.9253C9.10766 19 9.39623 19 9.97336 19H17.8004C18.9205 19 19.4806 19 19.9084 18.782C20.2847 18.5903 20.5907 18.2843 20.7824 17.908C21.0004 17.4802 21.0004 16.9201 21.0004 15.8V8.2C21.0004 7.0799 21.0004 6.51984 20.7824 6.09202C20.5907 5.71569 20.2847 5.40973 19.9084 5.21799C19.4806 5 18.9205 5 17.8004 5H9.97336C9.39623 5 9.10766 5 8.84212 5.07467C8.6069 5.14081 8.38579 5.2495 8.18975 5.39534C7.96843 5.55998 7.79218 5.78846 7.43966 6.24543L4.50823 10.0454C3.96863 10.7449 3.69883 11.0947 3.59505 11.4804C3.50347 11.8207 3.50347 12.1793 3.59505 12.5196C3.69883 12.9053 3.96863 13.2551 4.50823 13.9546Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                <a href="{{ route('transactions.index') }}" class="sidebar-text ml-[-9999px] transition-all duration-300 overflow-hidden text-gray-400 hover:scale-110 hover:text-white">Hapus Transaksi</a>
            </li>
        </ul>
    </div>
    </div>

    @php
      $cartCount = \App\Models\Cart::count();
    @endphp
    @include('partials.cart-icon')

    <!-- Main content -->
    <div class="flex-1 flex flex-col h-full w-full mb-10 overflow-y-auto">
      <!-- Navbar -->
      <div class=" flex justify-between items-center bg-white p-4 shadow">
        <button id="toggleSidebar" class="text-blue-600 text-2xl">&#9776;</button>
        <div class="flex items-center gap-6">
          <div class="relative">
        </div>
        <div class="flex items-center gap-2">
            <span>Keranjang</span>
            <div class="relative">
        <button onclick="toggleCart()" class="relative">
          <span class="text-2xl">🛒</span>
          <span class="absolute -top-2 -right-1 text-xs bg-red-500 text-white px-1 rounded-full">
            {{ $carts->count() }}
          </span>
        </button>

          </div>
          </div>
        </div>
      </div>
<div class="overflow-y-auto">
  <div class="flex flex-col justify-center items-center min-h-screen">
  <div class=" flex flex-col md:flex-row md:gap-15  gap-10 mb-4 z-10">
    <div class="flex gap-10 ">
    <div class="bg-blue-800 animate-glow max-w-sm flex flex-col text-white p-4 rounded">
  <form action="{{ route('jual.proses') }}" method="post" autocomplete="off"
        class="flex flex-col gap-3 place-items-center"
        onsubmit="return disableSubmit(this)">
    @csrf

    <h1 class="text-lg font-bold font-playfair">JUAL SATUAN</h1>

    <ul id="suggestions" class="mt-2 w-full text-sm text-gray-700 bg-white rounded shadow max-h-40 overflow-y-auto"></ul>

    <input type="text" name="nama_product" id="nama_product" placeholder="Cari produk..."
          class="text-black w-full font-serif px-4 py-2 rounded-md shadow-md">

    <input type="text" name="jumlah" id="jumlah" placeholder="Jumlah Barang..."
          class="text-black w-full font-serif px-4 py-2 rounded-md shadow-md">

    @if (session('success_satuan'))
      <div class="text-green-600 font-semibold flex justify-center mt-2 items-center">
        {{ session('success_satuan') }}
      </div>
    @elseif ($errors->satuan->any())
      <div class="text-red-700 font-semibold flex justify-center mt-2 items-center">
        {{ $errors->satuan->first() }}
      </div>
    @endif

    <button id="btn-submit" type="submit"
            class="mt-3 bg-white/70 py-1 px-4 rounded-lg hover:scale-110 active:scale-50 transition duration-100">
      Submit
    </button>
  </form>

  <script>
  function disableSubmit(form) {
    const btn = form.querySelector('#btn-submit');
    btn.disabled = true;
    btn.innerText = 'Memproses...';
    return true;
  }
</script>
    </div>

    <div class="bg-sky-500 flex flex-col max-w-sm animate-glow text-white p-4 rounded">
<form action="{{ route('jual.kemasan') }}" method="post" autocomplete="off"
      class="flex flex-col gap-3 place-items-center"
      onsubmit="return disableSubmit(this)">
  @csrf
  <h1 class="text-lg font-bold font-playfair">JUAL KEMASAN</h1>

  <ul id="suggestionss" class="mt-2 w-full text-sm text-gray-700 bg-white rounded shadow max-h-40 overflow-y-auto"></ul>

  <input type="text" name="nama_product_kemasan" id="nama_productt" placeholder="Cari produk..."
         class="text-black w-full font-serif px-4 py-2 rounded-md shadow-md">

  <input type="text" name="jumlah_kemasan" id="jumlah" placeholder="Jumlah Barang..."
         class="text-black w-full font-serif px-4 py-2 rounded-md shadow-md">

  @if (session('success_kemasan'))
    <div class="text-green-600 font-semibold flex justify-center mt-2 items-center">
      {{ session('success_kemasan') }}
    </div>
  @elseif ($errors->kemasan->any())
    <div class="text-red-700 font-semibold flex justify-center mt-2 items-center">
      {{ $errors->kemasan->first() }}
    </div>
  @endif

  <button type="submit"
          class="mt-3 bg-white/70 py-1 px-4 rounded-lg hover:scale-110 active:scale-50 transition duration-100">
    Submit
  </button>
</form>

<script>
  function disableSubmit(form) {
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerText = 'Memproses...';
    return true;
  }
</script>

    </div>
    </div>

    <div class="bg-purple-400 flex flex-col max-w-sm mx-auto animate-glow text-white p-4 rounded">
    <form action="{{ route('jual.grosir') }}" method="post" autocomplete="off"
          class="flex flex-col gap-3 place-items-center"
          onsubmit="return disableSubmit(this)">
      @csrf
      <h1 class="text-lg font-bold font-playfair">JUAL GROSIR</h1>

      <ul id="suggestionsss" class="mt-2 w-full text-sm text-gray-700 bg-white rounded shadow max-h-40 overflow-y-auto"></ul>

      <input type="text" name="nama_product_grosir" id="nama_producttt" placeholder="Cari produk..."
            class="text-black w-full font-serif px-4 py-2 rounded-md shadow-md">

      <input type="text" name="jumlah_grosir" id="jumlah" placeholder="Jumlah Barang..."
            class="text-black w-full font-serif px-4 py-2 rounded-md shadow-md">

      @if (session('success_grosir'))
        <div class="text-green-600 font-semibold flex justify-center mt-2 items-center">
          {{ session('success_grosir') }}
        </div>
      @elseif ($errors->grosir->any())
        <div class="text-red-700 font-semibold flex justify-center mt-2 items-center">
          {{ $errors->grosir->first() }}
        </div>
      @endif

      <button type="submit"
              class="mt-3 bg-white/70 py-1 px-4 rounded-lg hover:scale-110 active:scale-50 transition duration-100">
        Submit
      </button>
    </form>

    <script>
      function disableSubmit(form) {
        const btn = form.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerText = 'Memproses...';
        return true;
      }
    </script>

    </div>
  </div>
  <div class="flex place-content-center mt-10 mb-10">
    <a href="{{ route('dashboard') }}" class="bg-blue-500 text-white px-4 py-2 hover:scale-125 active:scale-50 transition duration-100 hover:bg-blue-950 rounded-2xl">KEMBALI</a>
  </div>
</div>

<!-- Modal Keranjang -->
<div id="cartModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
  
  <div class="absolute top-20 right-20 place-content-center flex flex-col w-full max-w-md bg-white rounded-lg shadow-lg p-4">
    <div class="flex justify-between items-center border-b pb-2">
      <h2 class="text-xl font-bold">Keranjang Belanja</h2>
      <button onclick="toggleCart()" class="text-gray-500 hover:text-black text-2xl">&times;</button>
    </div>

    <div class="mt-4 max-h-64 overflow-y-auto">
      @forelse ($carts as $cart)
      <div class="border-b py-2 flex justify-between items-center">
        <div>
          <p class="font-semibold">{{ $cart->product->nama_product }} ({{ $cart->jenis }})</p>
          <p class="text-sm text-gray-500">Jumlah: {{ $cart->jumlah }}</p>
          <p class="text-sm text-gray-500">Total: Rp {{ number_format($cart->total_harga, 0, ',', '.') }}</p>
        </div>
      <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
      </form>
      </div>
      @empty
      <p class="text-gray-500 text-center mt-4">Keranjang kosong</p>
      @endforelse
    </div>

    <div class="mt-4 flex justify-end gap-4">
    <form action="{{ route('cart.checkout_print') }}" method="POST">
      @csrf
      <button type="submit" class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">
        Simpan & Print
      </button>
    </form>

    </div>
  </div>
</div>

<script>
  function toggleCart() {
    const modal = document.getElementById('cartModal');
    modal.classList.toggle('hidden');
  }
</script>


<script>
  const input = document.getElementById('nama_product');
  const suggestions = document.getElementById('suggestions');

  input.addEventListener('input', function () {
    const query = this.value.trim();
    if (query.length < 1) {
      suggestions.innerHTML = '';
      return;
    }
    fetch(`/products/search?q=${query}`)
      .then(response => response.json())
      .then(data => {
        suggestions.innerHTML = '';
        data.forEach(product => {
          const li = document.createElement('li');
          li.textContent = product;
          li.className = 'cursor-pointer px-2 py-1 hover:bg-gray-200';
          li.addEventListener('click', () => {
            input.value = product;
            suggestions.innerHTML = '';
          });
          suggestions.appendChild(li);
        });
      });
  });
</script>
<script>
  const input_kemasan = document.getElementById('nama_productt');
  const suggestionss = document.getElementById('suggestionss');

  input_kemasan.addEventListener('input', function () {
    const query = this.value.trim();
    if (query.length < 1) {
      suggestionss.innerHTML = '';
      return;
    }
    fetch(`/products/search?q=${query}`)
      .then(response => response.json())
      .then(data => {
        suggestionss.innerHTML = '';
        data.forEach(product => {
          const li = document.createElement('li');
          li.textContent = product;
          li.className = 'cursor-pointer px-2 py-1 hover:bg-gray-200';
          li.addEventListener('click', () => {
            input_kemasan.value = product;
            suggestionss.innerHTML = '';
          });
          suggestionss.appendChild(li);
        });
      });
  });
</script>
<script>
  const input_grosir = document.getElementById('nama_producttt');
  const suggestionsss = document.getElementById('suggestionsss');

  input_grosir.addEventListener('input', function () {
    const query = this.value.trim();
    if (query.length < 1) {
      suggestionsss.innerHTML = '';
      return;
    }
    fetch(`/products/search?q=${query}`)
      .then(response => response.json())
      .then(data => {
        suggestionsss.innerHTML = '';
        data.forEach(product => {
          const li = document.createElement('li');
          li.textContent = product;
          li.className = 'cursor-pointer px-2 py-1 hover:bg-gray-200';
          li.addEventListener('click', () => {
            input_grosir.value = product;
            suggestionsss.innerHTML = '';
          });
          suggestionsss.appendChild(li);
        });
      });
  });
</script>
<script>
    const toggleBtn = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    const textElements = document.querySelectorAll(".sidebar-text");
    const toggleCloseBtn = document.getElementById("toggleSidebar2");
    const sidebarItems = document.querySelectorAll(".sidebar-icon-toggle");
    const isMobile = window.innerWidth < 768;

function toggleSidebar() {
    const isMobile = window.innerWidth < 768;
  if (isMobile) {
    // MOBILE: toggle w-0 <-> w-56
    if (sidebar.classList.contains("w-0")) {
      sidebar.classList.remove("w-0");
      sidebar.classList.add("w-[80px]");
      sidebar.classList.remove("collapsed");
      toggleCloseBtn.classList.remove("hidden")
    } else {
        sidebar.classList.remove("w-[80px]");
        sidebar.classList.add("w-0");
        sidebar.classList.add("collapsed");
        toggleCloseBtn.classList.add("hidden")
    }
  } else {
    // DESKTOP: toggle w-20 <-> w-56
    if (sidebar.classList.contains("md:w-20")) {
        sidebar.classList.remove("md:w-20");
        sidebar.classList.add("md:w-56");
        sidebar.classList.remove("collapsed");
        textElements.forEach(el => {
            el.classList.remove("opacity-0", "ml-[-9999px]", "w-0");
            el.classList.add("opacity-100", "ml-0");
        });
    } else {
        sidebar.classList.remove("md:w-56");
        sidebar.classList.add("md:w-20");
        sidebar.classList.add("collapsed");
        textElements.forEach(el => {
          el.classList.remove("opacity-100", "ml-0");
          el.classList.add("opacity-0", "ml-[-9999px]", "w-0");
      });
    }
  }
}

toggleBtn.addEventListener("click", toggleSidebar);

    toggleCloseBtn.addEventListener("click", () => {
        sidebar.classList.remove("w-[80px]");
        sidebar.classList.add("w-0");
        toggleCloseBtn.classList.add("hidden");
        });

    sidebarItems.forEach(icon => {
    icon.addEventListener("click", () => {
        if (sidebar.classList.contains("collapsed")) {
        toggleSidebar();
        }
    });
    });
if (isMobile) {
  document.querySelectorAll('.sidebar-icon-toggle').forEach(item => {
    item.addEventListener('click', () => {
      const url = item.getAttribute('data-href');
      if (url) {
        console.log('URL:', url);
        window.location.href = url;
      }
    });
  });
}
</script>
</div>

</body> 
</html>