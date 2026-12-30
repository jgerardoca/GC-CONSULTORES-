/* Música de fondo opcional. Empieza apagada; el visitante la activa. */
(function () {
    const audio = new Audio('musica.mp3');
    audio.loop = true;
    audio.preload = 'none';
    audio.volume = 0.35;
    const boton = document.createElement('button');
    boton.type = 'button';
    boton.className = 'musica-btn';
    const estilo = document.createElement('style');
    estilo.textContent = '.musica-btn{position:fixed;left:16px;bottom:24px;z-index:999;background:rgba(7,15,28,.92);color:#c9a84c;border:1px solid #c9a84c;border-radius:24px;padding:10px 16px;font:12px Inter,sans-serif;letter-spacing:1px;cursor:pointer}footer{padding-bottom:88px!important}';
    function pintar() {
        const suena = !audio.paused;
        boton.textContent = suena ? '❚❚ Pausar música' : '♪ Activar música';
        boton.setAttribute('aria-pressed', suena);
    }
    boton.addEventListener('click', () => audio.paused ? audio.play().catch(pintar) : audio.pause());
    audio.addEventListener('play', pintar);
    audio.addEventListener('pause', pintar);
    pintar();
    document.head.append(estilo);
    document.body.append(boton);
})();
