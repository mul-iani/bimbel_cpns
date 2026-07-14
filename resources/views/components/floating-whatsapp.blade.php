<a
href="https://wa.me/{{ \App\Helpers\SettingHelper::whatsapp() }}"
target="_blank"
class="floating-wa">

    <i class="bi bi-whatsapp"></i>

</a>

<style>

.floating-wa{

    position:fixed;
    right:25px;
    bottom:25px;

    width:65px;
    height:65px;

    background:#25D366;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    color:white;

    text-decoration:none;

    font-size:36px;

    box-shadow:0 8px 20px rgba(0,0,0,.25);

    z-index:9999;

    transition:.3s;

}

.floating-wa:hover{

    transform:scale(1.1);

    color:white;

    background:#20ba5a;

}

</style>