<x-app-layout>

    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg text-gray-900">
            
            <h3 class="text-lg font-bold border-b pb-2 mb-4">Pengaturan Background Login</h3>

            @if(session('success'))
                <div class="p-4 mb-6 text-sm text-green-800 bg-green-100 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('upload.login.bg') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label for="background_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Unggah Gambar Background (JPG, PNG)
                    </label>
                    
                    <input type="file" name="background_image" id="background_image" required
                        class="block w-full text-sm text-gray-500 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                    
                    <x-input-error :messages="$errors->get('background_image')" class="mt-2" />
                </div>

                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                    Simpan Perubahan
                </button>
            </form>

        </div>
    </div>
</x-app-layout>