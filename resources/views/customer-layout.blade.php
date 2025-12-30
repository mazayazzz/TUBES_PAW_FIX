    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('customertitle', 'My Cinema App')</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
    </head>
    <body>

        {{-- Sidebar --}}
        <aside id="sidebar">
            <div class="sidebar-header">
                <h2>MyCinema</h2>
                <span></span>
            </div>
            <nav>
                <div class="menu-item"><a href="{{ route('customer.dashboard') }}">Dashboard</a></div>
                <div class="menu-item"><a href="{{ route('customer.lokasi.index') }}">Lokasi</a></div> <!-- Update here -->
                <div class="menu-item"><a href="{{ route('customer.film.index') }}">Film</a></div>
                <div class="menu-item"><a href="{{ route('customer.tiket.index') }}">Tiket Saya</a>
            </nav>
        </aside>

        {{-- Button untuk Sidebar Toggle --}}
        <button id="sidebar-toggle" class="text-white bg-[#FB6602] fixed top-4 left-4 z-50 p-3 rounded-full">
            <i class="fas fa-bars"></i>
        </button>
        
        {{-- Main Content --}}
        <main id="main-content">
            @yield('contentcustomer')
        </main>

        <script>
            // Sidebar Toggle functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const mainContent = document.getElementById('main-content');

            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('hide');
                mainContent.classList.toggle('full-screen');
            });
        </script>

    </body>
    </html>

    <style>
            /* Pengaturan body untuk memastikan tampilan lebih rapi */
            body {
                background-image: url('/images/Tanpa judul (1920 x 1080 piksel) (3).png'); /* Ganti dengan path gambar Anda */
                background-size: cover;
                background-position: center center;
                background-attachment: fixed;
                height: 100vh; /* Memastikan body memenuhi seluruh layar */
            }
            /* Header */
            header {
                background-color: #AC1F47;
                color: white;
            }

            /* Sidebar */
            aside {
                background-color: ##9f0a34;
                color: white;
                width: 250px;
                height: 100vh;
                position: fixed;
                top: 0;
                left: 0;
                padding-top: 20px;
                padding-bottom: 20px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            }

            aside.hide {
                transform: translateX(-250px);
            }

            

            .sidebar-header {
                text-align: center;
                margin-top: 7px;
                margin-bottom: 20px;
                font-size: 18px;
            }

            .menu-item {
                padding: 15px;
                text-align: center;
                background-color: transparent;
                color: white;
                cursor: pointer;
                transition: background-color 0.3s;
            }

            .menu-item:hover {
                background-color: #b38c56ff;
            }

            .menu-item a {
                text-decoration: none;
                color: white;
            }

            /* Main Content */
            main {
                margin-left: 250px;
                padding: 20px;
                transition: margin-left 0.3s ease;
                background: linear-gradient(135deg, ##9f0a34 0%, #760032 100%);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.6);
            }

            main.full-screen {
                margin-left: 0;
            }

            /* Footer */
            footer {
                background-color: #FB6602;
                color: white;
                text-align: center;
                padding: 10px;
                position: fixed;
                bottom: 0;
                width: 100%;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                aside {
                    width: 200px;
                }
                main {
                    margin-left: 0;
                }
                #sidebar-toggle {
                    display: block;
                }
            }
        </style>