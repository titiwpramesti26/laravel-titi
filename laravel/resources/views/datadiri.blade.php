<body>
    @include('layout.header')

    <div style="text-align: center; margin-top: 20px;">
        <img src="{{ asset('images/foto.jpg') }}" 
             alt="Foto Profil" 
             width="180" 
             style="border-block-end-style: 50%; box-shadow: 0 0 10px rgba(0,0,0,0.3);">
    </div>

    <h2 style="text-align: center">Hallow, please let me introduce myself all!</h2>
</body>
    <p style="text-align: center">My name is Titi Alfiana Pramesti, an active student at the University of Al-Qur'an Sciences (UNSIQ) majoring in Computer Science. My areas of expertise include using Microsoft Office, basic web programming with Laravel, and communication skills in Arabic and English. Additionally, I have an interest in the field of education, particularly teaching languages and the Qur'an.</p>

    @include('layout.footer')
</body>