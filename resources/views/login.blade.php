<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Flora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('/images/logo_flora.png') }}">
</head>
<body class=" relative bg-gradient-to-t from-blue-900 to-white min-h-screen overflow-y-hidden" ontouchstart="">
  <nav class="fixed bg-white/10 backdrop-blur-lg shadow-md border-b border-white/40 top-0 left-0 right-0 h-16 w-full z-50">
    <div class="max-w-7xl mx-auto text-[27px] px-4 font-bold font-playfair flex justify-between items-center text-blue-600/30 space-x-4 h-full">  
      <a href="https://maps.app.goo.gl/vMwvPzauRwqmhACXA?g_st=ic" class="transition-transform transform origin-left hover:scale-110 active:scale-95 px-2 py-1 bg-white/50 hover:bg-gray-300 rounded-3xl shadow-md z-10" target="_blank">
        Location
      </a>
      <a href="https://wa.me/6283877701318" class="transition-transform transform origin-center hover:scale-110 active:scale-95 px-2 py-1 bg-white/50 hover:bg-gray-300 rounded-3xl shadow-md z-10" target="_blank">
        Contact
      </a>
    </div>
  </nav>
  <main class="pt-16 relative min-h-screen flex items-center justify-center">
    <div class="bg-white/40 size-80 justify-center flex flex-col items-center rounded-3xl z-10 overflow-hidden animate-fade-up">
        <img src="{{ asset('/images/layered-wave.svg') }}" class="rotate-180 w-full bottom-0 absolute object-bottom z-0" alt="">
        <form autocomplete="off" method="POST" action="{{ route('login') }}" class="flex flex-col">
          @csrf
          <h1 class="font-serif font-extrabold text-4xl mt-5 text-blue-600/60 text-center bg-white/30 rounded-lg p-2 drop-shadow-2xl mb-10 border border-white/50  ring-1 ring-white animate-glow">LOGIN</h1>
          <input name="username" autocomplete="off" type="text" placeholder="Username" class="bg-white/30 px-2 font-serif border focus:placeholder-transparent border-white placeholder:font-serif placeholder:pl-2 mb-4  z-10">
          <input name="password" type="password" placeholder="Password" class="bg-white/30 px-2 focus:placeholder-transparent border border-white placeholder:font-serif placeholder:pl-2 mb-4 z-10">
          <button type="submit" class="bg-white/60 mt-4 py-1 px-4 z-10 hover:animate-glow hover:scale-110 text-blue-600/60 rounded-2xl font-serif font-semibold transform active:scale-50 duration-150">
            Submit
          </button>
          @if ($errors->any())
            <p class="text-red-600 mt-2 z-40">{{ $errors->first() }}</p>
          @endif
        </form>
    </div>
  </main>


</body> 
</html>