<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Photo de profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Mettez à jour votre photo de profil.') }}
        </p>
    </header>

    <form id="avatar-form" method="post" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('post')

        <div class="flex items-center gap-4">
            <div class="relative">
                <img id="avatar-preview" src="{{ auth()->user()->avatar_url }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-20 h-20 rounded-full object-cover">

                <label for="avatar-upload" class="absolute bottom-0 right-0 bg-white rounded-full p-1 cursor-pointer shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                    </svg>
                </label>

                <input type="file"
                       id="avatar-upload"
                       name="avatar"
                       accept="image/*"
                       class="hidden"
                       onchange="previewAvatar(this)">
            </div>

            <div id="upload-status" class="hidden">
                <p class="text-sm text-gray-600">Chargement en cours...</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>

    @push('scripts')
    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);

                // Soumettre automatiquement le formulaire
                uploadAvatar(input.files[0]);
            }
        }

        function uploadAvatar(file) {
            const form = document.getElementById('avatar-form');
            const formData = new FormData(form);
            const statusDiv = document.getElementById('upload-status');

            statusDiv.classList.remove('hidden');

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                statusDiv.innerHTML = '<p class="text-sm text-green-600">' + data.message + '</p>';
                setTimeout(() => {
                    statusDiv.classList.add('hidden');
                }, 3000);
            })
            .catch(error => {
                statusDiv.innerHTML = '<p class="text-sm text-red-600">Erreur lors du chargement</p>';
                console.error('Error:', error);
            });
        }
    </script>
    @endpush
</section>
