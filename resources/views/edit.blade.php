@extends('app')

@section('title', 'Edit Product')

@section('content')
    <div class="rounded-2xl border border-slate-800 bg-slate-900/70 backdrop-blur-sm p-8 shadow-2xl shadow-black/40">
        <div class="text-center">
            <div class="mx-auto h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-fuchsia-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
            </div>
            <h2 class="mt-4 text-2xl font-extrabold text-white tracking-tight">Edit Product</h2>
            <p class="mt-2 text-sm text-slate-400">Update the details of your product.</p>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="text-sm text-red-400">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($products->image && file_exists(public_path('uploads/' . $products->image)))
            <div class="mt-6 flex justify-center">
                <img src="{{ asset('uploads/' . $products->image) }}" alt="{{ $products->name }}"
                     class="h-28 w-28 rounded-xl object-cover border border-slate-700 shadow-lg shadow-black/40">
            </div>
        @endif

        <form class="mt-8 space-y-5" action="{{ route('products.update', $products) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Product name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                    </span>
                    <input id="name" name="name" type="text" value="{{ old('name', $products->name) }}" required autofocus
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 outline-none text-sm placeholder-slate-500 transition">
                </div>
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-slate-300 mb-1.5">Price</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </span>
                    <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $products->price) }}" required
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 outline-none text-sm placeholder-slate-500 transition">
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-slate-300 mb-1.5">Product image</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                    </span>
                    <input id="image" name="image" type="file" accept=".png,.jpg"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-slate-800/60 border border-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 outline-none text-sm text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-500/20 file:text-indigo-300 file:text-sm file:font-semibold hover:file:bg-indigo-500/30 transition">
                </div>
                <p class="mt-1.5 text-xs text-slate-500">Leave empty to keep the current image. PNG or JPG, max 2MB.</p>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-fuchsia-600 hover:from-indigo-400 hover:to-fuchsia-500 text-white font-semibold shadow-xl shadow-indigo-500/30 transition">
                Update product
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-400">
            <a href="{{ route('dashboardShow') }}" class="text-indigo-400 hover:text-indigo-300 font-medium transition">← Back to dashboard</a>
        </div>
    </div>
@endsection
