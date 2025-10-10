import React, { useState, useEffect } from 'react';
import ReactDOM from 'react-dom/client';

function Dashboard() {
  const [showSidebar, setShowSidebar] = useState(false);
  const [isDesktop, setIsDesktop] = useState(window.innerWidth >= 768);

  useEffect(() => {
    const handleResize = () => setIsDesktop(window.innerWidth >= 768);
    window.addEventListener('resize', handleResize);
    return () => window.removeEventListener('resize', handleResize);
  }, []);

  return (
    <div className="relative h-screen overflow-hidden">
      {/* OVERLAY */}
      {showSidebar && !isDesktop && (
        <div
          className="fixed inset-0 bg-black bg-opacity-50 z-20"
          onClick={() => setShowSidebar(false)}
        />
      )}

      <div className="flex h-full">
        {/* SIDEBAR */}
        <div class="min-h-screen">
        <div
          className={`
            bg-white shadow-lg border-r min-h-full z-30 overflow-hidden transition-all duration-300
            ${showSidebar ? 'w-[260px]' : 'w-0'}
            ${isDesktop ? 'relative h-full' : 'fixed top-0 left-0 h-full'}
          `}
        >
          <div className={`p-4 flex flex-col gap-4 ${showSidebar ? '' : 'hidden'}`}>
            <button className="text-black px-4 py-2">Tambah Barang</button>
            <button className="text-black px-4 py-2">Lihat Transaksi</button>
            <button className="text-black px-4 py-2">Kelola Stok</button>
            <button className="text-black px-4 py-2">Laporan</button>
            <button className="text-black px-4 py-2" onClick={() => setShowSidebar(!showSidebar)}>Back</button>
          </div>
        </div>
        </div>

        {/* MAIN CONTENT */}
        <div
          className={`flex-1 flex flex-col transition-all duration-300 ${
            showSidebar && isDesktop ? 'ml-[260px]' : ''
          }`}
        >
          {/* NAVBAR */}
          <div className="h-16 bg-gray-400 border-b border-gray-500 flex items-center justify-between  mx-10">
            <svg viewBox="0 0 24 24" width={34} height={34}  onClick={() => setShowSidebar(!showSidebar)} className='cursor-pointer hover:scale-110' fill="none"  xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M4 6H20M4 12H20M4 18H20" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
            <h1 className="font-bold italic">TOKO FLORA</h1>
            <div className="hidden md:flex gap-4 text-white">
              <a href="#">Home</a>
              <a href="#">Location</a>
              <a href="#">Contact</a>
            </div>
          </div>

          {/* CONTENT */}
          <div className="flex-1 overflow-y-auto bg-gray-100 p-8">
            <h2 className="text-2xl font-bold mb-4">Dashboard</h2>
            <p className="text-gray-600">Selamat datang di dashboard toko.</p>
          </div>
        </div>
      </div>
    </div>
  );
}

ReactDOM.createRoot(document.getElementById('app')).render(<Dashboard />);
